<?php
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';
$item = null;
foreach (items('sponsor') as $i) {
    if ((int) $i['id'] === (int) ($_GET['item'] ?? 0)) {
        $item = $i;
    }
}
page_head('Donate');
?>
<div class="banner"><div class="wrap"><h1>Donate</h1></div></div>
<section class="section"><div class="wrap narrow" data-view-content><?php donate_widget($item); ?></div></section>
<?php page_foot();
