<?php
// Server copy of browser Pixel events. Purchase and Lead are not accepted here: the server sends those itself.
require __DIR__ . '/../lib/app.php';

$in = json_in();
$event = clean($in['event'] ?? '', 30);
$eventId = clean($in['event_id'] ?? '', 80);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok($in['csrf'] ?? null)
    || !in_array($event, ['PageView', 'ViewContent', 'AddToCart', 'InitiateCheckout', 'Contact'], true) || $eventId === '') {
    json_out(['ok' => false], 400);
}
if (!rate_ok('track', 60, 600)) {
    json_out(['ok' => false], 429);
}
session_write_close(); // do not hold up the visitor's other requests while calling Meta
$custom = [];
if (in_array($event, ['AddToCart', 'InitiateCheckout', 'ViewContent'], true) && (int) ($in['value'] ?? 0) > 0) {
    $custom = ['currency' => 'INR', 'value' => (int) $in['value']];
}
meta_send($event, $eventId, meta_context(clean($in['url'] ?? '', 600)), [], $custom);
json_out(['ok' => true]);
