<?php
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';
$pages = ['privacy' => 'Privacy Policy', 'terms' => 'Terms & Conditions', 'refund' => 'Refund Policy', 'delivery' => 'Delivery Policy'];
$p = isset($pages[$_GET['p'] ?? '']) ? $_GET['p'] : 'privacy';
page_head($pages[$p]);
?>
<div class="banner"><div class="wrap"><h1><?= e($pages[$p]) ?></h1></div></div>
<section class="section"><div class="wrap narrow prose"><?= rich(s($p . '_policy')) ?></div></section>
<?php page_foot();
