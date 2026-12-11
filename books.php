<?php
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';
page_head('Bhagavad Gita E-Books', 'books.php');
?>
<div class="banner"><div class="wrap"><h1>Bhagavad Gita E-Books</h1></div></div>
<section class="section"><div class="wrap"><?php book_grid(books()); ?></div></section>
<?php page_foot();
