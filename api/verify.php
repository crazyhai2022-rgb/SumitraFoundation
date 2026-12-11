<?php
// Called by the browser after Razorpay Checkout succeeds.
require __DIR__ . '/../lib/app.php';

$in = json_in();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok($in['csrf'] ?? null)) {
    json_out(['error' => 'Not allowed'], 403);
}
$d = donation_by('order_id', clean($in['razorpay_order_id'] ?? '', 60));
$paymentId = clean($in['razorpay_payment_id'] ?? '', 60);
if (!$d || $d['gateway'] !== 'razorpay') {
    json_out(['error' => 'Order not found'], 404);
}
$expected = hash_hmac('sha256', $d['order_id'] . '|' . $paymentId, s('razorpay_secret'));
if (!hash_equals($expected, clean($in['razorpay_signature'] ?? '', 200))) {
    json_out(['error' => 'Donation could not be verified'], 400);
}
refresh_donation($d);
json_out(['ok' => true, 'thank_you' => site_url('thank-you.php?t=' . $d['token'])]);
