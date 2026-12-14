<?php

function page_head(string $title = '', string $active = ''): void
{
    $title = $title === '' ? s('seo_title') : $title . ' | ' . s('site_name');
    $pixel = preg_replace('/\D/', '', s('pixel_id'));
    $pageEventId = 'pv_' . bin2hex(random_bytes(10));
    $nav = ['index.php' => 'Home', 'books.php' => 'E-Books', 'gita.php' => 'Bhagavad Gita', 'foundation.php' => 'Foundation', 'contact.php' => 'Contact'];
    count_visit();
    if (s('ngo_on') !== '1') {
        unset($nav['foundation.php']);
    }
    if (s('gita_on') !== '1') {
        unset($nav['gita.php']);
    }
    if (s('contact_on') !== '1') {
        unset($nav['contact.php']);
    }
    foreach (items('page') as $pg) {
        if (in_array($pg['extra'], ['menu', 'both'], true)) {
            $nav['page.php?id=' . (int) $pg['id']] = $pg['title'];
        }
    }
    ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e(s('seo_description')) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e(s('seo_description')) ?>">
<meta property="og:image" content="<?= e(site_url(s('logo_full'))) ?>">
<?php if (s('domain_verification') !== ''): ?>
<meta name="facebook-domain-verification" content="<?= e(s('domain_verification')) ?>">
<?php endif ?>
<link rel="icon" href="<?= e(img(s('favicon'))) ?>">
<link rel="stylesheet" href="<?= e(url('assets/style.css')) ?>?v=<?= filemtime(ROOT . '/assets/style.css') ?>">
<script>
window.SF = <?= json_encode([
    'base' => base_path(),
    'csrf' => csrf_token(),
    'pageEventId' => $pageEventId,
    'pixel' => $pixel,
    'cashfreeMode' => s('cashfree_mode') === 'production' ? 'production' : 'sandbox',
    'name' => s('site_name'),
    'logo' => img(s('logo')),
], JSON_HEX_TAG | JSON_HEX_AMP) ?>;
</script>
<?php if ($pixel !== ''): ?>
<script>
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
document,'script','https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '<?= $pixel ?>');
fbq('track', 'PageView', {}, {eventID: SF.pageEventId});
</script>
<noscript><img height="1" width="1" style="display:none" alt="" src="https://www.facebook.com/tr?id=<?= $pixel ?>&ev=PageView&noscript=1"></noscript>
<?php endif ?>
</head>
<body>
<?php if (s('topbar') !== ''): ?>
<div class="topbar"><?= e(s('topbar')) ?></div>
<?php endif ?>
<header class="header">
  <div class="wrap header-in">
    <a class="brand" href="<?= e(url('index.php')) ?>">
      <img src="<?= e(img(s('logo'))) ?>" alt="">
      <span><b><?= e(s('site_name')) ?></b><small><?= e(s('tagline')) ?></small></span>
    </a>
    <button class="menu-btn" aria-label="Menu" aria-expanded="false">☰</button>
    <nav class="nav">
      <?php foreach ($nav as $href => $label): ?>
        <a href="<?= e(url($href)) ?>"<?= $active === $href ? ' class="on"' : '' ?>><?= e($label) ?></a>
      <?php endforeach ?>
      <a class="cart-link" href="<?= e(url('cart.php')) ?>">🛒 Cart <b data-cart-count>0</b></a>
      <?php if (s('app_on') === '1'): ?>
        <a class="btn" href="<?= e(url('app.php')) ?>">📱 <?= e(s('app_label')) ?></a>
      <?php endif ?>
    </nav>
  </div>
</header>
<main>
<?php
}

function page_foot(): void
{
    ?>
</main>
<footer class="footer">
  <div class="wrap footer-grid">
    <div>
      <img class="footer-logo" src="<?= e(img(s('logo_full'))) ?>" alt="<?= e(s('site_name')) ?>">
      <p><?= e(s('tagline')) ?></p>
      <p class="social">
        <?php foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube'] as $k => $label): ?>
          <?php if (preg_match('#^https://#', s($k))): ?><a href="<?= e(s($k)) ?>" target="_blank" rel="noopener"><?= $label ?></a><?php endif ?>
        <?php endforeach ?>
      </p>
    </div>
    <div>
      <h3>Quick Links</h3>
      <a href="<?= e(url('books.php')) ?>">E-Books</a>
      <?php if (s('gita_on') === '1'): ?><a href="<?= e(url('gita.php')) ?>">Bhagavad Gita</a><?php endif ?>
      <?php if (s('ngo_on') === '1'): ?>
        <a href="<?= e(url('about.php')) ?>">About Us</a>
        <a href="<?= e(url('foundation.php')) ?>">Foundation Work</a>
        <a href="<?= e(url('gallery.php')) ?>">Gallery</a>
        <a href="<?= e(url('donate.php')) ?>">Donate</a>
      <?php endif ?>
      <a href="<?= e(url('cart.php')) ?>">Cart</a>
    </div>
    <div>
      <h3>Our Details</h3>
      <span>📞 <?= e(s('phone')) ?></span>
      <?php if (s('email') !== ''): ?><span>✉️ <?= e(s('email')) ?></span><?php endif ?>
      <span>📍 <?= e(s('address')) ?></span>
    </div>
    <div>
      <h3>Information</h3>
      <a href="<?= e(url('policy.php?p=privacy')) ?>">Privacy Policy</a>
      <a href="<?= e(url('policy.php?p=terms')) ?>">Terms &amp; Conditions</a>
      <a href="<?= e(url('policy.php?p=refund')) ?>">Refund Policy</a>
      <a href="<?= e(url('policy.php?p=delivery')) ?>">Delivery Policy</a>
      <a href="<?= e(url('contact.php')) ?>">Contact Us</a>
      <?php foreach (items('page') as $pg): if (in_array($pg['extra'], ['footer', 'both'], true)): ?>
        <a href="<?= e(url('page.php?id=' . (int) $pg['id'])) ?>"><?= e($pg['title']) ?></a>
      <?php endif; endforeach ?>
    </div>
  </div>
  <div class="wrap copyright">© <?= date('Y') ?> <?= e(s('site_name')) ?>. All rights reserved.</div>
</footer>
<script src="<?= e(url('assets/site.js')) ?>?v=<?= filemtime(ROOT . '/assets/site.js') ?>"></script>
</body>
</html>
<?php
}

