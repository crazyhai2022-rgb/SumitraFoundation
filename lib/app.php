<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Kolkata');
define('ROOT', dirname(__DIR__));
define('DATA_DIR', getenv('SF_DATA_DIR') ?: ROOT . '/data');

require __DIR__ . '/defaults.php';

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => is_https(), 'path' => '/']);
    session_name('sfsid');
    session_start();
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo) {
        return $pdo;
    }
    if (!is_dir(DATA_DIR) && !mkdir(DATA_DIR, 0750, true)) {
        http_response_code(500);
        exit('Cannot create the data folder. Please check folder permissions.');
    }
    $pdo = new PDO('sqlite:' . DATA_DIR . '/site.sqlite', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA busy_timeout = 5000');
    $pdo->exec('CREATE TABLE IF NOT EXISTS settings (k TEXT PRIMARY KEY, v TEXT NOT NULL)');
    $pdo->exec('CREATE TABLE IF NOT EXISTS items (
        id INTEGER PRIMARY KEY AUTOINCREMENT, type TEXT NOT NULL, title TEXT NOT NULL DEFAULT "",
        body TEXT NOT NULL DEFAULT "", image TEXT NOT NULL DEFAULT "", amount INTEGER NOT NULL DEFAULT 0,
        extra TEXT NOT NULL DEFAULT "", sort INTEGER NOT NULL DEFAULT 0, active INTEGER NOT NULL DEFAULT 1)');
    $pdo->exec('CREATE TABLE IF NOT EXISTS donations (
        id INTEGER PRIMARY KEY AUTOINCREMENT, token TEXT NOT NULL UNIQUE, gateway TEXT NOT NULL,
        order_id TEXT NOT NULL DEFAULT "", payment_id TEXT NOT NULL DEFAULT "", amount INTEGER NOT NULL,
        item_id INTEGER NOT NULL DEFAULT 0, qty INTEGER NOT NULL DEFAULT 1, purpose TEXT NOT NULL DEFAULT "",
        name TEXT NOT NULL, phone TEXT NOT NULL, email TEXT NOT NULL DEFAULT "", status TEXT NOT NULL DEFAULT "created",
        tracking TEXT NOT NULL DEFAULT "{}", capi_sent INTEGER NOT NULL DEFAULT 0,
        created_at TEXT NOT NULL, paid_at TEXT NOT NULL DEFAULT "")');
    $pdo->exec('CREATE TABLE IF NOT EXISTS messages (
        id INTEGER PRIMARY KEY AUTOINCREMENT, kind TEXT NOT NULL, name TEXT NOT NULL, phone TEXT NOT NULL,
        email TEXT NOT NULL DEFAULT "", message TEXT NOT NULL DEFAULT "", created_at TEXT NOT NULL)');
    $pdo->exec('CREATE TABLE IF NOT EXISTS hits (bucket TEXT NOT NULL, at INTEGER NOT NULL)');
    $pdo->exec('CREATE TABLE IF NOT EXISTS capi_log (id INTEGER PRIMARY KEY AUTOINCREMENT,
        event TEXT NOT NULL, status INTEGER NOT NULL, response TEXT NOT NULL, created_at TEXT NOT NULL)');

    if (!$pdo->query('SELECT 1 FROM settings WHERE k = "_seeded"')->fetch()) {
        $pdo->beginTransaction();
        // INSERT OR IGNORE on the marker makes sure only one request seeds.
        if ($pdo->exec('INSERT OR IGNORE INTO settings (k, v) VALUES ("_seeded", "1")')) {
            $st = $pdo->prepare('INSERT INTO items (type, title, body, image, amount, extra, sort) VALUES (?, ?, ?, ?, ?, ?, ?)');
            foreach (seed_items() as $i => $row) {
                $st->execute([...$row, $i]);
            }
        }
        $pdo->exec('INSERT OR IGNORE INTO settings (k, v) VALUES ("_v2", "1")');
        $pdo->commit();
    }
    if (!$pdo->query('SELECT 1 FROM settings WHERE k = "_v2"')->fetch()) {
        upgrade_v2($pdo);
    }
    if (!$pdo->query('SELECT 1 FROM settings WHERE k = "_v3"')->fetch()) {
        upgrade_v3($pdo);
    }
    if (!$pdo->query('SELECT 1 FROM settings WHERE k = "_v4"')->fetch()) {
        upgrade_v4($pdo);
    }
    if (!$pdo->query('SELECT 1 FROM settings WHERE k = "_v5"')->fetch()) {
        upgrade_v5($pdo);
    }
    if (!$pdo->query('SELECT 1 FROM settings WHERE k = "_v6"')->fetch()) {
        upgrade_v6($pdo);
    }
    if (!$pdo->query('SELECT 1 FROM settings WHERE k = "_v7"')->fetch()) {
        upgrade_v7($pdo);
    }
    return $pdo;
}

