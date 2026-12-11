<?php
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';
$full = s('contact_on') === '1';
page_head('Contact Us', 'contact.php');
?>
<div class="banner"><div class="wrap"><h1>Contact Us</h1></div></div>
<?php if ($full): $tel = preg_replace('/[^\d+]/', '', s('phone')); ?>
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
<?php else: ?>
<section class="section"><div class="wrap narrow prose">
  <h2><?= e(s('site_name')) ?></h2>
  <p>For questions about donations, receipts, refunds or privacy, please reach us using these details.</p>
  <p>📞 Phone: <?= e(s('phone')) ?></p>
  <?php if (s('email') !== ''): ?><p>✉️ Email: <?= e(s('email')) ?></p><?php endif ?>
  <p>📍 Address: <?= e(s('address')) ?></p>
</div></section>
<?php endif ?>
<?php page_foot();
