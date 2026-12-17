<?php
declare(strict_types=1);
require __DIR__ . '/partials/site.php';

$pages = ['/', '/industries.php', '/products.php', '/profiles.php', '/careers.php'];
foreach (site_content()['posts'] ?? [] as $post) {
    if (!empty($post['published'])) {
        $pages[] = '/blog.php?id=' . rawurlencode((string)$post['id']);
    }
}
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n", '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach ($pages as $page) {
    echo ' <url><loc>', e(SITE_URL . $page), '</loc></url>', "\n";
}
echo '</urlset>', "\n";
