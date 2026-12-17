<?php
declare(strict_types=1);
require __DIR__ . '/partials/site.php';

$post = null;
foreach (site_content()['posts'] ?? [] as $candidate) {
    if (($candidate['id'] ?? '') === (string)($_GET['id'] ?? '') && !empty($candidate['published'])) {
        $post = $candidate;
        break;
    }
}
if ($post === null) {
    http_response_code(404);
}

// Each block of the body is separated by a blank line. A block whose first line is
// short and has more lines after it is a section heading followed by its text.
function article_blocks(string $body): array
{
    $blocks = [];
    foreach (preg_split('/\n\s*\n/', trim(str_replace("\r", '', $body))) as $chunk) {
        $lines = array_values(array_filter(array_map('trim', explode("\n", $chunk)), 'strlen'));
        if (!$lines) {
            continue;
        }
        if (count($lines) > 1 && strlen($lines[0]) <= 110 && !preg_match('/[.!?]$/', $lines[0])) {
            $blocks[] = ['h', preg_replace('/^\d+\.\s*/', '', array_shift($lines))];
        }
        foreach ($lines as $line) {
            $blocks[] = ['p', $line];
        }
    }
    return $blocks;
}

page_head([
    'title' => $post ? $post['title'] . ' | JARAA Blog' : 'Article not found | JARAA Blog',
    'description' => $post['excerpt'] ?? 'Manufacturing insights from JARAA Global Engineering.',
    'path' => '/blog.php?id=' . rawurlencode((string)($post['id'] ?? '')),
    'image' => (!empty($post['image']) && !preg_match('~^https?://~', $post['image'])) ? $post['image'] : 'assets/img/og-image.jpg',
]);
site_header('Resources');
?>
<div class="wrap">
 <article class="article">
  <p class="breadcrumb" style="color:var(--muted)"><a href="./">Home</a> / <a href="./#blog">Blog</a></p>
  <?php if (!$post): ?>
   <h1>We couldn’t find that article</h1>
   <p>It may have been moved or unpublished. <a href="./#blog">See all articles</a>.</p>
  <?php else: ?>
   <h1><?= e($post['title']) ?></h1>
   <p class="article-meta"><time datetime="<?= e($post['date'] ?? '') ?>"><?= e(!empty($post['date']) ? date('j F Y', strtotime((string)$post['date'])) : '') ?></time> · JARAA Global Engineering</p>
   <?php if (!empty($post['image'])): ?><div class="article-cover"><img src="<?= e($post['image']) ?>" alt=""></div><?php endif; ?>
   <?php foreach (article_blocks((string)($post['body'] ?? '')) as [$type, $text]): ?>
    <?php if ($type === 'h'): ?><h2><?= e($text) ?></h2><?php else: ?><p><?= e($text) ?></p><?php endif; ?>
   <?php endforeach; ?>
  <?php endif; ?>
 </article>
</div>
<section class="cta-band">
 <div class="wrap">
  <div><h2>Need castings machined to drawing?</h2><p>Send your drawing and quantities for a quote.</p></div>
  <a class="btn btn-primary" href="./#contact">Request a quote</a>
 </div>
</section>
<?php site_footer(); ?>
