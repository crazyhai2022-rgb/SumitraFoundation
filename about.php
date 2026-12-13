<?php
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';
ngo_only();
page_head('About Us', 'about.php');
?>
<div class="banner"><div class="wrap"><h1>About Us</h1></div></div>
<section class="section"><div class="wrap split">
  <img src="<?= e(img(s('about_image'))) ?>" alt="">
  <div><h2><?= e(s('about_title')) ?></h2><?= rich(s('about_text')) ?></div>
</div></section>
<section class="section soft"><div class="wrap grid2">
  <div class="card pad"><h3>🎯 Our Mission</h3><p><?= e(s('mission')) ?></p></div>
  <div class="card pad"><h3>🌟 Our Vision</h3><p><?= e(s('vision')) ?></p></div>
</div></section>
<?php page_foot();
