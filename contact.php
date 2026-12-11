<?php
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';
if (s('contact_on') !== '1') {
    header('Location: ' . url('index.php'));
    exit;
}
page_head('Contact Us', 'contact.php');
$tel = preg_replace('/[^\d+]/', '', s('phone'));
?>
<div class="banner"><div class="wrap"><h1>Contact Us</h1></div></div>
<section class="section"><div class="wrap grid2">
  <div>
    <h2>We would love to hear from you</h2>
    <p>📞 <a href="tel:<?= e($tel) ?>" data-track="Contact"><?= e(s('phone')) ?></a></p>
    <?php if (s('email') !== ''): ?><p>✉️ <a href="mailto:<?= e(s('email')) ?>" data-track="Contact"><?= e(s('email')) ?></a></p><?php endif ?>
    <p>📍 <?= e(s('address')) ?></p>
    <iframe class="map" loading="lazy" title="Map" src="https://www.google.com/maps?q=<?= e(rawurlencode(s('address'))) ?>&output=embed"></iframe>
  </div>
  <?php contact_form(); ?>
</div></section>
<?php page_foot();
