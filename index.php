<?php
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';
// ErrorDocument sends unknown addresses here; keep the 404 status for them.
if (http_response_code() === 404 || !preg_match('#(/|/index\.php)$#', (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    http_response_code(404);
}
page_head('', 'index.php');
?>
<section class="hero" style="background-image:linear-gradient(rgba(11,22,48,.78),rgba(11,22,48,.62)),url('<?= e(img(s('hero_image'), 1800)) ?>')">
  <div class="wrap">
    <h1><?= e(s('hero_title')) ?></h1>
    <p><?= e(s('hero_text')) ?></p>
    <a class="btn big" href="#donate"><?= e(s('hero_button')) ?> ❤️</a>
  </div>
</section>

<section class="wrap narrow lift"><?php donate_widget(); ?></section>

<?php if ($list = items('sponsor')): ?>
<section class="section"><div class="wrap">
  <h2 class="title">Sponsor an Item</h2>
  <p class="sub">Choose exactly what your donation supports.</p>
  <?php sponsor_cards($list); ?>
</div></section>
<?php endif ?>

<section class="section soft"><div class="wrap split">
  <img loading="lazy" src="<?= e(img(s('about_image'))) ?>" alt="">
  <div>
    <span class="eyebrow">About Us</span>
    <h2><?= e(s('about_title')) ?></h2>
    <?= rich(s('about_text')) ?>
    <a class="btn alt" href="<?= e(url('about.php')) ?>">Read More</a>
  </div>
</div></section>

<?php if ($list = items('program')): ?>
<section class="section"><div class="wrap">
  <h2 class="title">What We Do</h2>
  <p class="sub">Compassion in action</p>
  <?php program_cards($list); ?>
</div></section>
<?php endif ?>

<?php if ($list = items('stat')): ?>
<section class="section dark"><div class="wrap">
  <h2 class="title">Our Impact So Far</h2>
  <div class="stats"><?php foreach ($list as $i): ?><div><b><?= e($i['title']) ?></b><span><?= e($i['body']) ?></span></div><?php endforeach ?></div>
</div></section>
<?php endif ?>

<?php if ($list = items('trust')): ?>
<section class="section"><div class="wrap">
  <h2 class="title">Donate With Confidence</h2>
  <div class="cards small-cards"><?php foreach ($list as $i): ?><div class="card pad center"><h3>✅ <?= e($i['title']) ?></h3><p class="muted"><?= e($i['body']) ?></p></div><?php endforeach ?></div>
</div></section>
<?php endif ?>

<?php if ($list = items('testimonial')): ?>
<section class="section soft"><div class="wrap">
  <h2 class="title">Words That Keep Us Moving</h2>
  <div class="cards"><?php foreach ($list as $i): ?><blockquote class="card pad"><p>“<?= e($i['body']) ?>”</p><b><?= e($i['title']) ?></b></blockquote><?php endforeach ?></div>
</div></section>
<?php endif ?>

<?php if (s('india_image') !== ''): ?>
<section class="india"><img loading="lazy" width="736" height="350" src="<?= e(img(s('india_image'), 1600)) ?>" alt="India — our culture and our people"></section>
<?php endif ?>

<section class="cta"><div class="wrap">
  <div><h2><?= e(s('cta_title')) ?></h2><p><?= e(s('cta_text')) ?></p></div>
  <a class="btn big light" href="<?= e(url('contact.php')) ?>">Become a Volunteer</a>
</div></section>
<?php page_foot();
