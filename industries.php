<?php
declare(strict_types=1);
require __DIR__ . '/partials/site.php';

$industries = industries();
page_head([
    'title' => 'Industries we serve | JARAA Global Engineering',
    'description' => 'Precision machined and fabricated parts for aerospace, automobile and EV, general engineering, medical, railways and oil and gas, from Hosur, Tamil Nadu.',
    'path' => '/industries.php',
]);
site_header('Industries');
?>
<section class="page-hero">
 <div class="wrap">
  <p class="breadcrumb"><a href="./">Home</a> / Industries</p>
  <h1>Industries we serve</h1>
  <p>Six industries, one certified facility. Each section below explains what we make for that industry and how we control quality.</p>
 </div>
</section>
<nav class="anchor-nav" aria-label="Industries on this page">
 <div class="wrap"><ul>
  <?php foreach ($industries as $slug => $industry): ?><li><a href="#<?= e($slug) ?>"><?= e($industry['name']) ?></a></li><?php endforeach; ?>
 </ul></div>
</nav>
<div class="wrap">
 <?php foreach ($industries as $slug => $industry): ?>
  <section class="detail" id="<?= e($slug) ?>" aria-labelledby="<?= e($slug) ?>-title">
   <div>
    <span class="tag">Industry</span>
    <h2 id="<?= e($slug) ?>-title"><?= e($industry['name']) ?></h2>
    <?php foreach ($industry['body'] as $paragraph): ?><p><?= e($paragraph) ?></p><?php endforeach; ?>
    <ul class="spec-list"><?php foreach ($industry['points'] as $point): ?><li><?= e($point) ?></li><?php endforeach; ?></ul>
    <a class="btn btn-primary" href="./#contact">Request a quote</a>
   </div>
   <figure><img src="<?= e($industry['image']) ?>" alt="" loading="lazy"></figure>
  </section>
 <?php endforeach; ?>
</div>
<section class="cta-band">
 <div class="wrap">
  <div><h2>Not sure we make your part?</h2><p>Send the drawing. We’ll tell you quickly whether it fits our capability.</p></div>
  <a class="btn btn-primary" href="./#contact">Send a drawing</a>
 </div>
</section>
<?php site_footer(); ?>
