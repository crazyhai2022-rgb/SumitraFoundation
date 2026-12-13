<?php
// Gita e-book store: catalogue, covers and the one-time setup of an existing site.

function books(bool $activeOnly = true): array
{
    return items('book', $activeOnly);
}

/** Books for a list of ids, in shop order. Unknown or hidden ids are dropped. */
function books_by_ids(array $ids): array
{
    $ids = array_map('intval', $ids);
    return array_values(array_filter(books(), fn($b) => in_array((int) $b['id'], $ids, true)));
}

function ebook_path(string $file): string
{
    return DATA_DIR . '/ebooks/' . basename($file);
}

/** File types that can be sold, with the type sent to the browser on download. */
const DIGITAL_TYPES = [
    'pdf' => 'application/pdf', 'zip' => 'application/zip', 'epub' => 'application/epub+zip',
    'mp3' => 'audio/mpeg', 'mp4' => 'video/mp4',
];

/** A product can be sold once it has an uploaded file or a download link. */
function product_ready(array $b): bool
{
    return ($b['file'] !== '' && is_file(ebook_path($b['file']))) || ($b['link'] ?? '') !== '';
}

function product_kind(array $b): string
{
    return str_ends_with($b['file'], '.pdf') ? 'E-Book (PDF)' : 'Digital download';
}

/** Price with the struck-out MRP when the product is discounted. */
function price_html(array $b): string
{
    $price = (int) $b['amount'];
    $mrp = (int) ($b['mrp'] ?? 0);
    $html = '₹' . number_format($price);
    if ($mrp > $price) {
        $html .= ' <del>₹' . number_format($mrp) . '</del> <em class="off">' . (int) round(($mrp - $price) * 100 / $mrp) . '% off</em>';
    }
    return $html;
}

/** One question per line; a trailing * makes it compulsory. */
function question_lines(string $text): array
{
    $out = [];
    foreach (preg_split('/\R/', $text) as $line) {
        $line = trim($line);
        $required = str_ends_with($line, '*');
        $label = mb_substr(trim(rtrim($line, '*')), 0, 80);
        if ($label !== '') {
            $out[$label] = $required;
        }
    }
    return $out;
}

/**
 * Extra checkout fields for these products. "for" lists the product ids that need a field
 * (empty = every order).
 * @return array<string,array{label:string,required:bool,for:int[]}> keyed by form field name
 */
function checkout_fields(array $products): array
{
    $fields = [];
    $add = function (string $label, bool $required, int $for) use (&$fields) {
        $key = 'q_' . substr(md5($label), 0, 10);
        $old = $fields[$key] ?? null;
        $ids = $for === 0 || ($old && !$old['for']) ? [] : [...($old['for'] ?? []), $for];
        $fields[$key] = ['label' => $label, 'required' => $required || ($old['required'] ?? false), 'for' => $ids];
    };
    foreach (['ask_address' => 'Address', 'ask_city' => 'City', 'ask_state' => 'State', 'ask_pincode' => 'PIN code'] as $k => $label) {
        if (in_array(s($k), ['optional', 'required'], true)) {
            $add($label, s($k) === 'required', 0);
        }
    }
    foreach (question_lines(s('ask_custom')) as $label => $required) {
        $add((string) $label, $required, 0);
    }
    foreach ($products as $p) {
        foreach (question_lines($p['ask'] ?? '') as $label => $required) {
            $add((string) $label, $required, (int) $p['id']);
        }
    }
    return $fields;
}

/** Product extras, buyer answers and the visitor counter. */
function upgrade_v7(PDO $pdo): void
{
    $pdo->beginTransaction();
    if ($pdo->exec('INSERT OR IGNORE INTO settings (k, v) VALUES ("_v7", "1")')) {
        $pdo->exec('ALTER TABLE items ADD COLUMN mrp INTEGER NOT NULL DEFAULT 0');
        $pdo->exec('ALTER TABLE items ADD COLUMN ask TEXT NOT NULL DEFAULT ""');
        $pdo->exec('ALTER TABLE items ADD COLUMN link TEXT NOT NULL DEFAULT ""');
        $pdo->exec('ALTER TABLE donations ADD COLUMN details TEXT NOT NULL DEFAULT ""');
        $pdo->exec('CREATE TABLE IF NOT EXISTS visits (day TEXT NOT NULL, visitor TEXT NOT NULL,
            views INTEGER NOT NULL DEFAULT 1, PRIMARY KEY (day, visitor))');
        $pdo->exec('INSERT OR IGNORE INTO settings (k, v) VALUES ("visit_salt", "' . bin2hex(random_bytes(16)) . '")');
    }
    $pdo->commit();
}

/** Counts a page view without storing the visitor's address. Bots and the admin are not counted. */
function count_visit(): void
{
    $agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    if (isset($_SESSION['admin']) || $agent === '' || preg_match('/bot|crawl|spider|slurp|preview|curl|wget|facebookexternalhit/i', $agent)) {
        return;
    }
    db()->prepare('INSERT INTO visits (day, visitor) VALUES (?, ?) ON CONFLICT(day, visitor) DO UPDATE SET views = views + 1')
        ->execute([date('Y-m-d'), substr(hash('sha256', s('visit_salt') . client_ip() . $agent), 0, 24)]);
}

