<?php
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';
page_head('Bhagavad Gita', 'gita.php');
$chapters = require __DIR__ . '/lib/chapters.php';
?>
<div class="banner"><div class="wrap"><h1>श्रीमद्भगवद्गीता</h1></div></div>
<section class="section"><div class="wrap split">
  <img class="portrait" src="<?= e(img(s('gita_image'))) ?>" alt="Shri Krishna with flute">
  <div><h2><?= e(s('gita_title')) ?></h2><?= rich(s('gita_text')) ?><a class="btn grad" href="<?= e(url('books.php')) ?>">Shop E-Books</a></div>
</div></section>
<section class="section soft"><div class="wrap">
  <h2 class="title">The 18 Chapters</h2>
  <div class="chapters">
    <?php foreach ($chapters as $i => [$name, $hindi, $about]): ?>
      <div class="card chapter"><b><?= $i + 1 ?></b><div><h3><?= e($name) ?></h3><p class="small"><?= e($hindi) ?></p><p class="muted small"><?= e($about) ?></p></div></div>
    <?php endforeach ?>
  </div>
</div></section>
<?php page_foot();
