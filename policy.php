<?php
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';
$pages = ['privacy' => 'Privacy Policy', 'terms' => 'Terms & Conditions', 'refund' => 'Refund Policy', 'delivery' => 'Delivery Policy'];
$p = isset($pages[$_GET['p'] ?? '']) ? $_GET['p'] : 'privacy';
$text = str_replace("\r", '', s($p . '_policy'));
if (s('ngo_on') !== '1') {
    // A shop without the charity sections does not talk about donations.
    $text = preg_replace('/^## Donations\n.*?(?=^## |\z)/ms', '', $text);
    $text = str_replace(['order, donate or', 'Order and donation details', 'your order or donation'], ['order or', 'Order details', 'your order'], $text);
}
page_head($pages[$p]);
?>
<div class="banner"><div class="wrap"><h1><?= e($pages[$p]) ?></h1></div></div>
<section class="section"><div class="wrap narrow prose"><?= rich($text) ?></div></section>
<?php page_foot();