/** Step 1: choose an amount. Continues to the payment page. */
function donate_box(): void
{
    $min = max(1, (int) s('min_amount'));
    $gw = gateways();
    ?>
<div class="card donate" id="donate">
  <h2><?= e(s('donate_title')) ?></h2>
  <p class="muted"><?= e(s('donate_text')) ?></p>
  <form class="amount-form" action="<?= e(url('donate.php')) ?>" method="get">
    <div class="amounts">
      <?php foreach (explode(',', s('amounts')) as $part):
          [$a, $label] = array_pad(explode('=', $part, 2), 2, '');
          if ((int) $a < $min) {
              continue;
          } ?>
        <button type="button" data-amount="<?= (int) $a ?>"><b>₹<?= number_format((int) $a) ?></b><?php if (trim($label) !== ''): ?><small><?= e(trim($label)) ?></small><?php endif ?></button>
      <?php endforeach ?>
    </div>
    <label>Or enter a custom amount
      <span class="rupee"><input type="number" name="amount" min="<?= $min ?>" max="500000" inputmode="numeric" placeholder="Enter amount" required></span>
    </label>
    <button class="btn block big grad" type="submit" data-label>SELECT AN AMOUNT</button>
    <p class="muted small center">🔒 Secure checkout<?= $gw ? ' powered by ' . e(implode(' / ', $gw)) : '' ?> • UPI, Card, NetBanking, Wallet</p>
  </form>
</div>
<?php
}

/** Step 2: donor details and payment. */
function checkout_form(int $amount, ?array $item, int $qty): void
{
    $gw = gateways();
    ?>
<div class="card donate">
  <h2>Complete Your Donation</h2>
  <div class="summary">
    <span><?= $item ? e($item['title']) . ' × ' . $qty : 'Donation' ?></span>
    <b>₹<?= number_format($amount) ?></b>
  </div>
  <form class="donate-form" data-live="<?= $gw ? 1 : 0 ?>" novalidate>
    <?php if ($item): ?>
      <input type="hidden" name="item_id" value="<?= (int) $item['id'] ?>">
      <input type="hidden" name="qty" value="<?= $qty ?>">
    <?php else: ?>
      <input type="hidden" name="amount" value="<?= $amount ?>">
    <?php endif ?>
    <label>Full name <input name="name" required maxlength="80" autocomplete="name"></label>
    <label>Email <input name="email" type="email" maxlength="120" autocomplete="email"></label>
    <label>Mobile number <input name="phone" type="tel" required maxlength="15" autocomplete="tel"></label>
    <?php if (count($gw) > 1): ?>
      <div class="gateways">
        <?php $first = true; foreach ($gw as $k => $label): ?>
          <label><input type="radio" name="gateway" value="<?= $k ?>"<?= $first ? ' checked' : '' ?>> Donate with <?= $label ?></label>
        <?php $first = false; endforeach ?>
      </div>
    <?php elseif ($gw): ?>
      <input type="hidden" name="gateway" value="<?= array_key_first($gw) ?>">
    <?php endif ?>
    <p class="form-msg" role="alert"></p>
    <button class="btn block big grad" type="submit">DONATE ₹<?= number_format($amount) ?> ❤️</button>
    <p class="muted small center">🔒 Secure checkout • UPI, Card, NetBanking, Wallet</p>
    <p class="center"><a class="link" href="<?= e(url('donate.php')) ?>">← Change amount</a></p>
  </form>

  <?php if (s('upi_id') !== ''):
      $upi = 'upi://pay?pa=' . rawurlencode(s('upi_id')) . '&pn=' . rawurlencode(s('upi_name')) . '&cu=INR&am=' . $amount; ?>
    <div class="upi">
      <h3>Donate by UPI</h3>
      <?php if (s('upi_qr') !== ''): ?><img src="<?= e(img(s('upi_qr'))) ?>" alt="UPI QR code"><?php endif ?>
      <p><b><?= e(s('upi_id')) ?></b></p>
      <a class="btn alt" href="<?= e($upi) ?>">Open UPI App</a>
    </div>
  <?php endif ?>
</div>
<?php
}

