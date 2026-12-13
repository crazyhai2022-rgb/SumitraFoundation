<?php
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';
ngo_only();

$item = null;
foreach (items('sponsor') as $i) {
    if ((int) $i['id'] === (int) ($_GET['item'] ?? 0)) {
        $item = $i;
    }
}
$qty = max(1, min(100, (int) ($_GET['qty'] ?? 1)));
$amount = $item ? (int) $item['amount'] * $qty : (int) ($_GET['amount'] ?? 0);
if ($amount < max(1, (int) s('min_amount')) || $amount > 500000) {
    $amount = 0;
}
page_head('Donate');
?>
<div class="banner"><div class="wrap"><h1>Donate</h1></div></div>
<section class="section soft"><div class="wrap narrow" data-view-content>
  <?php $amount ? checkout_form($amount, $item, $qty) : donate_box(); ?>
</div></section>
<?php page_foot();
