<?php
require __DIR__ . '/../lib/app.php';
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

// field types: text, area, bigarea, image, secret, toggle, select, heading (starts a new card)
const ASK = ['off' => 'Do not ask', 'optional' => 'Ask (optional)', 'required' => 'Ask (compulsory)'];
const THEMES = ['indigo' => 'Indigo (blue-purple)', 'purple' => 'Purple', 'blue' => 'Blue', 'rose' => 'Pink', 'orange' => 'Orange', 'black' => 'Black'];
const SECTIONS = [
    'general' => ['General & Branding', [
        '_b' => ['Logo & name', 'heading'],
        'site_name' => ['Business name'], 'tagline' => ['Tagline'],
        'logo' => ['Header logo (top of website)', 'image'], 'logo_full' => ['Footer / share logo', 'image'],
        'favicon' => ['Browser tab icon (small square)', 'image'],
        '_c' => ['Business details', 'heading'],
        'phone' => ['Mobile number'], 'email' => ['Email'], 'address' => ['Address'], 'owner_name' => ['Business owner name'],
        'facebook' => ['Facebook link'], 'instagram' => ['Instagram link'], 'youtube' => ['YouTube link'],
        '_t' => ['Admin panel look', 'heading'],
        'admin_theme' => ['Admin colour', 'select', THEMES],
        '_g' => ['Website settings', 'heading'],
        'site_url' => ['Website address (e.g. https://yourdomain.com)'],
        'seo_title' => ['Google title'], 'seo_description' => ['Google description', 'area'],
        'contact_on' => ['Show "Contact" in top menu', 'toggle'],
        'ngo_on' => ['Show Foundation / charity sections (donation, gallery, causes)', 'toggle'],
    ]],
    'store' => ['Home Page', [
        '_h' => ['Top banner', 'heading'],
        'topbar' => ['Top strip text (empty = hidden)'],
        'store_title' => ['Heading'], 'store_text' => ['Text', 'area'], 'store_image' => ['Background image', 'image'],
        '_p' => ['Products area', 'heading'],
        'shop_title' => ['Products heading'], 'cover_label' => ['Small line printed on book covers'],
        '_a' => ['About section', 'heading'],
        'gita_on' => ['Show the Bhagavad Gita page and sections', 'toggle'],
        'gita_title' => ['Heading'], 'gita_text' => ['Text', 'bigarea'], 'gita_image' => ['Image', 'image'],
    ]],
    'checkout' => ['Checkout Form', [
        '_i' => ['Name, email and mobile number are always asked (needed for payment and download)', 'heading'],
        'ask_address' => ['Address', 'select', ASK], 'ask_city' => ['City', 'select', ASK],
        'ask_state' => ['State', 'select', ASK], 'ask_pincode' => ['PIN code', 'select', ASK],
        '_q' => ['Your own questions', 'heading'],
        'ask_custom' => ['One question per line. Put * at the end to make it compulsory (e.g. Date of birth*)', 'area'],
    ]],
    'app' => ['Free App', [
        'app_on' => ['Show the app button in the website header', 'toggle'],
        'app_label' => ['Button text'],
        '_i' => ['App page (shown before the download)', 'heading'],
        'app_title' => ['App name (empty = business name)'], 'app_icon' => ['App icon (empty = website logo)', 'image'],
        'app_text' => ['About the app (## heading, - list, blank line = new paragraph)', 'bigarea'],
        'app_screen' => ['Screenshot of the app (optional)', 'image'],
        'app_download' => ['Download button text'],
        '_f' => ['Where the app comes from', 'heading'],
        'app_link' => ['Play Store link (https://play.google.com/…). If filled, the button opens this'],
        'app_file' => ['Or upload the APK file (used when the link is empty)', 'apk'],
    ]],
    'payments' => ['Payment Gateways', [
        '_rz' => ['Razorpay', 'heading'],
        'razorpay_on' => ['Use Razorpay', 'toggle'], 'razorpay_key' => ['Key ID'],
        'razorpay_secret' => ['Key Secret', 'secret'], 'razorpay_webhook_secret' => ['Webhook Secret', 'secret'],
        '_cf' => ['Cashfree', 'heading'],
        'cashfree_on' => ['Use Cashfree', 'toggle'], 'cashfree_mode' => ['Mode', 'select', ['sandbox' => 'Test (sandbox)', 'production' => 'Live (production)']],
        'cashfree_app_id' => ['App ID'], 'cashfree_secret' => ['Secret Key', 'secret'],
    ]],
    'donations' => ['Donation Settings', [
        'donate_title' => ['Donation box heading'], 'donate_text' => ['Donation box text'],
        'amounts' => ['Amount buttons: amount=small text, comma separated'], 'min_amount' => ['Minimum amount ₹'],
        '_upi' => ['Direct UPI (optional)', 'heading'],
        'upi_id' => ['UPI ID'], 'upi_name' => ['Payee name'], 'upi_qr' => ['QR code image', 'image'],
    ]],
    'content' => ['Foundation Page Text', [
        'hero_title' => ['Home heading'], 'hero_text' => ['Home text', 'area'],
        'hero_image' => ['Home background image', 'image'], 'hero_button' => ['Home button text'],
        'about_title' => ['About heading'], 'about_text' => ['About text', 'bigarea'], 'about_image' => ['About image', 'image'],
        'mission' => ['Mission', 'area'], 'vision' => ['Vision', 'area'],
        'india_image' => ['India banner (above the volunteer strip; empty = hidden)', 'image'],
        'sponsor_label' => ['Sponsor small heading'], 'sponsor_title' => ['Sponsor heading'], 'sponsor_text' => ['Sponsor text', 'area'], 'sponsor_note' => ['Sponsor transparency note', 'area'],
        'cta_title' => ['Volunteer strip heading'], 'cta_text' => ['Volunteer strip text'],
    ]],
    'meta' => ['Meta Pixel & CAPI', [
        'pixel_id' => ['Meta Pixel ID'], 'capi_token' => ['Conversions API access token', 'secret'],
        'capi_test_code' => ['Test event code (remove after testing)'],
        'domain_verification' => ['Domain verification code'], 'graph_version' => ['Graph API version'],
    ]],
    'policies' => ['Policies', [
        'privacy_policy' => ['Privacy Policy', 'bigarea'], 'terms_policy' => ['Terms & Conditions', 'bigarea'], 'refund_policy' => ['Refund Policy', 'bigarea'], 'delivery_policy' => ['Delivery Policy', 'bigarea'],
    ]],
];

