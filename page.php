<?php
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';
$id = (int) ($_GET['id'] ?? 0);
$found = array_values(array_filter(items('page'), fn($p) => (int) $p['id'] === $id))[0] ?? null;
if (!$found) {
    http_response_code(404);
}
page_head($found ? $found['title'] : 'Page not found', 'page.php?id=' . $id);
?>
<div class="banner"><div class="wrap"><h1><?= e($found ? $found['title'] : 'Page not found') ?></h1></div></div>
<section class="section"><div class="wrap narrow prose">
<?php if ($found): ?>
  <?php if ($found['image'] !== ''): ?><img class="page-photo" src="<?= e(img($found['image'], 1000)) ?>" alt=""><?php endif ?>
  <?= rich($found['body']) ?>
<?php else: ?>
  <p><a href="<?= e(url('index.php')) ?>">Back to Home</a></p>
<?php endif ?>
</div></section>
<?php page_foot();
