<?php
// The "Free App" page. The app itself is sent only when the visitor presses the download button (?get=1).
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';

$link = preg_match('#^https://#i', s('app_link')) ? s('app_link') : '';
$file = s('app_file') !== '' && is_file(ebook_path(s('app_file'))) ? ebook_path(s('app_file')) : '';
$title = s('app_title') ?: s('site_name');

if (isset($_GET['get']) && ($link !== '' || $file !== '')) {
    if ($link !== '') {
        header('Location: ' . $link);
        exit;
    }
    $name = trim(preg_replace('/[^A-Za-z0-9]+/', '-', $title), '-') ?: 'app';
    session_write_close();
    header('Content-Type: application/vnd.android.package-archive');
    header('Content-Disposition: attachment; filename="' . $name . '.apk"');
    header('Content-Length: ' . filesize($file));
    readfile($file);
    exit;
}

$fromStore = str_starts_with($link, 'https://play.google.com/');
$source = $link !== '' ? ($fromStore ? 'Available on Google Play Store' : 'Official download link')
    : ($file !== '' ? 'Android APK from ' . s('site_name') . ' • ' . number_format(filesize($file) / 1048576, 1) . ' MB' : '');
page_head('Our App');
?>
<section class="section soft"><div class="wrap narrow"><div class="card pad center app-card">
  <img class="app-icon" src="<?= e(img(s('app_icon') ?: s('logo'), 300)) ?>" alt="">
  <h1><?= e($title) ?></h1>
  <?php if ($source !== ''): ?>
    <p class="app-source"><?= e($source) ?></p>
    <p><a class="btn big grad" href="<?= e(url('app.php?get=1')) ?>"<?= $link !== '' ? ' target="_blank" rel="noopener"' : '' ?>>⬇ <?= e(s('app_download')) ?></a></p>
    <?php if ($link === ''): ?><p class="muted small">After downloading, open the file. If your phone asks, allow installing from this browser. Android only.</p><?php endif ?>
  <?php else: ?>
    <p class="app-source">Coming soon</p>
    <p><a class="btn" href="<?= e(url('books.php')) ?>">See E-Books</a></p>
  <?php endif ?>
  <div class="prose app-about"><?= rich(s('app_text')) ?></div>
  <?php if (s('app_screen') !== ''): ?><img class="app-screen" src="<?= e(img(s('app_screen'), 800)) ?>" alt="App screenshot"><?php endif ?>
</div></div></section>
<?php page_foot();