// type => [menu label, fields]
const PAGE_PLACES = ['footer' => 'Footer', 'menu' => 'Top menu', 'both' => 'Top menu and footer', 'none' => 'No link (direct address only)'];
const LISTS = [
    'book' => ['Products', ['title' => 'Product name', 'body' => 'Description', 'image' => 'Product photo (an uploaded image is shown as the full cover)',
        'amount' => 'Selling price ₹', 'mrp' => 'MRP ₹ (higher price shown struck out; 0 = none)', 'extra' => 'Sub-title / language',
        'file' => 'Digital file the buyer downloads', 'link' => 'Or a download link (Google Drive etc.), used when no file is uploaded',
        'ask' => 'Extra details to ask the buyer of this product (one per line, * = compulsory)']],
    'page' => ['Pages', ['title' => 'Page name', 'body' => 'Page content (## heading, - list, blank line = new paragraph)', 'image' => 'Top photo (optional)', 'extra' => 'Where to show the link']],
    'program' => ['Our Causes', ['title' => 'Title', 'body' => 'Description', 'image' => 'Image', 'extra' => 'Emoji icon']],
    'sponsor' => ['Sponsor Items', ['title' => 'Item name', 'body' => 'Description', 'image' => 'Image', 'amount' => 'Price ₹', 'extra' => 'Target quantity (0 = no progress bar)']],
    'gallery' => ['Gallery', ['title' => 'Caption', 'image' => 'Image']],
    'stat' => ['Impact Numbers', ['title' => 'Number (e.g. 500+)', 'body' => 'Label (e.g. Meals served)']],
    'trust' => ['Registrations', ['title' => 'Name (e.g. 12A, 80G, NGO Darpan)', 'body' => 'Registration number / note']],
    'testimonial' => ['Testimonials', ['title' => 'Person name', 'body' => 'Their words']],
];
const NGO_PAGES = ['s=content', 's=donations', 'l=program', 'l=sponsor', 'l=gallery', 'l=stat', 'l=trust', 'l=testimonial'];

function go(string $to, string $msg = '', bool $error = false): never
{
    if ($msg !== '') {
        $_SESSION['flash'] = [$msg, $error];
    }
    header('Location: ' . url('admin/index.php') . ($to === '' ? '' : '?' . $to));
    exit;
}

/** Saves an uploaded picture and returns its path, null when no file was chosen. */
function upload(string $field, string $back): ?string
{
    $f = $_FILES[$field] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif'];
    $info = $f['error'] === UPLOAD_ERR_OK ? @getimagesize($f['tmp_name']) : false;
    if (!$info || !isset($types[$info[2]]) || $f['size'] > 5 * 1024 * 1024) {
        go($back, 'Image not saved: use a JPG, PNG, WEBP or GIF under 5 MB.', true);
    }
    $name = 'uploads/' . bin2hex(random_bytes(12)) . '.' . $types[$info[2]];
    if (!move_uploaded_file($f['tmp_name'], ROOT . '/' . $name)) {
        go($back, 'Image not saved: check the permissions of the uploads folder.', true);
    }
    return $name;
}

/** Saves the file that is sold outside the public folders and returns its name. */
function upload_digital(string $back): ?string
{
    $f = $_FILES['digital_file'] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $ext = strtolower(pathinfo((string) $f['name'], PATHINFO_EXTENSION));
    $head = $f['error'] === UPLOAD_ERR_OK ? (string) file_get_contents($f['tmp_name'], false, null, 0, 5) : '';
    $ok = $head !== '' && isset(DIGITAL_TYPES[$ext])
        && ($ext !== 'pdf' || $head === '%PDF-')
        && (!in_array($ext, ['zip', 'epub'], true) || str_starts_with($head, 'PK'));
    if (!$ok) {
        go($back, 'File not saved: use PDF, ZIP, EPUB, MP3 or MP4 within the upload limit (' . ini_get('upload_max_filesize') . '). Bigger files: use a download link.', true);
    }
    $dir = DATA_DIR . '/ebooks';
    if (!is_dir($dir)) {
        mkdir($dir, 0750, true);
    }
    $name = bin2hex(random_bytes(16)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], "{$dir}/{$name}")) {
        go($back, 'File not saved: check the permissions of the data folder.', true);
    }
    return $name;
}

/** Stores the email / mobile the admin signs in with; both empty means password only. */
function save_login_id(string $email, string $phone, string $back): void
{
    $email = strtolower(clean($email, 120));
    $phone = clean($phone, 20);
    if (($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) || ($phone !== '' && phone10($phone) === '')) {
        go($back, 'Enter a valid email / 10 digit mobile number, or leave it empty.', true);
    }
    save_setting('admin_email', $email);
    save_setting('admin_phone', $phone === '' ? '' : phone10($phone));
}

/** Saves the Android app outside the public folders and returns its name. */
function upload_apk(string $field, string $back): ?string
{
    $f = $_FILES[$field] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($f['error'] !== UPLOAD_ERR_OK || strtolower(pathinfo((string) $f['name'], PATHINFO_EXTENSION)) !== 'apk'
        || file_get_contents($f['tmp_name'], false, null, 0, 2) !== 'PK') {
        go($back, 'APK not saved: choose an .apk file within the upload limit (' . ini_get('upload_max_filesize') . ').', true);
    }
    $dir = DATA_DIR . '/ebooks';
    if (!is_dir($dir)) {
        mkdir($dir, 0750, true);
    }
    $name = bin2hex(random_bytes(16)) . '.apk';
    if (!move_uploaded_file($f['tmp_name'], "{$dir}/{$name}")) {
        go($back, 'APK not saved: check the permissions of the data folder.', true);
    }
    return $name;
}

