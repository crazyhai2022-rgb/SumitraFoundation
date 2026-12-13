<?php
require __DIR__ . '/../lib/app.php';
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

// field types: text, area, bigarea, image, secret, toggle, select
const SECTIONS = [
    'logo' => ['Logo', [
        'logo' => ['Header logo (top of website)', 'image'], 'logo_full' => ['Footer / share logo', 'image'],
        'favicon' => ['Browser tab icon (small square)', 'image'],
    ]],
    'store' => ['Gita Store', [
        'store_title' => ['Home heading'], 'store_text' => ['Home text', 'area'], 'store_image' => ['Home background image', 'image'],
        'gita_title' => ['About Gita heading'], 'gita_text' => ['About Gita text', 'bigarea'], 'gita_image' => ['About Gita image', 'image'],
    ]],
    'general' => ['Site & Contact', [
        'site_name' => ['Foundation name'], 'tagline' => ['Tagline'],
        'site_url' => ['Website address (e.g. https://yourdomain.org)'],
        'phone' => ['Mobile number'], 'email' => ['Email'], 'address' => ['Address'], 'owner_name' => ['Business owner name'],
        'facebook' => ['Facebook link'], 'instagram' => ['Instagram link'], 'youtube' => ['YouTube link'],
        'contact_on' => ['Show Contact in top menu, contact form and volunteer strip', 'toggle'],
        'seo_title' => ['Google title'], 'seo_description' => ['Google description', 'area'],
    ]],
    'content' => ['Page Text & Images', [
        'topbar' => ['Top strip text (empty = hidden)'],
        'hero_title' => ['Home heading'], 'hero_text' => ['Home text', 'area'],
        'hero_image' => ['Home background image', 'image'], 'hero_button' => ['Home button text'],
        'about_title' => ['About heading'], 'about_text' => ['About text', 'bigarea'], 'about_image' => ['About image', 'image'],
        'mission' => ['Mission', 'area'], 'vision' => ['Vision', 'area'],
        'india_image' => ['India banner (above the volunteer strip; empty = hidden)', 'image'],
        'sponsor_label' => ['Sponsor small heading'], 'sponsor_title' => ['Sponsor heading'], 'sponsor_text' => ['Sponsor text', 'area'], 'sponsor_note' => ['Sponsor transparency note', 'area'],
        'cta_title' => ['Volunteer strip heading'], 'cta_text' => ['Volunteer strip text'],
    ]],
    'payments' => ['Donation & Payments', [
        'donate_title' => ['Donation box heading'], 'donate_text' => ['Donation box text'],
        'amounts' => ['Amount buttons: amount=small text, comma separated'], 'min_amount' => ['Minimum amount ₹'],
        '_rz' => ['Razorpay', 'heading'],
        'razorpay_on' => ['Use Razorpay', 'toggle'], 'razorpay_key' => ['Key ID'],
        'razorpay_secret' => ['Key Secret', 'secret'], 'razorpay_webhook_secret' => ['Webhook Secret', 'secret'],
        '_cf' => ['Cashfree', 'heading'],
        'cashfree_on' => ['Use Cashfree', 'toggle'], 'cashfree_mode' => ['Mode', 'select', ['sandbox' => 'Test (sandbox)', 'production' => 'Live (production)']],
        'cashfree_app_id' => ['App ID'], 'cashfree_secret' => ['Secret Key', 'secret'],
        '_upi' => ['Direct UPI (optional)', 'heading'],
        'upi_id' => ['UPI ID'], 'upi_name' => ['Payee name'], 'upi_qr' => ['QR code image', 'image'],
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
    'book' => ['Products (E-Books)', ['title' => 'Product name (book title)', 'body' => 'Description', 'image' => 'Cover photo (an uploaded image is shown as the full cover)', 'amount' => 'Price ₹', 'extra' => 'Language / sub-title', 'file' => 'E-book PDF']],
    'page' => ['Pages', ['title' => 'Page name', 'body' => 'Page content (## heading, - list, blank line = new paragraph)', 'image' => 'Top photo (optional)', 'extra' => 'Where to show the link']],
    'program' => ['Our Causes', ['title' => 'Title', 'body' => 'Description', 'image' => 'Image', 'extra' => 'Emoji icon']],
    'sponsor' => ['Sponsor Items', ['title' => 'Item name', 'body' => 'Description', 'image' => 'Image', 'amount' => 'Price ₹', 'extra' => 'Target quantity (0 = no progress bar)']],
    'gallery' => ['Gallery', ['title' => 'Caption', 'image' => 'Image']],
    'stat' => ['Impact Numbers', ['title' => 'Number (e.g. 500+)', 'body' => 'Label (e.g. Meals served)']],
    'trust' => ['Registrations', ['title' => 'Name (e.g. 12A, 80G, NGO Darpan)', 'body' => 'Registration number / note']],
    'testimonial' => ['Testimonials', ['title' => 'Person name', 'body' => 'Their words']],
];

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

/** Saves an uploaded PDF outside the public folders and returns its name. */
function upload_pdf(string $back): ?string
{
    $f = $_FILES['pdf_file'] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($f['error'] !== UPLOAD_ERR_OK || file_get_contents($f['tmp_name'], false, null, 0, 5) !== '%PDF-') {
        go($back, 'PDF not saved: choose a PDF file within the hosting upload limit (' . ini_get('upload_max_filesize') . ').', true);
    }
    $dir = DATA_DIR . '/ebooks';
    if (!is_dir($dir)) {
        mkdir($dir, 0750, true);
    }
    $name = bin2hex(random_bytes(16)) . '.pdf';
    if (!move_uploaded_file($f['tmp_name'], "{$dir}/{$name}")) {
        go($back, 'PDF not saved: check the permissions of the data folder.', true);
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
    if (!password_verify((string) ($_POST['password'] ?? ''), $passwordHash)) {
        go('', 'Wrong password.', true);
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
        $row = [
            clean($_POST['title'] ?? '', 200),
            clean($_POST['body'] ?? '', $type === 'page' ? 30000 : 2000),
            upload('image_file', $back) ?? clean($_POST['image'] ?? '', 500),
            max(0, (int) ($_POST['amount'] ?? 0)),
            clean($_POST['extra'] ?? '', 100),
            (int) ($_POST['sort'] ?? 0),
            isset($_POST['active']) ? 1 : 0,
        ];
        $pdf = $type === 'book' ? upload_pdf($back) : null;
        if (in_array($type, ['book', 'page'], true) && $row[0] === '') {
            go($back, 'Please enter a name.', true);
        }
        if (in_array($type, ['sponsor', 'book'], true) && $row[3] < 1) {
            go($back, 'Please enter a price.', true);
        }
        if ($id) {
            db()->prepare('UPDATE items SET title=?, body=?, image=?, amount=?, extra=?, sort=?, active=? WHERE id=? AND type=?')->execute([...$row, $id, $type]);
        } else {
            db()->prepare('INSERT INTO items (title, body, image, amount, extra, sort, active, type) VALUES (?,?,?,?,?,?,?,?)')->execute([...$row, $type]);
        }
        if ($pdf !== null) {
            db()->prepare('UPDATE items SET file = ? WHERE id = ? AND type = "book"')->execute([$pdf, $id ?: (int) db()->lastInsertId()]);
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
        go('p=donations', $d ? 'Status: ' . $d['status'] : 'Not found.', !$d);
    }
    if ($action === 'capi_test') {
        [$code, $raw] = meta_send('PageView', 'test_' . bin2hex(random_bytes(6)), meta_context(site_url()));
        go('s=meta', $code === 200 ? 'Meta accepted the test event.' : 'Meta test failed (' . $code . '): ' . mb_substr($raw, 0, 200), $code !== 200);
    }
    if ($action === 'password') {
        $new = (string) ($_POST['new'] ?? '');
        if (!password_verify((string) ($_POST['current'] ?? ''), $passwordHash) || strlen($new) < 10) {
            go('p=password', 'Current password is wrong, or the new one is under 10 characters.', true);
        }
        save_setting('admin_hash', password_hash($new, PASSWORD_DEFAULT));
        $_SESSION['admin'] = hash('sha256', s('admin_hash'));
        go('p=password', 'Password changed.');
    }
}

if ($loggedIn && isset($_GET['export'])) {
    $table = $_GET['export'] === 'messages' ? 'messages' : 'donations';
    $cols = $table === 'messages'
        ? ['created_at', 'kind', 'name', 'phone', 'email', 'message']
        : ['created_at', 'status', 'amount', 'name', 'phone', 'email', 'purpose', 'gateway', 'order_id', 'payment_id', 'paid_at'];
    header('Content-Type: text/csv; charset=utf-8');
    header("Content-Disposition: attachment; filename={$table}.csv");
    $out = fopen('php://output', 'w');
    fputcsv($out, $cols, ',', '"', '');
    foreach (db()->query('SELECT ' . implode(',', $cols) . " FROM {$table} ORDER BY id DESC") as $r) {
        fputcsv($out, array_map('csv_cell', $r), ',', '"', '');
    }
    exit;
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
            echo '<div class="field"><span>' . e($label) . '</span><p class="small">' . ($v !== '' ? '✅ PDF uploaded' : '⚠️ No PDF yet: customers cannot buy this book until you upload it.')
                . '</p><input type="file" name="pdf_file" accept="application/pdf"></div>';
        } elseif ($col === 'image') {
            image_field('image', $label, $v);
        } elseif ($col === 'extra' && $type === 'page') {
            echo '<label>' . e($label) . '<select name="extra">';
            foreach (PAGE_PLACES as $k => $t) {
                echo '<option value="' . $k . '"' . ($k === ($v ?: 'footer') ? ' selected' : '') . '>' . e($t) . '</option>';
            }
            echo '</select></label>';
        } elseif ($col === 'body') {
            echo '<label>' . e($label) . '<textarea name="body" rows="' . ($type === 'page' ? 14 : 3) . '">' . e($v) . '</textarea></label>';
        } else {
            echo '<label>' . e($label) . '<input name="' . $col . '" value="' . e($v) . '"' . ($col === 'amount' ? ' type="number" min="1"' : '') . '></label>';
        }
    }
    echo '<label>Order (smaller shows first)<input type="number" name="sort" value="' . (int) ($item['sort'] ?? 0) . '"></label>'
        . '<label class="check"><input type="checkbox" name="active" value="1"' . (($item['active'] ?? 1) ? ' checked' : '') . '> Show on website</label>'
        . '<button class="btn">' . ($item ? 'Save' : 'Add') . '</button></form>';
    if ($item) {
        echo '<form method="post" onsubmit="return confirm(\'Delete this entry?\')">';
        hidden('item_delete', ['type' => $type, 'id' => $item['id']]);
        echo '<button class="btn danger">Delete</button></form>';
    }
}

$section = (string) ($_GET['s'] ?? '');
$list = (string) ($_GET['l'] ?? '');
$page = (string) ($_GET['p'] ?? '');
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Admin | <?= e(s('site_name')) ?></title>
<link rel="icon" href="<?= e(img(s('favicon'))) ?>">
<link rel="stylesheet" href="<?= e(url('assets/admin.css')) ?>">
</head>
<body class="<?= $loggedIn ? 'in' : 'out' ?>">
<?php if (!$loggedIn): ?>
  <form method="post" class="box login">
    <img src="<?= e(img(s('logo'))) ?>" alt="">
    <h1><?= $passwordHash === '' ? 'Create admin password' : 'Admin Login' ?></h1>
    <?php if ($flash): ?><p class="flash <?= $flash[1] ? 'err' : '' ?>"><?= e($flash[0]) ?></p><?php endif ?>
    <?php if ($passwordHash === ''): ?>
      <?php hidden('setup'); ?>
      <p class="small">Open the file <b>data/setup-code.txt</b> in your hosting File Manager and copy the code here.</p>
      <label>Setup code<input name="code" required autocomplete="off"></label>
      <label>New password (min 10 characters)<input type="password" name="password" required minlength="10" autocomplete="new-password"></label>
    <?php else: ?>
      <?php hidden('login'); ?>
      <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
    <?php endif ?>
    <button class="btn">Continue</button>
  </form>
<?php else: ?>
  <aside>
    <b><?= e(s('site_name')) ?></b>
    <a href="?">Dashboard</a>
    <a href="?p=donations">Orders &amp; Donations</a>
    <a href="?p=messages">Enquiries</a>
    <h4>Settings</h4>
    <?php foreach (SECTIONS as $k => $v): ?><a href="?s=<?= $k ?>"><?= e($v[0]) ?></a><?php endforeach ?>
    <h4>Lists</h4>
    <?php foreach (LISTS as $k => $v): ?><a href="?l=<?= $k ?>"><?= e($v[0]) ?></a><?php endforeach ?>
    <h4>Account</h4>
    <a href="?p=password">Change password</a>
    <a href="<?= e(url('index.php')) ?>" target="_blank">View website ↗</a>
    <form method="post"><?php hidden('logout'); ?><button class="btn alt">Logout</button></form>
  </aside>
  <main>
    <?php if ($flash): ?><p class="flash <?= $flash[1] ? 'err' : '' ?>"><?= e($flash[0]) ?></p><?php endif ?>

    <?php if (isset(SECTIONS[$section])): ?>
      <h1><?= e(SECTIONS[$section][0]) ?></h1>
      <?php if ($section === 'payments'): ?>
        <div class="box small">
          <p>Add these webhook addresses in your gateway dashboard (HTTPS required):</p>
          <p>Razorpay (events <b>payment.captured</b>, <b>order.paid</b>):<br><code><?= e(site_url('api/webhook.php?g=razorpay')) ?></code></p>
          <p>Cashfree (payment success):<br><code><?= e(site_url('api/webhook.php?g=cashfree')) ?></code></p>
        </div>
      <?php endif ?>
      <?php if ($section === 'policies'): ?><p class="small">Start a line with <code>## </code> for a heading and <code>- </code> for a list. {name}, {phone}, {address}, {email} are filled automatically.</p><?php endif ?>
      <form method="post" enctype="multipart/form-data" class="box">
        <?php hidden('settings', ['section' => $section]);
        foreach (SECTIONS[$section][1] as $key => $def) {
            setting_field($key, $def);
        } ?>
        <button class="btn">Save</button>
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
      <h1><?= e(LISTS[$list][0]) ?></h1>
      <?php if (in_array($list, ['stat', 'trust', 'testimonial'], true)): ?>
        <p class="small">This section stays hidden on the website until you add an entry. Add only real, verifiable information.</p>
      <?php endif ?>
      <details><summary>＋ Add new<?= $list === 'book' ? ' product' : ($list === 'page' ? ' page' : '') ?></summary><?php item_form($list, null); ?></details>
      <?php foreach (items($list, false) as $item): ?>
        <?php if ($list === 'page' && $item['active']): ?><p class="small"><a href="<?= e(url('page.php?id=' . (int) $item['id'])) ?>" target="_blank">View “<?= e($item['title']) ?>” ↗</a></p><?php endif ?>
        <details><summary><?= e($item['title'] ?: '(no title)') ?><?= $item['active'] ? '' : ' — hidden' ?><?= $list === 'book' && $item['file'] === '' ? ' — ⚠️ PDF missing' : '' ?></summary><?php item_form($list, $item); ?></details>
      <?php endforeach ?>

    <?php elseif ($page === 'donations'): ?>
      <h1>Orders &amp; Donations</h1>
      <p><a class="btn alt" href="?export=donations">Download CSV</a></p>
      <div class="scroll"><table><tr><th>Date</th><th>Name</th><th>Mobile</th><th>Amount</th><th>Purpose</th><th>Gateway</th><th>Status</th></tr>
      <?php foreach (db()->query('SELECT * FROM donations ORDER BY id DESC LIMIT 300') as $d): ?>
        <tr><td><?= e($d['created_at']) ?></td><td><?= e($d['name']) ?><br><small><?= e($d['email']) ?></small></td><td><?= e($d['phone']) ?></td>
          <td>₹<?= number_format((int) $d['amount']) ?></td><td><?= e($d['purpose']) ?></td><td><?= e($d['gateway']) ?><br><small><?= e($d['order_id']) ?></small></td>
          <td><?php if ($d['status'] === 'paid'): ?><span class="paid">Paid</span><?php if ($d['books'] !== ''): ?><br><a href="<?= e(site_url('thank-you.php?t=' . $d['token'])) ?>" target="_blank">Download page</a><?php endif ?><?php else: ?>
            <form method="post"><?php hidden('recheck', ['token' => $d['token']]); ?>Not paid <button class="btn alt tiny">Re-check</button></form><?php endif ?></td></tr>
      <?php endforeach ?></table></div>

    <?php elseif ($page === 'messages'): ?>
      <h1>Enquiries</h1>
      <p><a class="btn alt" href="?export=messages">Download CSV</a></p>
      <?php foreach (db()->query('SELECT * FROM messages ORDER BY id DESC LIMIT 300') as $m): ?>
        <div class="box">
          <p><b><?= e($m['name']) ?></b> · <?= e($m['kind']) ?> · <small><?= e($m['created_at']) ?></small><br>
            <a href="tel:<?= e($m['phone']) ?>"><?= e($m['phone']) ?></a> <?= e($m['email']) ?></p>
          <p><?= nl2br(e($m['message'])) ?></p>
          <form method="post" onsubmit="return confirm('Delete this enquiry?')"><?php hidden('message_delete', ['id' => $m['id']]); ?><button class="btn danger tiny">Delete</button></form>
        </div>
      <?php endforeach ?>

    <?php elseif ($page === 'password'): ?>
      <h1>Change password</h1>
      <form method="post" class="box"><?php hidden('password'); ?>
        <label>Current password<input type="password" name="current" required autocomplete="current-password"></label>
        <label>New password (min 10 characters)<input type="password" name="new" required minlength="10" autocomplete="new-password"></label>
        <button class="btn">Change</button>
      </form>

    <?php else:
      $paid = db()->query('SELECT COUNT(*) c, COALESCE(SUM(amount),0) t FROM donations WHERE status="paid"')->fetch();
      $today = db()->prepare('SELECT COALESCE(SUM(amount),0) FROM donations WHERE status="paid" AND paid_at LIKE ?');
      $today->execute([date('Y-m-d') . '%']);
      $msgs = db()->query('SELECT COUNT(*) FROM messages')->fetchColumn(); ?>
      <h1>Dashboard</h1>
      <div class="stats">
        <div class="box"><b>₹<?= number_format((int) $paid['t']) ?></b>Total received</div>
        <div class="box"><b>₹<?= number_format((int) $today->fetchColumn()) ?></b>Today</div>
        <div class="box"><b><?= (int) $paid['c'] ?></b>Paid orders</div>
        <div class="box"><b><?= (int) $msgs ?></b>Enquiries</div>
      </div>
      <div class="box quick">
        <h2>Edit website</h2>
        <a class="btn" href="?s=logo">Change logo</a>
        <a class="btn" href="?l=book">Add / edit products</a>
        <a class="btn" href="?l=page">Add / edit pages</a>
        <a class="btn" href="?s=policies">Edit policies</a>
      </div>
      <div class="box">
        <h2>Setup checklist</h2>
        <p><?= array_filter(books(), fn($b) => $b['file'] === '') ? '⬜' : '✅' ?> <a href="?l=book">E-book PDF files uploaded</a></p>
        <p><?= gateways() ? '✅' : '⬜' ?> <a href="?s=payments">Payment gateway (Razorpay / Cashfree)</a></p>
        <p><?= s('pixel_id') !== '' ? '✅' : '⬜' ?> <a href="?s=meta">Meta Pixel ID</a></p>
        <p><?= s('capi_token') !== '' ? '✅' : '⬜' ?> <a href="?s=meta">Conversions API token</a></p>
        <p><?= s('site_url') !== '' ? '✅' : '⬜' ?> <a href="?s=general">Website address</a></p>
        <p><?= s('email') !== '' ? '✅' : '⬜' ?> <a href="?s=general">Email</a></p>
      </div>
    <?php endif ?>
  </main>
<?php endif ?>
</body>
</html>