/** Moves an existing site to the new sponsor items, unless the owner already changed them. */
function upgrade_v2(PDO $pdo): void
{
    $pdo->beginTransaction();
    if ($pdo->exec('INSERT OR IGNORE INTO settings (k, v) VALUES ("_v2", "1")')) {
        $edited = $pdo->query('SELECT COUNT(*) FROM items WHERE type = "sponsor"
            AND (image NOT LIKE "https://images.unsplash.com/%" OR title NOT IN ("School Kit", "Family Ration Kit", "Rice Bag (25 KG)"))')->fetchColumn();
        if (!$edited) {
            $pdo->exec('DELETE FROM items WHERE type = "sponsor"');
            $st = $pdo->prepare('INSERT INTO items (type, title, body, image, amount, extra, sort) VALUES (?, ?, ?, ?, ?, ?, ?)');
            foreach (sponsor_seed() as $i => $row) {
                $st->execute([...$row, $i]);
            }
        }
        $pdo->exec('DELETE FROM settings WHERE k = "amounts" AND v = "101, 251, 501, 1001, 2501, 5001"');
    }
    $pdo->commit();
}

/** Swaps the earlier item drawings for photos. Pictures the owner uploaded are left alone. */
function upgrade_v3(PDO $pdo): void
{
    $photos = array_column(sponsor_seed(), 3);
    $st = $pdo->prepare('UPDATE items SET image = ? WHERE type = "sponsor" AND image = ?');
    foreach (['rice', 'dal', 'oil', 'ration'] as $i => $name) {
        $st->execute([$photos[$i], "assets/items/{$name}.svg"]);
    }
    $pdo->exec('INSERT OR IGNORE INTO settings (k, v) VALUES ("_v3", "1")');
}

/** Adds the contact email to a site whose settings or policies were already saved without it. */
function upgrade_v4(PDO $pdo): void
{
    $pdo->exec('DELETE FROM settings WHERE k = "email" AND v = ""');
    $st = $pdo->prepare('UPDATE settings SET v = REPLACE(v, "Phone: {phone}", ?)
        WHERE k IN ("privacy_policy", "terms_policy", "refund_policy") AND v NOT LIKE "%{email}%"');
    $st->execute(["Phone: {phone}\nEmail: {email}"]);
    $pdo->exec('INSERT OR IGNORE INTO settings (k, v) VALUES ("_v4", "1")');
}

function settings(bool $reload = false): array
{
    static $cache = null;
    if ($cache === null || $reload) {
        $cache = default_settings();
        foreach (db()->query('SELECT k, v FROM settings') as $r) {
            $cache[$r['k']] = $r['v'];
        }
    }
    return $cache;
}

function s(string $key): string
{
    return (string) (settings()[$key] ?? '');
}

function save_setting(string $k, string $v): void
{
    db()->prepare('INSERT INTO settings (k, v) VALUES (?, ?) ON CONFLICT(k) DO UPDATE SET v = excluded.v')->execute([$k, $v]);
    settings(true);
}

function items(string $type, bool $activeOnly = true): array
{
    $st = db()->prepare('SELECT * FROM items WHERE type = ?' . ($activeOnly ? ' AND active = 1' : '') . ' ORDER BY sort, id');
    $st->execute([$type]);
    return $st->fetchAll();
}

function e(?string $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Base path of the site ("" at the domain root, "/folder" in a sub-folder). */
function base_path(): string
{
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    $dir = preg_replace('#/(admin|api)$#', '', $dir);
    return rtrim($dir, '/');
}

/** Public address of a page without ".php": "books.php?x" -> "books?x", "index.php" -> "". API files keep their name. */
function clean_path(string $path): string
{
    $path = preg_replace('#^(admin/)?index\.php(?=$|\?)#', '$1', ltrim($path, '/'));
    return preg_replace('#^([a-z-]+)\.php(?=$|\?)#', '$1', $path);
}

function url(string $path = ''): string
{
    return base_path() . '/' . clean_path($path);
}

function site_url(string $path = ''): string
{
    $base = rtrim(s('site_url'), '/');
    if ($base === '') {
        $host = preg_replace('/[^A-Za-z0-9.\-:\[\]]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
        $base = (is_https() ? 'https://' : 'http://') . $host . base_path();
    }
    return $base . '/' . clean_path($path);
}

/** Image value may be a full https URL or a path inside the site. */
function img(string $src, int $width = 900): string
{
    if ($src === '') {
        return '';
    }
    if (str_starts_with($src, 'https://images.unsplash.com/')) {
        return strtok($src, '?') . "?auto=format&fit=crop&w={$width}&q=70";
    }
    return preg_match('#^https?://#', $src) ? $src : url($src);
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(24));
}

function csrf_ok(?string $token): bool
{
    return is_string($token) && hash_equals($_SESSION['csrf'] ?? '', $token) && $token !== '';
}

function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '';
}

/** Returns false when this visitor did $action more than $max times in $seconds. */
function rate_ok(string $action, int $max, int $seconds): bool
{
    $bucket = $action . ':' . hash('sha256', client_ip());
    $now = time();
    db()->prepare('DELETE FROM hits WHERE at < ?')->execute([$now - 86400]);
    $st = db()->prepare('SELECT COUNT(*) FROM hits WHERE bucket = ? AND at > ?');
    $st->execute([$bucket, $now - $seconds]);
    if ((int) $st->fetchColumn() >= $max) {
        return false;
    }
    db()->prepare('INSERT INTO hits (bucket, at) VALUES (?, ?)')->execute([$bucket, $now]);
    return true;
}

function clean(mixed $v, int $max = 200): string
{
    return is_string($v) ? mb_substr(trim($v), 0, $max) : '';
}

/** Indian mobile numbers: returns the 10 digits, or "" when invalid. */
function phone10(string $v): string
{
    $d = preg_replace('/\D/', '', $v);
    if (strlen($d) === 12 && str_starts_with($d, '91')) {
        $d = substr($d, 2);
    } elseif (strlen($d) === 11 && $d[0] === '0') {
        $d = substr($d, 1);
    }
    return preg_match('/^[6-9]\d{9}$/', $d) ? $d : '';
}

/** Small safe formatter for policy / about text: "## Heading", "- list", blank line = paragraph. */
function rich(string $text): string
{
    $text = str_replace(
        ['{name}', '{owner}', '{phone}', '{email}', '{address}'],
        [s('site_name'), s('owner_name'), s('phone'), s('email') ?: s('phone'), s('address')],
        $text
    );
    $html = '';
    foreach (preg_split('/\n\s*\n/', str_replace("\r", '', trim($text))) as $block) {
        $lines = explode("\n", trim($block));
        if (str_starts_with($lines[0], '## ')) {
            $html .= '<h2>' . e(substr(array_shift($lines), 3)) . '</h2>';
        }
        if (!$lines) {
            continue;
        }
        if (str_starts_with($lines[0], '- ')) {
            $html .= '<ul>' . implode('', array_map(fn($l) => '<li>' . e(ltrim($l, '- ')) . '</li>', $lines)) . '</ul>';
        } else {
            $html .= '<p>' . implode('<br>', array_map('e', $lines)) . '</p>';
        }
    }
    return $html;
}

function json_out(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data);
    exit;
}

function json_in(): array
{
    $d = json_decode(file_get_contents('php://input') ?: '', true);
    return is_array($d) ? $d : [];
}

/** @return array{0:int,1:array,2:string} status code, decoded body, raw body */
function http_json(string $method, string $url, array $headers = [], ?array $body = null): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_CONNECTTIMEOUT => 6,
        CURLOPT_HTTPHEADER => array_merge(['Content-Type: application/json', 'Accept: application/json'], $headers),
    ]);
    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    }
    $raw = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    if ($raw === false) {
        return [0, [], curl_error($ch)];
    }
    $json = json_decode((string) $raw, true);
    return [$code, is_array($json) ? $json : [], (string) $raw];
}

require __DIR__ . '/meta.php';
require __DIR__ . '/pay.php';
require __DIR__ . '/store.php';
