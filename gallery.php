<?php
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';
ngo_only();
page_head('Gallery', 'gallery.php');
?>
<div class="banner"><div class="wrap"><h1>Gallery</h1></div></div>
<section class="section"><div class="wrap gallery">
<?php foreach (items('gallery') as $i): ?>
  <figure><img loading="lazy" src="<?= e(img($i['image'], 700)) ?>" alt="<?= e($i['title']) ?>"><figcaption><?= e($i['title']) ?></figcaption></figure>
<?php endforeach ?>
</div></section>
<?php page_foot();
