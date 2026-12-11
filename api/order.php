<?php
require __DIR__ . '/../lib/app.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['error' => 'Method not allowed'], 405);
}
$in = json_in();
if (!csrf_ok($in['csrf'] ?? null)) {
    json_out(['error' => 'Page expired. Please refresh and try again.'], 403);
}
if (!rate_ok('order', 15, 600)) {
    json_out(['error' => 'Too many attempts. Please wait a few minutes.'], 429);
}

$name = clean($in['name'] ?? '', 80);
$phone = phone10(clean($in['phone'] ?? '', 20));
$email = clean($in['email'] ?? '', 120);
$gateway = clean($in['gateway'] ?? '', 20);
if ($name === '' || $phone === '') {
    json_out(['error' => 'Please enter your name and a valid 10 digit mobile number.'], 422);
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_out(['error' => 'Please enter a valid email or leave it empty.'], 422);
}
if (!isset(gateways()[$gateway])) {
    json_out(['error' => 'This donation option is not available.'], 422);
}

// For sponsored items the price always comes from the server, never from the browser.
$itemId = (int) ($in['item_id'] ?? 0);
$qty = 1;
$purpose = '';
if ($itemId) {
    $item = null;
    foreach (items('sponsor') as $i) {
        if ((int) $i['id'] === $itemId) {
            $item = $i;
        }
    }
    if (!$item) {
        json_out(['error' => 'This item is no longer available.'], 422);
    }
    $qty = max(1, min(100, (int) ($in['qty'] ?? 1)));
    $amount = (int) $item['amount'] * $qty;
    $purpose = $item['title'] . ' × ' . $qty;
} else {
    $amount = (int) ($in['amount'] ?? 0);
}
$min = max(1, (int) s('min_amount'));
if ($amount < $min || $amount > 500000) {
    json_out(['error' => "Amount must be between ₹{$min} and ₹5,00,000."], 422);
}

$token = bin2hex(random_bytes(16));
$pageUrl = clean($in['url'] ?? '', 600);
db()->prepare('INSERT INTO donations (token, gateway, amount, item_id, qty, purpose, name, phone, email, tracking, created_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')->execute([
    $token, $gateway, $amount, $itemId, $qty, $purpose, $name, $phone, $email,
    json_encode(meta_context($pageUrl)), date('Y-m-d H:i:s'),
]);
$id = (int) db()->lastInsertId();
$setOrder = db()->prepare('UPDATE donations SET order_id = ? WHERE id = ?');
$thankYou = site_url('thank-you.php?t=' . $token);

if ($gateway === 'razorpay') {
    [$code, $res, $raw] = razorpay_api('POST', '/orders', [
        'amount' => $amount * 100,
        'currency' => 'INR',
        'receipt' => 'SF' . $id,
        'payment_capture' => 1,
    ]);
    if ($code !== 200 || empty($res['id'])) {
        error_log("Razorpay order failed ({$code}): " . substr($raw, 0, 300));
        json_out(['error' => 'Could not start the donation. Please try again later.'], 502);
    }
    $setOrder->execute([$res['id'], $id]);
    json_out([
        'gateway' => 'razorpay', 'key' => s('razorpay_key'), 'order_id' => $res['id'], 'amount' => $amount,
        'token' => $token, 'thank_you' => $thankYou, 'prefill' => ['name' => $name, 'contact' => '+91' . $phone, 'email' => $email],
    ]);
}

$orderId = 'SF' . $id . '_' . substr($token, 0, 8);
$customer = ['customer_id' => 'C' . $phone, 'customer_phone' => $phone, 'customer_name' => $name];
if ($email !== '') {
    $customer['customer_email'] = $email;
}
$meta = ['return_url' => $thankYou];
if (str_starts_with(site_url(), 'https://')) {
    $meta['notify_url'] = site_url('api/webhook.php?g=cashfree');
}
[$code, $res, $raw] = cashfree_api('POST', '/orders', [
    'order_id' => $orderId,
    'order_amount' => $amount,
    'order_currency' => 'INR',
    'customer_details' => $customer,
    'order_meta' => $meta,
]);
if ($code !== 200 || empty($res['payment_session_id'])) {
    error_log("Cashfree order failed ({$code}): " . substr($raw, 0, 300));
    json_out(['error' => 'Could not start the donation. Please try again later.'], 502);
}
$setOrder->execute([$orderId, $id]);
json_out(['gateway' => 'cashfree', 'session' => $res['payment_session_id'], 'amount' => $amount, 'token' => $token]);
