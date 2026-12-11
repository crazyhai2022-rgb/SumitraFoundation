<?php
// Sends an e-book file, only for a paid order that contains it.
require __DIR__ . '/lib/app.php';

$order = donation_by('token', clean($_GET['t'] ?? '', 64));
$id = (int) ($_GET['b'] ?? 0);
if (!$order || $order['status'] !== 'paid' || !in_array((string) $id, explode(',', $order['books']), true)) {
    http_response_code(403);
    exit('This download link is not valid.');
}
$st = db()->prepare('SELECT title, file FROM items WHERE id = ? AND type = "book"');
$st->execute([$id]);
$book = $st->fetch();
if (!$book || $book['file'] === '' || !is_file(ebook_path($book['file']))) {
    http_response_code(404);
    exit('The file is not available right now. Please contact us.');
}
$name = trim(preg_replace('/[^A-Za-z0-9]+/', '-', $book['title']), '-') ?: 'ebook';
session_write_close();
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $name . '.pdf"');
header('Content-Length: ' . filesize(ebook_path($book['file'])));
header('Cache-Control: private, no-store');
readfile(ebook_path($book['file']));
