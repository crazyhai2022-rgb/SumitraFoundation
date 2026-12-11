<?php
require __DIR__ . '/../lib/app.php';

$in = json_in();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok($in['csrf'] ?? null)) {
    json_out(['error' => 'Page expired. Please refresh and try again.'], 403);
}
if (s('contact_on') !== '1') {
    json_out(['error' => 'The contact form is switched off.'], 404);
}
if (clean($in['website'] ?? '') !== '') {
    json_out(['ok' => true]); // hidden field filled in: a bot
}
if (!rate_ok('contact', 5, 600)) {
    json_out(['error' => 'Too many messages. Please wait a few minutes.'], 429);
}
$person = [
    'name' => clean($in['name'] ?? '', 80),
    'phone' => phone10(clean($in['phone'] ?? '', 20)),
    'email' => clean($in['email'] ?? '', 120),
];
$kind = in_array($in['kind'] ?? '', ['contact', 'volunteer', 'csr'], true) ? $in['kind'] : 'contact';
if ($person['name'] === '' || $person['phone'] === '') {
    json_out(['error' => 'Please enter your name and a valid 10 digit mobile number.'], 422);
}
if ($person['email'] !== '' && !filter_var($person['email'], FILTER_VALIDATE_EMAIL)) {
    json_out(['error' => 'Please enter a valid email or leave it empty.'], 422);
}
db()->prepare('INSERT INTO messages (kind, name, phone, email, message, created_at) VALUES (?, ?, ?, ?, ?, ?)')
    ->execute([$kind, $person['name'], $person['phone'], $person['email'], clean($in['message'] ?? '', 2000), date('Y-m-d H:i:s')]);

$eventId = 'lead_' . bin2hex(random_bytes(10));
session_write_close();
meta_send('Lead', $eventId, meta_context(clean($in['url'] ?? '', 600)), $person, ['content_name' => $kind]);
json_out(['ok' => true, 'event_id' => $eventId]);
