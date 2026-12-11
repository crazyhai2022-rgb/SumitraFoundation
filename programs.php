<?php
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';
page_head('Our Causes', 'programs.php');
?>
<div class="banner"><div class="wrap"><h1>Our Causes</h1></div></div>
<section class="section"><div class="wrap"><?php program_cards(items('program')); ?></div></section>
<?php if ($list = items('sponsor')): ?>
<section class="section soft"><div class="wrap"><h2 class="title">Sponsor an Item</h2><?php sponsor_cards($list); ?></div></section>
<?php endif ?>
<?php page_foot();
