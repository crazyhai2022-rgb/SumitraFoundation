<?php
// Gita e-book store: catalogue, covers and the one-time setup of an existing site.

function books(bool $activeOnly = true): array
{
    return items('book', $activeOnly);
}

/** Books for a list of ids, in shop order. Unknown or hidden ids are dropped. */
function books_by_ids(array $ids): array
{
    $ids = array_map('intval', $ids);
    return array_values(array_filter(books(), fn($b) => in_array((int) $b['id'], $ids, true)));
}

function ebook_path(string $file): string
{
    return DATA_DIR . '/ebooks/' . basename($file);
}

/** A stock photo gets the title printed on it; an uploaded cover is shown as it is. */
function book_cover(array $b, int $width = 500): string
{
    if (str_starts_with($b['image'], 'uploads/')) {
        return '<div class="cover own"><img loading="lazy" src="' . e(img($b['image'])) . '" alt="' . e($b['title']) . '"></div>';
    }
    return '<div class="cover" style="background-image:url(\'' . e(img($b['image'], $width)) . '\')" role="img" aria-label="' . e($b['title']) . '">'
        . '<span class="cover-top">श्रीमद्भगवद्गीता</span><span class="cover-title">' . e($b['title']) . '</span>'
        . '<span class="cover-sub">' . e($b['extra']) . '</span><span class="cover-pub">' . e(s('site_name')) . '</span></div>';
}

/** title, description, cover photo, price, language / edition */
function book_seed(): array
{
    return [
        ['Gita Saral Hindi Mein', 'Shri Krishna ke updesh aasaan Hindi mein. Har adhyay ka saar simple shabdon mein, pehli baar padhne walon ke liye.', '1667162862361-e2dbce58db05', 199, 'Hindi Edition'],
        ['Bhagavad Gita For Beginners', 'A gentle first step into the Gita: who is speaking, why it was spoken and what each of the 18 chapters is about.', '1795836077992-48266caab5c8', 249, 'English Edition'],
        ['Karma Yoga', 'The art of doing your duty without anxiety about the result, explained with everyday examples from work and family life.', '1784893534788-2312a9d2a996', 149, 'The Path of Action'],
        ['Bhakti Yoga', 'Devotion as taught in the Gita: faith, surrender and the qualities of a devotee who is dear to Shri Krishna.', '1655577480801-2781cb89d628', 149, 'The Path of Devotion'],
        ['Gita For Students', 'Short lessons on focus, discipline, courage and handling exam stress, drawn from the teachings of the Gita.', '1625580916836-1badf2c15b32', 99, 'Focus and Courage'],
        ['Peace Of Mind', 'Practical reflections on anger, worry and attachment, with a small daily practice at the end of every lesson.', '1641730259879-ad98e7db7bcb', 299, 'Gita For Daily Life'],
        ['18 Adhyay Study Guide', 'A chapter by chapter study companion with summaries, key ideas and questions for reflection or group study.', '1702699782364-5c446371c4c3', 449, 'Complete Study Companion'],
    ];
}

function upgrade_v5(PDO $pdo): void
{
    $pdo->beginTransaction();
    if ($pdo->exec('INSERT OR IGNORE INTO settings (k, v) VALUES ("_v5", "1")')) {
        $pdo->exec('ALTER TABLE items ADD COLUMN file TEXT NOT NULL DEFAULT ""');
        $pdo->exec('ALTER TABLE donations ADD COLUMN books TEXT NOT NULL DEFAULT ""');
        $st = $pdo->prepare('INSERT INTO items (type, title, body, image, amount, extra, sort) VALUES ("book", ?, ?, ?, ?, ?, ?)');
        foreach (book_seed() as $i => [$title, $body, $photo, $price, $extra]) {
            $st->execute([$title, $body, UNSPLASH . $photo, $price, $extra, $i]);
        }
        // Texts that were saved without being changed move to the new store wording.
        $old = [
            'topbar' => 'f707dc903c4943fe991e9b8c69362c76',
            'seo_title' => 'f55426d4600a01ab941c44070eceeec9',
            'seo_description' => 'f4aae0c1db47fec949b6f011bd9c8fbd',
            'privacy_policy' => '78044fd46de5d71e49d745309c19d9ea',
            'terms_policy' => '883ed5b51efa24ec2f3767f718001578',
            'refund_policy' => '8c8aa37647b05f9ad78e5f7f34452679',
        ];
        $get = $pdo->prepare('SELECT v FROM settings WHERE k = ?');
        foreach ($old as $key => $hash) {
            $get->execute([$key]);
            $value = $get->fetchColumn();
            $get->closeCursor();
            if ($value !== false && md5(trim(str_replace("\r", '', $value))) === $hash) {
                $pdo->prepare('DELETE FROM settings WHERE k = ?')->execute([$key]);
            }
        }
    }
    $pdo->commit();
}

/** Books whose PDF was placed in data/ebooks/<title-slug>.pdf by hand get linked automatically, once. */
function upgrade_v6(PDO $pdo): void
{
    $pdo->beginTransaction();
    if ($pdo->exec('INSERT OR IGNORE INTO settings (k, v) VALUES ("_v6", "1")')) {
        foreach ($pdo->query('SELECT id, title FROM items WHERE type = "book" AND file = ""')->fetchAll() as $b) {
            $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($b['title'])), '-');
            if ($slug !== '' && is_file(ebook_path($slug . '.pdf'))) {
                $pdo->prepare('UPDATE items SET file = ? WHERE id = ?')->execute([$slug . '.pdf', $b['id']]);
            }
        }
    }
    $pdo->commit();
}
