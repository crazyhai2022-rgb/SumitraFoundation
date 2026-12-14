<?php
// The "Free App" button: the Play Store link if there is one, otherwise the uploaded APK.
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';

$link = s('app_link');
if (preg_match('#^https://#i', $link)) {
    header('Location: ' . $link);
    exit;
}
$file = s('app_file');
if ($file !== '' && is_file(ebook_path($file))) {
    $name = trim(preg_replace('/[^A-Za-z0-9]+/', '-', s('site_name')), '-') ?: 'app';
    session_write_close();
    header('Content-Type: application/vnd.android.package-archive');
    header('Content-Disposition: attachment; filename="' . $name . '.apk"');
    header('Content-Length: ' . filesize(ebook_path($file)));
    readfile(ebook_path($file));
    exit;
}
page_head('Our App');
?>
<section class="section"><div class="wrap narrow"><div class="card pad center">
  <h1>📱 Our app is coming soon</h1>
  <p>Please check back in a little while.</p>
  <p><a class="btn" href="<?= e(url('books.php')) ?>">See E-Books</a></p>
</div></div></section>
<?php page_foot();
