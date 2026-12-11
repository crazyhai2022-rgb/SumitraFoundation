<?php

function page_head(string $title = '', string $active = ''): void
{
    $title = $title === '' ? s('seo_title') : $title . ' | ' . s('site_name');
    $pixel = preg_replace('/\D/', '', s('pixel_id'));
    $pageEventId = 'pv_' . bin2hex(random_bytes(10));
    $nav = ['index.php' => 'Home', 'about.php' => 'About Us', 'programs.php' => 'Our Causes', 'gallery.php' => 'Gallery', 'contact.php' => 'Contact'];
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
<link rel="icon" href="<?= e(url('assets/favicon.png')) ?>">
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
        <a href="<?= e(url($href)) ?>"<?= $active === $href ? ' class="on"' : '' ?>><?= $label ?></a>
      <?php endforeach ?>
      <a class="btn" href="<?= e(url('donate.php')) ?>">Donate Now</a>
    </nav>
  </div>
</header>
<main>
<?php
}

function page_foot(): void
{
    $tel = preg_replace('/[^\d+]/', '', s('phone'));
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
      <a href="<?= e(url('about.php')) ?>">About Us</a>
      <a href="<?= e(url('programs.php')) ?>">Our Causes</a>
      <a href="<?= e(url('gallery.php')) ?>">Gallery</a>
      <a href="<?= e(url('donate.php')) ?>">Donate</a>
    </div>
    <div>
      <h3>Contact Us</h3>
      <a href="tel:<?= e($tel) ?>" data-track="Contact">📞 <?= e(s('phone')) ?></a>
      <?php if (s('email') !== ''): ?><a href="mailto:<?= e(s('email')) ?>" data-track="Contact">✉️ <?= e(s('email')) ?></a><?php endif ?>
      <span>📍 <?= e(s('address')) ?></span>
    </div>
    <div>
      <h3>Information</h3>
      <a href="<?= e(url('policy.php?p=privacy')) ?>">Privacy Policy</a>
      <a href="<?= e(url('policy.php?p=terms')) ?>">Terms &amp; Conditions</a>
      <a href="<?= e(url('policy.php?p=refund')) ?>">Refund Policy</a>
    </div>
  </div>
  <div class="wrap copyright">© <?= date('Y') ?> <?= e(s('site_name')) ?>. All rights reserved.</div>
</footer>
<script src="<?= e(url('assets/site.js')) ?>?v=<?= filemtime(ROOT . '/assets/site.js') ?>"></script>
</body>
</html>
<?php
}

function donate_widget(?array $item = null): void
{
    $min = max(1, (int) s('min_amount'));
    $amounts = array_filter(array_map('intval', explode(',', s('amounts'))), fn($a) => $a >= $min);
    $gw = gateways();
    ?>
<div class="card donate" id="donate">
  <h2><?= e($item ? 'Sponsor: ' . $item['title'] : s('donate_title')) ?></h2>
  <p class="muted"><?= e($item ? $item['body'] : s('donate_text')) ?></p>
  <?php if ($gw): ?>
  <form class="donate-form" novalidate>
    <?php if ($item): ?>
      <input type="hidden" name="item_id" value="<?= (int) $item['id'] ?>">
      <label>Quantity <input type="number" name="qty" value="1" min="1" max="100" data-price="<?= (int) $item['amount'] ?>"></label>
      <p class="total">Total: ₹<span data-total><?= number_format((int) $item['amount']) ?></span></p>
    <?php else: ?>
      <div class="amounts">
        <?php foreach ($amounts as $a): ?><button type="button" data-amount="<?= $a ?>">₹<?= number_format($a) ?></button><?php endforeach ?>
      </div>
      <label>Or enter a custom amount (₹) <input type="number" name="amount" min="<?= $min ?>" inputmode="numeric"></label>
    <?php endif ?>
    <div class="grid2">
      <label>Full name <input name="name" required maxlength="80" autocomplete="name"></label>
      <label>Mobile number <input name="phone" type="tel" required maxlength="15" autocomplete="tel"></label>
    </div>
    <label>Email (optional) <input name="email" type="email" maxlength="120" autocomplete="email"></label>
    <?php if (count($gw) > 1): ?>
      <div class="gateways">
        <?php $first = true; foreach ($gw as $k => $label): ?>
          <label><input type="radio" name="gateway" value="<?= $k ?>"<?= $first ? ' checked' : '' ?>> Pay with <?= $label ?></label>
        <?php $first = false; endforeach ?>
      </div>
    <?php else: ?>
      <input type="hidden" name="gateway" value="<?= array_key_first($gw) ?>">
    <?php endif ?>
    <p class="form-msg" role="alert"></p>
    <button class="btn block" type="submit">Donate Now ❤️</button>
    <p class="muted small">🔒 Secure checkout • UPI, Card, NetBanking, Wallet</p>
  </form>
  <?php endif ?>

  <?php if (s('upi_id') !== ''):
      $upi = 'upi://pay?pa=' . rawurlencode(s('upi_id')) . '&pn=' . rawurlencode(s('upi_name')) . '&cu=INR'
          . ($item ? '&am=' . (int) $item['amount'] : ''); ?>
    <div class="upi">
      <h3>Donate by UPI</h3>
      <?php if (s('upi_qr') !== ''): ?><img src="<?= e(img(s('upi_qr'))) ?>" alt="UPI QR code"><?php endif ?>
      <p><b><?= e(s('upi_id')) ?></b></p>
      <a class="btn alt" href="<?= e($upi) ?>">Open UPI App</a>
    </div>
  <?php endif ?>

  <?php if (!$gw && s('upi_id') === ''): ?>
    <p>Online donation will open soon. To donate now, please contact us.</p>
    <a class="btn" href="tel:<?= e(preg_replace('/[^\d+]/', '', s('phone'))) ?>" data-track="Contact">📞 Call <?= e(s('phone')) ?></a>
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

function sponsor_cards(array $list): void
{
    echo '<div class="cards">';
    $st = db()->prepare('SELECT COALESCE(SUM(qty), 0) FROM donations WHERE item_id = ? AND status = "paid"');
    foreach ($list as $p) {
        $st->execute([$p['id']]);
        $done = (int) $st->fetchColumn();
        $goal = (int) $p['extra'];
        echo '<article class="card tile">';
        if ($p['image'] !== '') {
            echo '<img loading="lazy" src="' . e(img($p['image'], 600)) . '" alt="' . e($p['title']) . '">';
        }
        echo '<div><h3>' . e($p['title']) . '</h3><p>' . e($p['body']) . '</p>';
        if ($goal > 0) {
            echo '<progress max="' . $goal . '" value="' . min($done, $goal) . '"></progress><p class="small muted">' . $done . ' of ' . $goal . ' sponsored</p>';
        }
        echo '<p class="price">₹' . number_format((int) $p['amount']) . '</p>'
            . '<a class="btn block" href="' . e(url('donate.php?item=' . (int) $p['id'])) . '">Sponsor Now</a></div></article>';
    }
    echo '</div>';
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
