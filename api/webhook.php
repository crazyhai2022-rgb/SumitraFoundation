<?php
// Gateway to server notifications. The signature is checked, then the status is re-read from the gateway.
require __DIR__ . '/../lib/app.php';

$raw = file_get_contents('php://input') ?: '';
$body = json_decode($raw, true) ?: [];
$gateway = $_GET['g'] ?? '';
$orderId = '';

if ($gateway === 'razorpay') {
    $secret = s('razorpay_webhook_secret');
    if ($secret === '' || !hash_equals(hash_hmac('sha256', $raw, $secret), $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '')) {
        json_out(['error' => 'Bad signature'], 401);
    }
    $orderId = (string) ($body['payload']['payment']['entity']['order_id'] ?? $body['payload']['order']['entity']['id'] ?? '');
} elseif ($gateway === 'cashfree') {
    $secret = s('cashfree_secret');
    $expected = base64_encode(hash_hmac('sha256', ($_SERVER['HTTP_X_WEBHOOK_TIMESTAMP'] ?? '') . $raw, $secret, true));
    if ($secret === '' || !hash_equals($expected, $_SERVER['HTTP_X_WEBHOOK_SIGNATURE'] ?? '')) {
        json_out(['error' => 'Bad signature'], 401);
    }
    $orderId = (string) ($body['data']['order']['order_id'] ?? '');
} else {
    json_out(['error' => 'Unknown gateway'], 404);
}

$d = donation_by('order_id', $orderId);
if ($d && $d['gateway'] === $gateway) {
    refresh_donation($d);
}
json_out(['ok' => true]);
