<?php
declare(strict_types=1);
require __DIR__ . '/partials/site.php';

$content = site_content();
$contactEmail = site_settings()['email'];
$jobs = array_values(array_filter($content['jobs'] ?? [], static fn($job): bool => !empty($job['active'])));
$lower = static fn(string $value): string => function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value);
$types = array_values(array_unique(array_filter(array_map(static fn($job): string => trim((string)($job['employmentType'] ?? '')), $jobs))));
sort($types, SORT_NATURAL | SORT_FLAG_CASE);
$jobCount = count($jobs);

page_head([
    'title' => 'Careers | JARAA Global Engineering',
    'description' => 'Current job vacancies at JARAA Global Engineering, a precision machining and sheet metal fabrication company in Hosur, Tamil Nadu.',
    'path' => '/careers.php',
]);
site_header('Careers');
?>
<section class="page-hero">
 <div class="wrap">
  <p class="breadcrumb"><a href="./">Home</a> / Careers</p>
  <h1>Build precision parts with a team that cares about quality</h1>
  <p>Join our machining, fabrication and quality teams in Hosur. <?= $jobCount === 1 ? '1 role is' : $jobCount . ' roles are' ?> open right now.</p>
 </div>
</section>

<section class="section" id="open-roles">
 <div class="wrap">
  <div class="section-head">
   <div><span class="tag">Open roles</span><h2>Find your next role</h2></div>
   <p>Search by role, location or employment type, then apply by email.</p>
  </div>
  <?php if ($jobs): ?>
   <div class="job-filters" role="search">
    <div class="field"><label for="jobSearch">Search roles</label><input id="jobSearch" type="search" placeholder="CNC operator, Hosur"></div>
    <div class="field"><label for="typeFilter">Employment type</label><select id="typeFilter"><option value="">All types</option><?php foreach ($types as $type): ?><option value="<?= e($lower($type)) ?>"><?= e($type) ?></option><?php endforeach; ?></select></div>
    <button class="btn btn-outline" id="clearFilters" type="button">Clear filters</button>
   </div>
   <p class="job-count" role="status"><strong id="visibleCount"><?= $jobCount ?></strong> open role<?= $jobCount === 1 ? '' : 's' ?></p>
  <?php endif; ?>
  <div class="jobs-grid" id="jobsGrid">
   <?php if (!$jobs): ?>
    <div class="empty-note">There are no open roles right now. Send your CV to <a href="mailto:<?= e($contactEmail) ?>?subject=Career%20enquiry"><?= e($contactEmail) ?></a> and we’ll keep it on file.</div>
   <?php else: foreach ($jobs as $job):
       $title = (string)($job['title'] ?? '');
       $location = (string)($job['location'] ?? '');
       $type = (string)($job['employmentType'] ?? '');
   ?>
    <article class="job-card" data-search="<?= e($lower($title . ' ' . $location . ' ' . $type)) ?>" data-type="<?= e($lower($type)) ?>">
     <h3><?= e($title) ?></h3>
     <ul class="chips"><?php if ($location): ?><li><?= e($location) ?></li><?php endif; ?><?php if ($type): ?><li><?= e($type) ?></li><?php endif; ?></ul>
     <p class="job-description"><?= e($job['description'] ?? '') ?></p>
     <a class="btn btn-primary btn-sm" href="mailto:<?= e($job['email'] ?? $contactEmail) ?>?subject=<?= rawurlencode('Job application: ' . $title) ?>">Apply by email</a>
    </article>
   <?php endforeach; ?>
    <div class="empty-note" id="noResults" hidden>No roles match those filters. Try another keyword or clear the filters.</div>
   <?php endif; ?>
  </div>
 </div>
</section>

<section class="section section-tint">
 <div class="wrap">
  <div class="section-head"><div><span class="tag">Why JARAA</span><h2>Good work starts with good people</h2></div><p>We value practical thinking, careful craftsmanship and a shared commitment to quality.</p></div>
  <div class="grid-3">
   <div class="volume-card"><h3>Real engineering</h3><p>Work on precision components for automotive, aerospace, medical and industrial customers.</p></div>
   <div class="volume-card"><h3>Quality mindset</h3><p>Learn APQP, SPC, 5S and Kaizen practices on certified production lines.</p></div>
   <div class="volume-card"><h3>Room to grow</h3><p>Bring ideas, take ownership and build your skills with an experienced team.</p></div>
  </div>
 </div>
</section>

<section class="cta-band">
 <div class="wrap">
  <div><h2>Don’t see the right role?</h2><p>Tell us what you do and the kind of work you’re looking for.</p></div>
  <a class="btn btn-primary" href="mailto:<?= e($contactEmail) ?>?subject=Career%20enquiry">Send a career enquiry</a>
 </div>
</section>
<script>
(() => {
 const search = document.getElementById('jobSearch'), type = document.getElementById('typeFilter');
 if (!search || !type) return;
 const cards = [...document.querySelectorAll('.job-card')], count = document.getElementById('visibleCount'), none = document.getElementById('noResults');
 const filter = () => {
  const q = search.value.trim().toLocaleLowerCase(); let visible = 0;
  cards.forEach(card => { const show = card.dataset.search.includes(q) && (!type.value || card.dataset.type === type.value); card.hidden = !show; if (show) visible++; });
  count.textContent = visible; none.hidden = visible !== 0;
 };
 search.addEventListener('input', filter); type.addEventListener('change', filter);
 document.getElementById('clearFilters').addEventListener('click', () => { search.value = ''; type.value = ''; filter(); search.focus(); });
})();
</script>
<?php site_footer(); ?>