function csv_cell(mixed $v): string
{
    $v = (string) $v;
    return preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v; // stop spreadsheet formulas
}

$passwordHash = s('admin_hash');
$loggedIn = $passwordHash !== '' && ($_SESSION['admin'] ?? '') === hash('sha256', $passwordHash);
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
$action = $post ? (string) ($_POST['action'] ?? '') : '';

if ($post && !csrf_ok($_POST['csrf'] ?? null)) {
    go('', 'Page expired. If you uploaded a large file, use a smaller one.', true);
}

// First run: the setup code is in data/setup-code.txt, which only the server owner can read.
$codeFile = DATA_DIR . '/setup-code.txt';
if ($passwordHash === '' && !is_file($codeFile)) {
    file_put_contents($codeFile, bin2hex(random_bytes(6)) . "\n");
}

if ($action === 'setup' && $passwordHash === '') {
    if (!rate_ok('login', 8, 900)) {
        go('', 'Too many attempts. Wait 15 minutes.', true);
    }
    $pass = (string) ($_POST['password'] ?? '');
    if (!hash_equals(trim((string) file_get_contents($codeFile)), trim((string) ($_POST['code'] ?? '')))) {
        go('', 'Wrong setup code.', true);
    }
    if (strlen($pass) < 10) {
        go('', 'Password must be at least 10 characters.', true);
    }
    save_login_id((string) ($_POST['login_email'] ?? ''), (string) ($_POST['login_phone'] ?? ''), '');
    save_setting('admin_hash', password_hash($pass, PASSWORD_DEFAULT));
    @unlink($codeFile);
    session_regenerate_id(true);
    $_SESSION['admin'] = hash('sha256', s('admin_hash'));
    go('', 'Admin password created.');
}

if ($action === 'login' && $passwordHash !== '') {
    if (!rate_ok('login', 8, 900)) {
        go('', 'Too many attempts. Wait 15 minutes.', true);
    }
    $given = strtolower(clean($_POST['login'] ?? '', 120));
    $idOk = (s('admin_email') === '' && s('admin_phone') === '')
        || (s('admin_email') !== '' && $given === s('admin_email'))
        || (s('admin_phone') !== '' && phone10($given) === s('admin_phone'));
    if (!password_verify((string) ($_POST['password'] ?? ''), $passwordHash) || !$idOk) {
        go('', 'Wrong login details.', true);
    }
    session_regenerate_id(true);
    $_SESSION['admin'] = hash('sha256', $passwordHash);
    go('');
}

if ($loggedIn && $post) {
    if ($action === 'logout') {
        $_SESSION = [];
        session_regenerate_id(true);
        go('');
    }
    if ($action === 'settings' && isset(SECTIONS[$_POST['section'] ?? ''])) {
        $section = $_POST['section'];
        $back = 's=' . $section;
        // Handle pictures first: a rejected file must not leave the form half saved.
        $uploaded = [];
        $link = trim((string) ($_POST['app_link'] ?? ''));
        if ($section === 'app' && $link !== '' && !preg_match('#^https://#i', $link)) {
            go($back, 'The app link must start with https://', true);
        }
        foreach (SECTIONS[$section][1] as $key => $def) {
            if (($def[1] ?? '') === 'image') {
                $uploaded[$key] = upload($key . '_file', $back);
            }
        }
        foreach (SECTIONS[$section][1] as $key => $def) {
            $type = $def[1] ?? 'text';
            if ($type === 'heading') {
                continue;
            }
            if ($type === 'apk') {
                $apk = upload_apk($key . '_file', $back);
                if ($apk !== null) {
                    save_setting($key, $apk);
                } elseif (isset($_POST[$key . '_remove'])) {
                    save_setting($key, '');
                }
                continue;
            }
            if ($type === 'toggle') {
                save_setting($key, isset($_POST[$key]) ? '1' : '0');
                continue;
            }
            $value = trim((string) ($_POST[$key] ?? ''));
            if ($type === 'secret') {
                if (isset($_POST[$key . '_clear'])) {
                    save_setting($key, '');
                } elseif ($value !== '') {
                    save_setting($key, $value);
                }
                continue;
            }
            if ($type === 'image') {
                $value = $uploaded[$key] ?? $value;
            }
            save_setting($key, $value);
        }
        go($back, 'Saved.');
    }
    if (($action === 'item_save' || $action === 'item_delete') && isset(LISTS[$_POST['type'] ?? ''])) {
        $type = $_POST['type'];
        $back = 'l=' . $type;
        $id = (int) ($_POST['id'] ?? 0);
        if ($action === 'item_delete') {
            db()->prepare('DELETE FROM items WHERE id = ? AND type = ?')->execute([$id, $type]);
            go($back, 'Deleted.');
        }
        if ($action === 'item_save' && in_array($type, ['book', 'page'], true) && clean($_POST['title'] ?? '') === '') {
            go($back, 'Please enter a name.', true);
        }
        $link = clean($_POST['link'] ?? '', 800);
        if ($link !== '' && !preg_match('#^https://#i', $link)) {
            go($back, 'The download link must start with https://', true);
        }
        $row = [
            clean($_POST['title'] ?? '', 200),
            clean($_POST['body'] ?? '', $type === 'page' ? 30000 : 2000),
            upload('image_file', $back) ?? clean($_POST['image'] ?? '', 500),
            max(0, (int) ($_POST['amount'] ?? 0)),
            clean($_POST['extra'] ?? '', 100),
            (int) ($_POST['sort'] ?? 0),
            isset($_POST['active']) ? 1 : 0,
        ];
        $file = $type === 'book' ? upload_digital($back) : null;
        if (in_array($type, ['sponsor', 'book'], true) && $row[3] < 1) {
            go($back, 'Please enter a price.', true);
        }
        if ($id) {
            db()->prepare('UPDATE items SET title=?, body=?, image=?, amount=?, extra=?, sort=?, active=? WHERE id=? AND type=?')->execute([...$row, $id, $type]);
        } else {
            db()->prepare('INSERT INTO items (title, body, image, amount, extra, sort, active, type) VALUES (?,?,?,?,?,?,?,?)')->execute([...$row, $type]);
        }
        $id = $id ?: (int) db()->lastInsertId();
        if ($type === 'book') {
            db()->prepare('UPDATE items SET mrp = ?, ask = ?, link = ? WHERE id = ?')
                ->execute([max(0, (int) ($_POST['mrp'] ?? 0)), clean($_POST['ask'] ?? '', 800), $link, $id]);
            if (isset($_POST['remove_file'])) {
                db()->prepare('UPDATE items SET file = "" WHERE id = ?')->execute([$id]);
            }
        }
        if ($file !== null) {
            db()->prepare('UPDATE items SET file = ? WHERE id = ? AND type = "book"')->execute([$file, $id]);
        }
        go($back, 'Saved.');
    }
    if ($action === 'message_delete') {
        db()->prepare('DELETE FROM messages WHERE id = ?')->execute([(int) $_POST['id']]);
        go('p=messages', 'Deleted.');
    }
    if ($action === 'recheck') {
        $d = donation_by('token', clean($_POST['token'] ?? '', 64));
        $d = $d ? refresh_donation($d) : null;
        go('p=orders', $d ? 'Status: ' . $d['status'] : 'Not found.', !$d);
    }
    if ($action === 'capi_test') {
        [$code, $raw] = meta_send('PageView', 'test_' . bin2hex(random_bytes(6)), meta_context(site_url()));
        go('s=meta', $code === 200 ? 'Meta accepted the test event.' : 'Meta test failed (' . $code . '): ' . mb_substr($raw, 0, 200), $code !== 200);
    }
    if ($action === 'login_id') {
        if (!password_verify((string) ($_POST['current'] ?? ''), $passwordHash)) {
            go('p=account', 'Current password is wrong.', true);
        }
        save_login_id((string) ($_POST['login_email'] ?? ''), (string) ($_POST['login_phone'] ?? ''), 'p=account');
        go('p=account', 'Login details saved.');
    }
    if ($action === 'password') {
        $new = (string) ($_POST['new'] ?? '');
        if (!password_verify((string) ($_POST['current'] ?? ''), $passwordHash) || strlen($new) < 10) {
            go('p=account', 'Current password is wrong, or the new one is under 10 characters.', true);
        }
        save_setting('admin_hash', password_hash($new, PASSWORD_DEFAULT));
        $_SESSION['admin'] = hash('sha256', s('admin_hash'));
        go('p=account', 'Password changed.');
    }
}

