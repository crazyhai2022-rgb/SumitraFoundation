<?php
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';
// ErrorDocument sends unknown addresses here; keep the 404 status for them.
if (http_response_code() === 404 || !preg_match('#(/|/index\.php)$#', (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    http_response_code(404);
}
page_head('', 'index.php');
$chapters = require __DIR__ . '/lib/chapters.php';
?>
<section class="hero gita-hero" style="background-image:linear-gradient(90deg,rgba(11,22,48,.92),rgba(11,22,48,.45)),url('<?= e(img(s('store_image'), 1800)) ?>')">
  <div class="wrap">
    <p class="om">॥ ॐ श्री कृष्णाय नमः ॥</p>
    <h1><?= e(s('store_title')) ?></h1>
    <p><?= e(s('store_text')) ?></p>
    <a class="btn big grad" href="#books">Shop E-Books</a>
    <?php if (s('gita_on') === '1'): ?><a class="btn big ghost" href="<?= e(url('gita.php')) ?>">Explore The Gita</a><?php endif ?>
  </div>
</section>

<?php if (s('gita_on') === '1'): ?>
<section class="shloka"><div class="wrap">
  <p lang="sa">कर्मण्येवाधिकारस्ते मा फलेषु कदाचन।<br>मा कर्मफलहेतुर्भूर्मा ते सङ्गोऽस्त्वकर्मणि॥</p>
  <small>You have a right to your work, never to its fruits. — Bhagavad Gita 2.47</small>
</div></section>
<?php endif ?>

<section class="section" id="books"><div class="wrap">
  <p class="eyebrow center">Our E-Books</p>
  <h2 class="title"><?= e(s('shop_title')) ?></h2>
  <p class="sub">Instant download after purchase</p>
  <?php book_grid(books()); ?>
</div></section>

<?php if (s('gita_on') === '1'): ?>
<section class="section soft"><div class="wrap split">
  <img class="portrait" loading="lazy" src="<?= e(img(s('gita_image'))) ?>" alt="Shri Krishna with flute">
  <div>
    <span class="eyebrow">Bhagavad Gita</span>
    <h2><?= e(s('gita_title')) ?></h2>
    <?= rich(s('gita_text')) ?>
    <a class="btn alt" href="<?= e(url('gita.php')) ?>">All 18 Chapters</a>
  </div>
</div></section>

<section class="section dark"><div class="wrap">
  <div class="stats">
    <div><b>18</b><span>Chapters</span></div>
    <div><b>700</b><span>Verses</span></div>
    <div><b><?= count(books()) ?></b><span>E-Books</span></div>
  </div>
</div></section>

<section class="section"><div class="wrap">
  <h2 class="title">Begin With A Chapter</h2>
  <div class="chapters">
    <?php foreach (array_slice($chapters, 0, 6) as $i => [$name, $hindi, $about]): ?>
      <div class="card chapter"><b><?= $i + 1 ?></b><div><h3><?= e($name) ?></h3><p class="muted small"><?= e($about) ?></p></div></div>
    <?php endforeach ?>
  </div>
</div></section>

<?php endif ?>

<?php if (s('ngo_on') === '1'): ?>
<section class="cta"><div class="wrap">
  <div><h2>Seva With <?= e(s('site_name')) ?></h2><p>Support education and food for people in need.</p></div>
  <a class="btn big light" href="<?= e(url('foundation.php')) ?>">See Our Work</a>
</div></section>
<?php endif ?>
<?php page_foot();