/** Charity pages exist only while that section is switched on. */
function ngo_only(): void
{
    if (s('ngo_on') !== '1') {
        header('Location: ' . url());
        exit;
    }
}

/** A stock photo gets the title printed on it; an uploaded cover is shown as it is. */
function book_cover(array $b, int $width = 500): string
{
    if (str_starts_with($b['image'], 'uploads/')) {
        return '<div class="cover own"><img loading="lazy" src="' . e(img($b['image'])) . '" alt="' . e($b['title']) . '"></div>';
    }
    return '<div class="cover" style="background-image:url(\'' . e(img($b['image'], $width)) . '\')" role="img" aria-label="' . e($b['title']) . '">'
        . '<span class="cover-top">' . e(s('cover_label')) . '</span><span class="cover-title">' . e($b['title']) . '</span>'
        . '<span class="cover-sub">' . e($b['extra']) . '</span><span class="cover-pub">' . e(s('site_name')) . '</span></div>';
}

/** title, description, cover photo, price, language / edition */
function book_seed(): array
{
    return [
        ['Gita Saral Hindi Mein', 'Shri Krishna ke updesh aasaan Hindi mein. Har adhyay ka saar simple shabdon mein, pehli baar padhne walon ke liye.', '1667162862361-e2dbce58db05', 199, 'Hindi Edition'],
        ['Bhagavad Gita For Beginners', 'A gentle first step into the Gita: who is speaking, why it was spoken and what each of the 18 chapters is about.', '1795836077992-48266caab5c8', 249, 'English Edition'],
        ['Karma Yoga', 'The art of doing your duty without anxiety about the result, explained with everyday examples from work and family life.', '1784893534788-2312a9d2a996', 149, 'The Path of Action'],
        ['Bhakti Yoga', 'Devotion as taught in the Gita: faith, surrender and the qualities of a devotee who is dear to Shri Krishna.', '1655577480801-2781cb89d628', 149, 'The Path of Devotion'],
        ['Gita For Students', 'Short lessons on focus, discipline, courage and handling exam stress, drawn from the teachings of the Gita.', '1625580916836-1badf2c15b32', 99, 'Focus and Courage'],
        ['Peace Of Mind', 'Practical reflections on anger, worry and attachment, with a small daily practice at the end of every lesson.', '1641730259879-ad98e7db7bcb', 299, 'Gita For Daily Life'],
        ['18 Adhyay Study Guide', 'A chapter by chapter study companion with summaries, key ideas and questions for reflection or group study.', '1702699782364-5c446371c4c3', 449, 'Complete Study Companion'],
    ];
}

function upgrade_v5(PDO $pdo): void
{
    $pdo->beginTransaction();
    if ($pdo->exec('INSERT OR IGNORE INTO settings (k, v) VALUES ("_v5", "1")')) {
        $pdo->exec('ALTER TABLE items ADD COLUMN file TEXT NOT NULL DEFAULT ""');
        $pdo->exec('ALTER TABLE donations ADD COLUMN books TEXT NOT NULL DEFAULT ""');
        $st = $pdo->prepare('INSERT INTO items (type, title, body, image, amount, extra, sort) VALUES ("book", ?, ?, ?, ?, ?, ?)');
        foreach (book_seed() as $i => [$title, $body, $photo, $price, $extra]) {
            $st->execute([$title, $body, UNSPLASH . $photo, $price, $extra, $i]);
        }
        // Texts that were saved without being changed move to the new store wording.
        $old = [
            'topbar' => 'f707dc903c4943fe991e9b8c69362c76',
            'seo_title' => 'f55426d4600a01ab941c44070eceeec9',
            'seo_description' => 'f4aae0c1db47fec949b6f011bd9c8fbd',
            'privacy_policy' => '78044fd46de5d71e49d745309c19d9ea',
            'terms_policy' => '883ed5b51efa24ec2f3767f718001578',
            'refund_policy' => '8c8aa37647b05f9ad78e5f7f34452679',
        ];
        $get = $pdo->prepare('SELECT v FROM settings WHERE k = ?');
        foreach ($old as $key => $hash) {
            $get->execute([$key]);
            $value = $get->fetchColumn();
            $get->closeCursor();
            if ($value !== false && md5(trim(str_replace("\r", '', $value))) === $hash) {
                $pdo->prepare('DELETE FROM settings WHERE k = ?')->execute([$key]);
            }
        }
    }
    $pdo->commit();
}

/** Books whose PDF was placed in data/ebooks/<title-slug>.pdf by hand get linked automatically, once. */
function upgrade_v6(PDO $pdo): void
{
    $pdo->beginTransaction();
    if ($pdo->exec('INSERT OR IGNORE INTO settings (k, v) VALUES ("_v6", "1")')) {
        foreach ($pdo->query('SELECT id, title FROM items WHERE type = "book" AND file = ""')->fetchAll() as $b) {
            $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($b['title'])), '-');
            if ($slug !== '' && is_file(ebook_path($slug . '.pdf'))) {
                $pdo->prepare('UPDATE items SET file = ? WHERE id = ?')->execute([$slug . '.pdf', $b['id']]);
            }
        }
    }
    $pdo->commit();
}
