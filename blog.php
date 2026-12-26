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
*{box-sizing:border-box}body{margin:0;background:#eef5f9;color:#132536;font:16px/1.7 "Segoe UI",Arial,sans-serif}a{color:inherit;text-decoration:none}.wrap{width:min(1180px,92%);margin:auto}.article-wrap{width:min(900px,92%);margin:38px auto}.page-header{background:#07131f;color:#fff}.topbar{height:86px;display:flex;align-items:center;justify-content:space-between;gap:20px}.brand-logo{display:flex;align-items:center}.brand-logo img{width:68px;height:68px;object-fit:contain}.top-links{display:flex;align-items:center;gap:12px;white-space:nowrap;font-size:11px;font-weight:800}.top-links a{position:relative;padding:6px 0;color:#d4e2eb}.top-links a:hover{color:#fff}.top-links a:after{content:"";position:absolute;left:0;bottom:0;height:2px;width:0;background:#ea7926;transition:.3s}.top-links a:hover:after{width:100%}.top-links .nav-cta{margin-left:4px;padding:11px 14px!important;border-radius:6px;background:linear-gradient(135deg,#ea7926,#f58d3f)!important;color:#fff!important}.top-links .nav-cta:after{display:none}.back-link{display:inline-flex;margin:0 0 20px;color:#1981c3;font-weight:800;text-decoration:none}.article{overflow:hidden;border:1px solid #dce6ed;border-radius:16px;background:#fff;box-shadow:0 20px 55px #10283c12}.article>img{display:block;width:100%;max-height:430px;object-fit:cover}.body{padding:32px clamp(22px,6vw,60px) 48px}.tag{color:#1981c3;font-weight:800;text-transform:uppercase;letter-spacing:.15em;font-size:12px}.date{color:#617181;font-size:13px;font-weight:700}h1{font-size:clamp(30px,5vw,48px);line-height:1.12;letter-spacing:-.03em}.copy{white-space:pre-wrap;color:#405466}.error{padding:20px;border-radius:8px;background:#fff0ee;color:#a93226}
@media(min-width:981px) and (max-width:1200px){.top-links{gap:10px}}
@media(max-width:980px){.top-links{display:none}}
@media(max-width:600px){.topbar{height:72px}.brand-logo img{width:54px;height:54px}.article-wrap{margin-top:24px}}
</style>
</head>
<body>
<header class="page-header"><nav class="wrap topbar" aria-label="Blog navigation">
 <a class="brand-logo" href="index.html" aria-label="JARAA Global Engineering"><img src="jaraa-global.png" alt="JARAA Global Engineering"></a>
 <div class="top-links"><a href="index.html">HOME</a><a href="index.html#services">OUR SERVICES</a><a href="index.html#about">ABOUT US</a><a href="industries.html">INDUSTRIES</a><a href="index.html#gallery">GALLERY</a><a href="index.html#certificates">CERTIFICATES</a><a href="index.html#blog">BLOG</a><a href="profiles.php">PROFILES</a><a href="careers.php">CAREERS</a><a href="index.html#contact">CONTACT</a><a class="nav-cta" href="index.html#contact">GET A QUOTE →</a></div>
</nav></header>
<main class="article-wrap"><a class="back-link" href="index.html#blog">← Back to JARAA</a>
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
