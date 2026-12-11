<?php
require __DIR__ . '/lib/app.php';
require __DIR__ . '/lib/layout.php';
$d = donation_by('token', clean($_GET['t'] ?? '', 64));
if ($d && $d['status'] !== 'paid') {
    $d = refresh_donation($d);
}
header('Cache-Control: no-store');
page_head('Thank You');
?>
<section class="section"><div class="wrap narrow"><div class="card pad center">
<?php if ($d && $d['status'] === 'paid'): ?>
  <h1>🙏 Thank you, <?= e($d['name']) ?>!</h1>
  <p>We have received your donation of <b>₹<?= number_format((int) $d['amount']) ?></b><?= $d['purpose'] ? ' for ' . e($d['purpose']) : '' ?>.</p>
  <p class="muted small">Reference: <?= e($d['order_id']) ?> • <?= e($d['paid_at']) ?></p>
  <p class="no-print"><button class="btn alt" onclick="window.print()">Print</button> <a class="btn" href="<?= e(url('index.php')) ?>">Back to Home</a></p>
  <script>window.SF_PURCHASE = <?= json_encode(['id' => 'don_' . $d['token'], 'value' => (int) $d['amount'], 'name' => $d['purpose'] ?: 'Donation'], JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<?php elseif ($d): ?>
  <h1>Donation not confirmed yet</h1>
  <p>If money was deducted, it can take a few minutes to confirm. Please refresh this page, or contact us on <?= e(s('phone')) ?>.</p>
  <p><a class="btn" href="">Refresh</a> <a class="btn alt" href="<?= e(url('donate.php')) ?>">Try Again</a></p>
<?php else: ?>
  <h1>Donation not found</h1>
  <p><a class="btn" href="<?= e(url('donate.php')) ?>">Donate</a></p>
<?php endif ?>
</div></div></section>
<?php page_foot();
