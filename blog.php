<?php
declare(strict_types=1);
require __DIR__ . '/admin/bootstrap.php';

$post = null;
$loadError = '';
try {
    $content = read_site_content();
    foreach ($content['posts'] as $candidate) {
        if (($candidate['id'] ?? '') === (string)($_GET['id'] ?? '') && !empty($candidate['published'])) {
            $post = $candidate;
            break;
        }
    }
} catch (Throwable $error) {
    error_log($error->getMessage());
    $loadError = 'Blog content is temporarily unavailable.';
}
if ($post === null && $loadError === '') {
    http_response_code(404);
}
$escape = static function ($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $post ? $escape($post['title']) . ' | JARAA Blog' : 'JARAA Blog' ?></title>
<meta name="description" content="<?= $post ? $escape($post['excerpt'] ?? '') : 'JARAA manufacturing insights' ?>">
<style>
*{box-sizing:border-box}body{margin:0;background:#eef5f9;color:#132536;font:16px/1.7 "Segoe UI",Arial,sans-serif}.wrap{width:min(900px,92%);margin:38px auto}.brand{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px}.brand img{width:75px;height:auto}.brand a{color:#1981c3;font-weight:800;text-decoration:none}.article{overflow:hidden;border:1px solid #dce6ed;border-radius:16px;background:#fff;box-shadow:0 20px 55px #10283c12}.article>img{display:block;width:100%;max-height:430px;object-fit:cover}.body{padding:32px clamp(22px,6vw,60px) 48px}.tag{color:#1981c3;font-weight:800;text-transform:uppercase;letter-spacing:.15em;font-size:12px}.date{color:#617181;font-size:13px;font-weight:700}h1{font-size:clamp(30px,5vw,48px);line-height:1.12;letter-spacing:-.03em}.copy{white-space:pre-wrap;color:#405466}.error{padding:20px;border-radius:8px;background:#fff0ee;color:#a93226}
</style>
</head>
<body><main class="wrap"><div class="brand"><a href="index.html#blog">← Back to JARAA</a><a href="careers.php">Careers</a></div>
<?php if ($loadError !== ''): ?><p class="error"><?= $escape($loadError) ?></p>
<?php elseif (!$post): ?><p class="error">This blog article could not be found.</p>
<?php else: ?>
<article class="article">
<?php if (!empty($post['image'])): ?><img src="<?= $escape($post['image']) ?>" alt="<?= $escape($post['title']) ?>"><?php endif; ?>
<div class="body"><div class="tag">JARAA Blog</div><p class="date"><time datetime="<?= $escape($post['date']) ?>"><?= $escape(date('j M Y', strtotime($post['date']))) ?></time></p>
<h1><?= $escape($post['title']) ?></h1><p class="copy"><?= $escape($post['body']) ?></p></div>
</article>
<?php endif; ?>
</main></body></html>
