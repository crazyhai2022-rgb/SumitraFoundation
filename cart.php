<?php
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';
page_head('Your Cart');
$gw = gateways();
$catalogue = array_map(fn($b) => ['id' => (int) $b['id'], 'title' => $b['title'], 'price' => (int) $b['amount']], books());
$fields = checkout_fields(books());
?>
<div class="banner"><div class="wrap"><h1>Your Cart</h1></div></div>
<script>window.SF_BOOKS = <?= json_encode($catalogue, JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<section class="section soft"><div class="wrap narrow">
  <div class="card donate center" data-cart-empty hidden>
    <p>Your cart is empty.</p>
    <a class="btn" href="<?= e(url('books.php')) ?>">Browse E-Books</a>
  </div>
  <div class="card donate" data-cart hidden>
    <div data-cart-list></div>
    <div class="summary"><span>Total</span><b data-cart-total></b></div>
    <form class="donate-form checkout-form" data-live="<?= $gw ? 1 : 0 ?>" novalidate>
      <label>Full name <input name="name" required maxlength="80" autocomplete="name"></label>
      <label>Email <input name="email" type="email" required maxlength="120" autocomplete="email"></label>
      <label>Mobile number <input name="phone" type="tel" required maxlength="15" autocomplete="tel"></label>
      <?php foreach ($fields as $key => $f): ?>
        <label data-for="<?= e(implode(',', $f['for'])) ?>"><?= e($f['label']) ?><?= $f['required'] ? '' : ' (optional)' ?> <input name="<?= e($key) ?>" maxlength="300"<?= $f['required'] ? ' required' : '' ?>></label>
      <?php endforeach ?>
      <?php if (count($gw) > 1): ?>
        <div class="gateways">
          <?php $first = true; foreach ($gw as $k => $label): ?>
            <label><input type="radio" name="gateway" value="<?= $k ?>"<?= $first ? ' checked' : '' ?>> <?= $label ?></label>
          <?php $first = false; endforeach ?>
        </div>
      <?php elseif ($gw): ?>
        <input type="hidden" name="gateway" value="<?= array_key_first($gw) ?>">
      <?php endif ?>
      <p class="form-msg" role="alert"></p>
      <button class="btn block big grad" type="submit">BUY NOW</button>
      <p class="muted small center">🔒 Secure checkout • UPI, Card, NetBanking, Wallet</p>
    </form>
  </div>
</div></section>
<?php page_foot();