function program_cards(array $programs): void
{
    echo '<div class="cards">';
    foreach ($programs as $p) {
        echo '<article class="card tile">';
        if ($p['image'] !== '') {
            echo '<img loading="lazy" src="' . e(img($p['image'], 600)) . '" alt="' . e($p['title']) . '">';
        }
        echo '<div><h3>' . e(trim($p['extra'] . ' ' . $p['title'])) . '</h3><p>' . e($p['body']) . '</p>'
            . '<a class="link" href="' . e(url('donate.php')) . '">Support this cause →</a></div></article>';
    }
    echo '</div>';
}

function sponsor_section(array $list, string $class = 'soft'): void
{
    $st = db()->prepare('SELECT COALESCE(SUM(qty), 0) FROM donations WHERE item_id = ? AND status = "paid"');
    ?>
<section class="section <?= e($class) ?>" id="sponsor"><div class="wrap">
  <p class="eyebrow center"><?= e(s('sponsor_label')) ?></p>
  <h2 class="title"><?= e(s('sponsor_title')) ?></h2>
  <p class="sub"><?= e(s('sponsor_text')) ?></p>
  <div class="cards">
    <?php foreach ($list as $p):
        $st->execute([$p['id']]);
        $done = (int) $st->fetchColumn();
        $goal = (int) $p['extra'];
        $price = (int) $p['amount']; ?>
      <form class="card sponsor" action="<?= e(url('donate.php')) ?>" method="get">
        <input type="hidden" name="item" value="<?= (int) $p['id'] ?>">
        <?php if ($p['image'] !== ''): ?><img loading="lazy" src="<?= e(img($p['image'], 600)) ?>" alt="<?= e($p['title']) ?>"><?php endif ?>
        <?php if ($goal > 0): ?>
          <div class="goal"><span><?= $done ?> of <?= $goal ?> sponsored</span><span><?= min(100, (int) round($done * 100 / $goal)) ?>%</span></div>
          <progress max="<?= $goal ?>" value="<?= min($done, $goal) ?>"></progress>
        <?php endif ?>
        <h3><?= e($p['title']) ?></h3>
        <p class="price">₹<?= number_format($price) ?></p>
        <p class="muted small"><?= e($p['body']) ?></p>
        <div class="qty">Quantity
          <span><button type="button" data-step="-1" aria-label="Less">−</button><input name="qty" value="1" inputmode="numeric" data-price="<?= $price ?>" aria-label="Quantity"><button type="button" data-step="1" aria-label="More">+</button></span>
        </div>
        <p class="total">Total: ₹<span data-total><?= number_format($price) ?></span></p>
        <button class="btn block grad" type="submit">DONATE NOW ❤️</button>
      </form>
    <?php endforeach ?>
  </div>
  <div class="badges"><span>🔒 Secure Donation</span><span>🤝 Used For Charitable Work</span></div>
  <?php if (s('sponsor_note') !== ''): ?><p class="muted small center"><?= e(s('sponsor_note')) ?></p><?php endif ?>
</div></section>
<?php
}

function contact_form(): void
{
    ?>
<form class="card contact-form" novalidate>
  <h2>Send us a message</h2>
  <label>I want to
    <select name="kind"><option value="contact">Ask a question</option><option value="volunteer">Volunteer</option><option value="csr">Partner / CSR</option></select>
  </label>
  <label>Full name <input name="name" required maxlength="80" autocomplete="name"></label>
  <label>Mobile number <input name="phone" type="tel" required maxlength="15" autocomplete="tel"></label>
  <label>Email (optional) <input name="email" type="email" maxlength="120" autocomplete="email"></label>
  <label>Message <textarea name="message" rows="4" maxlength="2000"></textarea></label>
  <input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
  <p class="form-msg" role="alert"></p>
  <button class="btn block" type="submit">Send</button>
</form>
<?php
}

function book_grid(array $list): void
{
    echo '<div class="shop">';
    foreach ($list as $b) {
        $href = e(url('book.php?id=' . (int) $b['id']));
        echo '<article class="card book"><a href="' . $href . '">' . book_cover($b) . '</a>'
            . '<h3><a href="' . $href . '">' . e($b['title']) . '</a></h3>'
            . '<p class="muted small">' . e($b['body']) . '</p>'
            . '<p class="price">' . price_html($b) . ' <small>' . product_kind($b) . '</small></p>'
            . '<button class="btn alt block" type="button" data-add="' . (int) $b['id'] . '" data-price="' . (int) $b['amount'] . '">Add to Cart</button>'
            . '<button class="btn grad block" type="button" data-buy="' . (int) $b['id'] . '" data-price="' . (int) $b['amount'] . '">Buy Now</button></article>';
    }
    echo '</div>';
}
