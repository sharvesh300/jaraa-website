<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';

try {
    $content = read_site_content();
    $posts = array_values(array_filter($content['posts'], static function ($post): bool {
        return !empty($post['published']);
    }));
    admin_json_response([
        'settings' => $content['settings'],
        'gallery' => $content['gallery'],
        'posts' => $posts,
    ]);
} catch (Throwable $error) {
    error_log($error->getMessage());
    admin_json_response(['error' => 'Website content is temporarily unavailable.'], 500);
}
