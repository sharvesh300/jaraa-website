<?php
declare(strict_types=1);
require __DIR__ . '/partials/site.php';

$profiles = [
    ['company', 'Company profile', 'JARAA Global Engineering', 'Sheet metal fabrication, machining, facility, equipment, certifications and customers.', 'Jaraa_Global_Engineering_Profile_Updated.pdf'],
    ['earth', 'Earthmoving equipment', 'Earthmoving Equipment Components', 'Ground-engaging tools, wear parts, manufacturing route, quality checks and target markets.', 'Jaraa_Global_Engineering_Earthmoving_Equipment_Profile_trimmed (1).pdf'],
    ['precast', 'Concrete pipe and precast', 'Concrete Pipe and Precast Machinery', 'Pipe machines, precast molds, complete plant support and export project services.', 'Jaraa_Global_Engineering_Concrete_Pipe_Precast_Machinery_Profile_v2.pdf'],
];

page_head([
    'title' => 'Company profiles | JARAA Global Engineering',
    'description' => 'Download the JARAA Global Engineering company profile and the earthmoving equipment and precast machinery product profiles.',
    'path' => '/profiles.php',
]);
site_header('Resources');
?>
<section class="page-hero">
 <div class="wrap">
  <p class="breadcrumb"><a href="./">Home</a> / Company profiles</p>
  <h1>Company profiles</h1>
  <p>Open a profile in your browser or download the PDF to share with your team.</p>
 </div>
</section>
<section class="section">
 <div class="wrap profile-list">
  <?php foreach ($profiles as [$key, $kicker, $title, $summary, $file]):
      $href = rawurlencode($file);
      $size = is_file(__DIR__ . '/' . $file) ? round(filesize(__DIR__ . '/' . $file) / 1048576, 1) . ' MB' : '';
  ?>
   <article class="profile-card reveal">
    <a href="<?= e($href) ?>" target="_blank" rel="noopener" aria-label="Open <?= e($title) ?> PDF"><img src="assets/img/profiles/<?= e($key) ?>-cover.webp" alt="" loading="lazy"></a>
    <div>
     <span class="tag"><?= e($kicker) ?></span>
     <h2 style="font-size:26px"><?= e($title) ?></h2>
     <p><?= e($summary) ?></p>
     <div class="actions">
      <a class="btn btn-primary" href="<?= e($href) ?>" target="_blank" rel="noopener">Open PDF</a>
      <a class="btn btn-outline" href="<?= e($href) ?>" download>Download<?= $size ? ' (' . e($size) . ')' : '' ?></a>
     </div>
    </div>
   </article>
  <?php endforeach; ?>
 </div>
</section>
<?php site_footer(); ?>
