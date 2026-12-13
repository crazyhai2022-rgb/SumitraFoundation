<?php
// Sends an e-book file, only for a paid order that contains it.
require __DIR__ . '/lib/app.php';

$order = donation_by('token', clean($_GET['t'] ?? '', 64));
$id = (int) ($_GET['b'] ?? 0);
if (!$order || $order['status'] !== 'paid' || !in_array((string) $id, explode(',', $order['books']), true)) {
    http_response_code(403);
    exit('This download link is not valid.');
}
$st = db()->prepare('SELECT title, file, link FROM items WHERE id = ? AND type = "book"');
$st->execute([$id]);
$book = $st->fetch();
if (!$book || !product_ready($book)) {
    http_response_code(404);
    exit('The file is not available right now. Please contact us.');
}
header('Cache-Control: private, no-store');
if ($book['file'] === '' || !is_file(ebook_path($book['file']))) {
    header('Location: ' . $book['link']);
    exit;
}
$name = trim(preg_replace('/[^A-Za-z0-9]+/', '-', $book['title']), '-') ?: 'download';
$ext = strtolower(pathinfo($book['file'], PATHINFO_EXTENSION));
session_write_close();
header('Content-Type: ' . (DIGITAL_TYPES[$ext] ?? 'application/octet-stream'));
header('Content-Disposition: attachment; filename="' . $name . '.' . $ext . '"');
header('Content-Length: ' . filesize(ebook_path($book['file'])));
readfile(ebook_path($book['file']));