if ($loggedIn && isset($_GET['export'])) {
    $what = in_array($_GET['export'], ['messages', 'customers'], true) ? $_GET['export'] : 'orders';
    if ($what === 'customers') {
        $rows = customers();
        $cols = ['name', 'email', 'phone', 'orders', 'spent', 'last'];
    } else {
        $cols = $what === 'messages'
            ? ['created_at', 'kind', 'name', 'phone', 'email', 'message']
            : ['created_at', 'status', 'amount', 'name', 'phone', 'email', 'purpose', 'details', 'gateway', 'order_id', 'payment_id', 'paid_at'];
        $rows = db()->query('SELECT ' . implode(',', $cols) . ' FROM ' . ($what === 'messages' ? 'messages' : 'donations') . ' ORDER BY id DESC');
    }
    header('Content-Type: text/csv; charset=utf-8');
    header("Content-Disposition: attachment; filename={$what}.csv");
    $out = fopen('php://output', 'w');
    fputcsv($out, $cols, ',', '"', '');
    foreach ($rows as $r) {
        fputcsv($out, array_map('csv_cell', array_map(fn($c) => $r[$c], $cols)), ',', '"', '');
    }
    exit;
}

function customers(): array
{
    return db()->query('SELECT MAX(name) name, MAX(email) email, MAX(phone) phone, COUNT(*) orders, SUM(amount) spent, MAX(paid_at) last
        FROM donations WHERE status = "paid" GROUP BY CASE WHEN email <> "" THEN LOWER(email) ELSE phone END ORDER BY last DESC LIMIT 2000')->fetchAll();
}

function one(string $sql, array $args = []): int
{
    $st = db()->prepare($sql);
    $st->execute($args);
    return (int) $st->fetchColumn();
}

function icon(string $name): string
{
    $paths = [
        'dash' => 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',
        'orders' => 'M6 2l-3 4v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4zM3 6h18M16 10a4 4 0 01-8 0',
        'users' => 'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75',
        'box' => 'M21 16V8l-9-5-9 5v8l9 5zM3.3 7L12 12l8.7-5M12 22V12',
        'card' => 'M2 5h20v14H2zM2 10h20',
        'brand' => 'M12 2a10 10 0 100 20c1.7 0 2-1 2-2v-1a2 2 0 012-2h2a4 4 0 004-4c0-6-4.5-11-10-11zM7 11h.01M10 7h.01M15 7h.01',
        'home' => 'M3 11l9-8 9 8M5 10v11h14V10',
        'form' => 'M9 11l3 3 8-8M20 12v8H4V4h12',
        'page' => 'M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8zM14 2v6h6M8 13h8M8 17h8',
        'shield' => 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z',
        'chart' => 'M3 3v18h18M7 15l4-5 3 3 6-7',
        'mail' => 'M4 4h16v16H4zM4 6l8 7 8-7',
        'lock' => 'M5 11h14v10H5zM8 11V7a4 4 0 018 0v4',
        'phone' => 'M7 2h10a2 2 0 012 2v16a2 2 0 01-2 2H7a2 2 0 01-2-2V4a2 2 0 012-2zM11 18h2',
        'heart' => 'M12 21S3 15 3 8.5A4.5 4.5 0 0112 6a4.5 4.5 0 019 2.5C21 15 12 21 12 21z',
    ];
    return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="' . $paths[$name] . '"/></svg>';
}

function hidden(string $action, array $more = []): void
{
    echo '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '"><input type="hidden" name="action" value="' . e($action) . '">';
    foreach ($more as $k => $v) {
        echo '<input type="hidden" name="' . e($k) . '" value="' . e((string) $v) . '">';
    }
}

function image_field(string $name, string $label, string $value): void
{
    echo '<div class="field"><span>' . e($label) . '</span>';
    if ($value !== '') {
        echo '<img class="preview" src="' . e(img($value, 300)) . '" alt="">';
    }
    echo '<input name="' . e($name) . '" value="' . e($value) . '" placeholder="Image link (https://…)">'
        . '<small>or upload a new one:</small><input type="file" name="' . e($name) . '_file" accept="image/*"></div>';
}

function setting_field(string $key, array $def): void
{
    $label = $def[0];
    $type = $def[1] ?? 'text';
    $value = s($key);
    if ($type === 'heading') {
        echo '<h2>' . e($label) . '</h2>';
    } elseif ($type === 'image') {
        image_field($key, $label, $value);
    } elseif ($type === 'apk') {
        echo '<div class="field"><span>' . e($label) . '</span><p class="small">' . ($value !== '' ? '✅ APK uploaded' : 'No APK yet. Upload limit: ' . e(ini_get('upload_max_filesize')))
            . '</p><input type="file" name="' . $key . '_file" accept=".apk">'
            . ($value !== '' ? '<label class="check small"><input type="checkbox" name="' . $key . '_remove" value="1"> Remove this APK</label>' : '') . '</div>';
    } elseif ($type === 'toggle') {
        echo '<label class="check"><input type="checkbox" name="' . $key . '" value="1"' . ($value === '1' ? ' checked' : '') . '> ' . e($label) . '</label>';
    } elseif ($type === 'select') {
        echo '<label>' . e($label) . '<select name="' . $key . '">';
        foreach ($def[2] as $v => $t) {
            echo '<option value="' . e($v) . '"' . ($v === $value ? ' selected' : '') . '>' . e($t) . '</option>';
        }
        echo '</select></label>';
    } elseif ($type === 'secret') {
        echo '<label>' . e($label) . '<input type="password" name="' . $key . '" autocomplete="new-password" placeholder="'
            . ($value !== '' ? 'Saved ✓ (leave empty to keep)' : 'Not set') . '"></label>';
        if ($value !== '') {
            echo '<label class="check small"><input type="checkbox" name="' . $key . '_clear" value="1"> Remove saved value</label>';
        }
    } elseif ($type === 'area' || $type === 'bigarea') {
        echo '<label>' . e($label) . '<textarea name="' . $key . '" rows="' . ($type === 'area' ? 3 : 14) . '">' . e($value) . '</textarea></label>';
    } else {
        echo '<label>' . e($label) . '<input name="' . $key . '" value="' . e($value) . '"></label>';
    }
}

function item_form(string $type, ?array $item): void
{
    echo '<form method="post" enctype="multipart/form-data" class="box">';
    hidden('item_save', ['type' => $type, 'id' => $item['id'] ?? 0]);
    foreach (LISTS[$type][1] as $col => $label) {
        $v = (string) ($item[$col] ?? '');
        if ($col === 'file') {
            echo '<div class="field"><span>' . e($label) . '</span><p class="small">'
                . ($v !== '' ? '✅ File uploaded (.' . e(pathinfo($v, PATHINFO_EXTENSION)) . ')' : 'No file yet. PDF, ZIP, EPUB, MP3 or MP4, up to ' . e(ini_get('upload_max_filesize')) . '.')
                . '</p><input type="file" name="digital_file" accept=".pdf,.zip,.epub,.mp3,.mp4">'
                . ($v !== '' ? '<label class="check small"><input type="checkbox" name="remove_file" value="1"> Remove this file</label>' : '') . '</div>';
        } elseif ($col === 'image') {
            image_field('image', $label, $v);
        } elseif ($col === 'extra' && $type === 'page') {
            echo '<label>' . e($label) . '<select name="extra">';
            foreach (PAGE_PLACES as $k => $t) {
                echo '<option value="' . $k . '"' . ($k === ($v ?: 'footer') ? ' selected' : '') . '>' . e($t) . '</option>';
            }
            echo '</select></label>';
        } elseif ($col === 'body' || $col === 'ask') {
            echo '<label>' . e($label) . '<textarea name="' . $col . '" rows="' . ($type === 'page' ? 14 : 3) . '">' . e($v) . '</textarea></label>';
        } else {
            $attr = $col === 'amount' ? ' type="number" min="1" required' : ($col === 'mrp' ? ' type="number" min="0"' : ($col === 'title' ? ' required' : ''));
            echo '<label>' . e($label) . '<input name="' . $col . '" value="' . e($v) . '"' . $attr . '></label>';
        }
    }
    echo '<label>Order (smaller shows first)<input type="number" name="sort" value="' . (int) ($item['sort'] ?? 0) . '"></label>'
        . '<label class="check"><input type="checkbox" name="active" value="1"' . (($item['active'] ?? 1) ? ' checked' : '') . '> Show on website</label>'
        . '<button class="btn">' . ($item ? 'Save changes' : 'Add') . '</button></form>';
    if ($item) {
        echo '<form method="post" onsubmit="return confirm(\'Delete this entry?\')">';
        hidden('item_delete', ['type' => $type, 'id' => $item['id']]);
        echo '<button class="btn danger">Delete</button></form>';
    }
}

function list_page(string $type): void
{
    $label = LISTS[$type][0];
    $one = ['book' => 'product', 'page' => 'page'][$type] ?? 'entry';
    $edit = (string) ($_GET['edit'] ?? '');
    if ($edit !== '') {
        $item = null;
        foreach (items($type, false) as $i) {
            if ((string) $i['id'] === $edit) {
                $item = $i;
            }
        }
        echo '<p><a class="btn alt tiny" href="?l=' . $type . '">← Back to ' . e($label) . '</a></p><h1>' . ($item ? 'Edit ' : 'Add ') . $one . '</h1>';
        item_form($type, $item);
        return;
    }
    echo '<div class="head"><h1>' . e($label) . '</h1><a class="btn" href="?l=' . $type . '&amp;edit=new">＋ Add ' . $one . '</a></div>';
    $rows = items($type, false);
    if (!$rows) {
        echo '<div class="box">Nothing here yet.</div>';
        return;
    }
    echo '<div class="scroll"><table><tr><th></th><th>Name</th>' . ($type === 'book' ? '<th>Price</th>' : '') . '<th>Status</th><th></th></tr>';
    foreach ($rows as $i) {
        $status = $i['active'] ? '<span class="tag ok">Live</span>' : '<span class="tag">Hidden</span>';
        if ($type === 'book' && !product_ready($i)) {
            $status .= ' <span class="tag warn">No file / link</span>';
        }
        echo '<tr><td class="thumb">' . ($i['image'] !== '' ? '<img src="' . e(img($i['image'], 120)) . '" alt="">' : '') . '</td>'
            . '<td><b>' . e($i['title'] ?: '(no title)') . '</b></td>'
            . ($type === 'book' ? '<td>' . price_html($i) . '</td>' : '')
            . '<td>' . $status . '</td><td class="right">'
            . ($type === 'page' && $i['active'] ? '<a class="btn alt tiny" target="_blank" href="' . e(url('page.php?id=' . (int) $i['id'])) . '">View</a> ' : '')
            . '<a class="btn tiny" href="?l=' . $type . '&amp;edit=' . (int) $i['id'] . '">Edit</a></td></tr>';
    }
    echo '</table></div>';
}

/** Orders table used by the dashboard and the orders page. */
function orders_table(array $rows): void
{
    if (!$rows) {
        echo '<div class="box">No orders yet.</div>';
        return;
    }
    echo '<div class="scroll"><table><tr><th>Date</th><th>Customer</th><th>Amount</th><th>Items</th><th>Status</th></tr>';
    foreach ($rows as $d) {
        echo '<tr><td>' . e($d['created_at']) . '</td><td><b>' . e($d['name']) . '</b><br><small>' . e($d['phone']) . '<br>' . e($d['email']) . '</small>';
        foreach (json_decode($d['details'] ?: '[]', true) ?: [] as $q => $a) {
            echo '<br><small><i>' . e((string) $q) . ':</i> ' . e((string) $a) . '</small>';
        }
        echo '</td><td>₹' . number_format((int) $d['amount']) . '</td><td>' . e($d['purpose']) . '<br><small>' . e(ucfirst($d['gateway']) . ' ' . $d['order_id']) . '</small></td><td>';
        if ($d['status'] === 'paid') {
            echo '<span class="tag ok">Paid</span>';
            if ($d['books'] !== '') {
                echo '<br><a href="' . e(site_url('thank-you.php?t=' . $d['token'])) . '" target="_blank">Download page</a>';
            }
        } else {
            echo '<form method="post">';
            hidden('recheck', ['token' => $d['token']]);
            echo '<span class="tag warn">Not paid</span> <button class="btn alt tiny">Re-check</button></form>';
        }
        echo '</td></tr>';
    }
    echo '</table></div>';
}

$section = (string) ($_GET['s'] ?? '');
$list = (string) ($_GET['l'] ?? '');
$page = (string) ($_GET['p'] ?? '');
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$ngo = s('ngo_on') === '1';
$current = $section !== '' ? "s={$section}" : ($list !== '' ? "l={$list}" : ($page !== '' ? "p={$page}" : ''));

$menu = [
    '' => [['', 'Dashboard', 'dash'], ['p=orders', 'Orders', 'orders'], ['p=customers', 'Customers', 'users'], ['l=book', 'Products', 'box']],
    'Store setup' => [['s=payments', 'Payment Gateways', 'card'], ['s=checkout', 'Checkout Form', 'form'], ['s=app', 'Free App', 'phone'], ['s=general', 'General & Branding', 'brand']],
    'Website' => [['s=store', 'Home Page', 'home'], ['l=page', 'Pages', 'page'], ['s=policies', 'Policies', 'shield'], ['s=meta', 'Meta Pixel & CAPI', 'chart'], ['p=messages', 'Messages', 'mail']],
];
if ($ngo) {
    $menu['Foundation'] = array_map(fn($k) => [$k, str_starts_with($k, 's=') ? SECTIONS[substr($k, 2)][0] : LISTS[substr($k, 2)][0], 'heart'], NGO_PAGES);
}
$menu['Account'] = [['p=account', 'Login & Password', 'lock']];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Admin | <?= e(s('site_name')) ?></title>
<link rel="icon" href="<?= e(img(s('favicon'))) ?>">
<link rel="stylesheet" href="<?= e(url('assets/admin.css')) ?>?v=<?= filemtime(ROOT . '/assets/admin.css') ?>">
</head>
<body class="<?= $loggedIn ? 'in' : 'out' ?> t-<?= isset(THEMES[s('admin_theme')]) ? s('admin_theme') : 'indigo' ?>">
<?php if (!$loggedIn): ?>
  <form method="post" class="box login">
    <img src="<?= e(img(s('logo'))) ?>" alt="">
    <h1><?= $passwordHash === '' ? 'Create admin login' : 'Admin Login' ?></h1>
    <?php if ($flash): ?><p class="flash <?= $flash[1] ? 'err' : '' ?>"><?= e($flash[0]) ?></p><?php endif ?>
    <?php if ($passwordHash === ''): ?>
      <?php hidden('setup'); ?>
      <p class="small">Open the file <b>data/setup-code.txt</b> in your hosting File Manager and copy the code here.</p>
      <label>Setup code<input name="code" required autocomplete="off"></label>
      <label>Login email (optional)<input type="email" name="login_email" autocomplete="email"></label>
      <label>Login mobile (optional)<input type="tel" name="login_phone" autocomplete="tel"></label>
      <label>New password (min 10 characters)<input type="password" name="password" required minlength="10" autocomplete="new-password"></label>
    <?php else: ?>
      <?php hidden('login'); ?>
      <?php if (s('admin_email') !== '' || s('admin_phone') !== ''): ?>
        <label>Email or mobile number<input name="login" required autocomplete="username"></label>
      <?php endif ?>
      <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
    <?php endif ?>
    <button class="btn block">Continue</button>
  </form>
<?php else: ?>
  <input type="checkbox" id="nav" hidden>
  <aside>
    <div class="brand"><img src="<?= e(img(s('logo'))) ?>" alt=""><b><?= e(s('site_name')) ?></b></div>
    <?php foreach ($menu as $group => $links): ?>
      <?php if ($group !== ''): ?><h4><?= e($group) ?></h4><?php endif ?>
      <?php foreach ($links as [$q, $label, $ic]): ?>
        <a href="?<?= $q ?>"<?= $q === $current ? ' class="on"' : '' ?>><?= icon($ic) ?><?= e($label) ?></a>
      <?php endforeach ?>
    <?php endforeach ?>
  </aside>
  <div class="content">
  <header>
    <label for="nav" class="burger">☰</label>
    <a href="<?= e(url('index.php')) ?>" target="_blank">View website ↗</a>
    <form method="post"><?php hidden('logout'); ?><button class="btn alt tiny">Logout</button></form>
  </header>
  <main>
    <?php if ($flash): ?><p class="flash <?= $flash[1] ? 'err' : '' ?>"><?= e($flash[0]) ?></p><?php endif ?>

    <?php if (isset(SECTIONS[$section])): ?>
      <h1><?= e(SECTIONS[$section][0]) ?></h1>
      <?php if ($section === 'policies'): ?><p class="small">Start a line with <code>## </code> for a heading and <code>- </code> for a list. {name}, {phone}, {address}, {email}, {owner} are filled automatically.</p><?php endif ?>
      <form method="post" enctype="multipart/form-data">
        <?php hidden('settings', ['section' => $section]);
        echo '<div class="box">';
        $first = true;
        foreach (SECTIONS[$section][1] as $key => $def) {
            if (($def[1] ?? '') === 'heading') {
                echo $first ? '' : '</div><div class="box">';
                echo '<h2>' . e($def[0]);
                if ($section === 'payments') {
                    $name = $key === '_rz' ? 'razorpay' : 'cashfree';
                    echo isset(gateways()[$name]) ? ' <span class="tag ok">Active</span>' : ' <span class="tag warn">Not set up</span>';
                }
                echo '</h2>';
                if ($section === 'payments') {
                    echo '<p class="small">Webhook URL to add in the gateway dashboard' . ($key === '_rz' ? ' (events payment.captured, order.paid)' : ' (payment success)') . ':<br><code>'
                        . e(site_url('api/webhook.php?g=' . ($key === '_rz' ? 'razorpay' : 'cashfree'))) . '</code></p>';
                }
            } else {
                setting_field($key, $def);
            }
            $first = false;
        }
        echo '</div>'; ?>
        <button class="btn">Save changes</button>
      </form>
      <?php if ($section === 'meta'): ?>
        <form method="post" class="box"><?php hidden('capi_test'); ?>
          <p>Save first, then send a test event. Add a test event code to see it in Events Manager → Test Events.</p>
          <button class="btn alt">Send test event</button>
        </form>
        <h2>Last server events</h2>
        <div class="scroll"><table><tr><th>Time</th><th>Event</th><th>Status</th><th>Meta reply</th></tr>
        <?php foreach (db()->query('SELECT * FROM capi_log ORDER BY id DESC LIMIT 20') as $r): ?>
          <tr><td><?= e($r['created_at']) ?></td><td><?= e($r['event']) ?></td><td><?= (int) $r['status'] ?></td><td class="small"><?= e($r['response']) ?></td></tr>
        <?php endforeach ?></table></div>
      <?php endif ?>

    <?php elseif (isset(LISTS[$list])): ?>
      <?php list_page($list); ?>

    <?php elseif ($page === 'orders' || $page === 'donations'):
      $status = in_array($_GET['status'] ?? '', ['paid', 'pending'], true) ? $_GET['status'] : '';
      $q = clean($_GET['q'] ?? '', 80);
      $where = [];
      $args = [];
      if ($status !== '') {
          $where[] = $status === 'paid' ? 'status = "paid"' : 'status <> "paid"';
      }
      if ($q !== '') {
          $where[] = '(name LIKE ? OR phone LIKE ? OR email LIKE ? OR order_id LIKE ? OR purpose LIKE ?)';
          $args = array_fill(0, 5, "%{$q}%");
      }
      $st = db()->prepare('SELECT * FROM donations' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY id DESC LIMIT 300');
      $st->execute($args); ?>
      <div class="head"><h1>Orders</h1><a class="btn alt" href="?export=orders">Download CSV</a></div>
      <div class="tabs">
        <?php foreach (['' => 'All', 'paid' => 'Paid', 'pending' => 'Not paid'] as $k => $label): ?><a href="?p=orders&amp;status=<?= $k ?>"<?= $k === $status ? ' class="on"' : '' ?>><?= $label ?></a><?php endforeach ?>
        <form method="get"><input type="hidden" name="p" value="orders"><input name="q" value="<?= e($q) ?>" placeholder="Search name, mobile, email…"></form>
      </div>
      <?php orders_table($st->fetchAll()); ?>

    <?php elseif ($page === 'customers'): ?>
      <div class="head"><h1>Customers</h1><a class="btn alt" href="?export=customers">Download CSV</a></div>
      <?php $rows = customers(); if (!$rows): ?><div class="box">No customers yet. They appear after the first paid order.</div><?php else: ?>
      <div class="scroll"><table><tr><th>Name</th><th>Mobile</th><th>Email</th><th>Orders</th><th>Spent</th><th>Last order</th></tr>
      <?php foreach ($rows as $c): ?>
        <tr><td><b><?= e($c['name']) ?></b></td><td><?= e($c['phone']) ?></td><td><?= e($c['email']) ?></td><td><?= (int) $c['orders'] ?></td><td>₹<?= number_format((int) $c['spent']) ?></td><td><?= e($c['last']) ?></td></tr>
      <?php endforeach ?></table></div>
      <?php endif ?>

    <?php elseif ($page === 'messages'): ?>
      <div class="head"><h1>Messages</h1><a class="btn alt" href="?export=messages">Download CSV</a></div>
      <?php $rows = db()->query('SELECT * FROM messages ORDER BY id DESC LIMIT 300')->fetchAll(); ?>
      <?php if (!$rows): ?><div class="box">No messages yet.</div><?php endif ?>
      <?php foreach ($rows as $m): ?>
        <div class="box">
          <p><b><?= e($m['name']) ?></b> · <?= e($m['kind']) ?> · <small><?= e($m['created_at']) ?></small><br>
            <a href="tel:<?= e($m['phone']) ?>"><?= e($m['phone']) ?></a> <?= e($m['email']) ?></p>
          <p><?= nl2br(e($m['message'])) ?></p>
          <form method="post" onsubmit="return confirm('Delete this message?')"><?php hidden('message_delete', ['id' => $m['id']]); ?><button class="btn danger tiny">Delete</button></form>
        </div>
      <?php endforeach ?>

    <?php elseif ($page === 'account' || $page === 'password'): ?>
      <h1>Login &amp; Password</h1>
      <form method="post" class="box"><?php hidden('login_id'); ?>
        <h2>Login email / mobile</h2>
        <p class="small">After saving, you sign in with this email or mobile number and your password. Leave both empty to sign in with only the password.</p>
        <label>Email<input type="email" name="login_email" value="<?= e(s('admin_email')) ?>"></label>
        <label>Mobile number<input type="tel" name="login_phone" value="<?= e(s('admin_phone')) ?>"></label>
        <label>Current password<input type="password" name="current" required autocomplete="current-password"></label>
        <button class="btn">Save login</button>
      </form>
      <form method="post" class="box"><?php hidden('password'); ?>
        <h2>Change password</h2>
        <label>Current password<input type="password" name="current" required autocomplete="current-password"></label>
        <label>New password (min 10 characters)<input type="password" name="new" required minlength="10" autocomplete="new-password"></label>
        <button class="btn">Change password</button>
      </form>

    <?php else:
      $today = date('Y-m-d');
      $week = date('Y-m-d', strtotime('-6 days'));
      $month = date('Y-m-d', strtotime('-29 days'));
      $money = fn(string $from) => '₹' . number_format(one('SELECT COALESCE(SUM(amount),0) FROM donations WHERE status = "paid" AND paid_at >= ?', [$from]));
      $visitors = fn(string $from) => number_format(one('SELECT COUNT(DISTINCT visitor) FROM visits WHERE day >= ?', [$from]));
      $cards = [
          'Visitors' => [
              ['Today', $visitors($today), one('SELECT COALESCE(SUM(views),0) FROM visits WHERE day = ?', [$today]) . ' page views'],
              ['Last 7 days', $visitors($week), 'unique visitors'],
              ['Last 30 days', $visitors($month), one('SELECT COALESCE(SUM(views),0) FROM visits WHERE day >= ?', [$month]) . ' page views'],
          ],
          'Money received' => [
              ['Today', $money($today), ''], ['Last 7 days', $money($week), ''], ['Last 30 days', $money($month), ''], ['All time', $money('0'), ''],
          ],
          'Orders & customers' => [
              ['Paid orders', number_format(one('SELECT COUNT(*) FROM donations WHERE status = "paid"')), one('SELECT COUNT(*) FROM donations WHERE status = "paid" AND paid_at >= ?', [$today]) . ' today'],
              ['Not paid', number_format(one('SELECT COUNT(*) FROM donations WHERE status <> "paid"')), 'started but not completed'],
              ['Customers', number_format(count(customers())), 'who have paid'],
              ['Products', number_format(count(books(false))), count(books()) . ' live'],
          ],
      ]; ?>
      <h1>Dashboard</h1>
      <?php foreach ($cards as $title => $row): ?>
        <h3 class="cap"><?= e($title) ?></h3>
        <div class="stats<?= $title === 'Money received' ? ' money' : '' ?>">
          <?php foreach ($row as [$label, $value, $note]): ?><div class="box"><span><?= e($label) ?></span><b><?= e((string) $value) ?></b><small><?= e((string) $note) ?></small></div><?php endforeach ?>
        </div>
      <?php endforeach ?>
      <h3 class="cap">Recent orders</h3>
      <?php orders_table(db()->query('SELECT * FROM donations ORDER BY id DESC LIMIT 5')->fetchAll()); ?>
    <?php endif ?>
  </main>
  </div>
<?php endif ?>
<script>
// The host's firewall answers 403 to uploads whose file name has an apostrophe or similar, so tidy the name first.
document.querySelectorAll('input[type=file]').forEach((input) => {
  input.addEventListener('change', () => {
    const file = input.files[0];
    if (!file) return;
    const dot = file.name.lastIndexOf('.');
    const base = file.name.slice(0, dot < 0 ? undefined : dot).replace(/[^A-Za-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 60);
    const name = (base || 'file') + (dot < 0 ? '' : file.name.slice(dot).toLowerCase());
    if (name === file.name) return;
    const list = new DataTransfer();
    list.items.add(new File([file], name, { type: file.type }));
    input.files = list.files;
  });
});
document.querySelectorAll('input[type=password]').forEach((input) => {
  const wrap = document.createElement('span');
  wrap.className = 'pw';
  input.before(wrap);
  const eye = document.createElement('button');
  eye.type = 'button';
  eye.setAttribute('aria-label', 'Show password');
  eye.innerHTML = '<svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12zM12 15a3 3 0 100-6 3 3 0 000 6z"/></svg>';
  eye.addEventListener('click', () => {
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    eye.classList.toggle('on', show);
    eye.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
  });
  wrap.append(input, eye);
});
</script>
</body>
</html>
