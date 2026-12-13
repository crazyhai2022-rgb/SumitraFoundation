<?php
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';
$book = books_by_ids([(int) ($_GET['id'] ?? 0)])[0] ?? null;
if (!$book) {
    http_response_code(404);
}
page_head($book['title'] ?? 'Book not found', 'books.php');
if (!$book): ?>
<section class="section"><div class="wrap narrow center"><h1>Book not found</h1><a class="btn" href="<?= e(url('books.php')) ?>">See all e-books</a></div></section>
<?php else: $price = (int) $book['amount']; ?>
<section class="section"><div class="wrap split product" data-view-content="<?= e($book['title']) ?>" data-price="<?= $price ?>">
  <div class="product-cover"><?= book_cover($book, 800) ?></div>
  <div>
    <span class="eyebrow"><?= e($book['extra']) ?></span>
    <h1><?= e($book['title']) ?></h1>
    <p><?= e($book['body']) ?></p>
    <p class="price"><?= price_html($book) ?></p>
    <ul><li><?= e(product_kind($book)) ?></li><li>Download after payment is confirmed</li><li>Read on phone, tablet or computer</li></ul>
    <p><button class="btn big grad" type="button" data-buy="<?= (int) $book['id'] ?>" data-price="<?= $price ?>">Buy Now</button>
      <button class="btn big alt" type="button" data-add="<?= (int) $book['id'] ?>" data-price="<?= $price ?>">Add to Cart</button></p>
  </div>
</div></section>
<section class="section soft"><div class="wrap">
  <h2 class="title">More E-Books</h2>
  <?php book_grid(array_slice(array_values(array_filter(books(), fn($b) => $b['id'] !== $book['id'])), 0, 4)); ?>
</div></section>
<?php endif;
page_foot();
