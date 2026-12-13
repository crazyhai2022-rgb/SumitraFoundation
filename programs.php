<?php
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';
ngo_only();
page_head('Our Causes', 'programs.php');
?>
<div class="banner"><div class="wrap"><h1>Our Causes</h1></div></div>
<section class="section"><div class="wrap"><?php program_cards(items('program')); ?></div></section>
<?php if ($list = items('sponsor')) {
    sponsor_section($list);
} ?>
<?php page_foot();
