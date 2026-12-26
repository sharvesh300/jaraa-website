<?php
declare(strict_types=1);
require __DIR__ . '/admin/bootstrap.php';

$jobs = [];
$loadError = '';
$contactEmail = 'murugesan.p@jaraaglobal.in';
try {
    $content = read_site_content();
    $jobs = array_values(array_filter($content['jobs'], static function ($job): bool {
        return !empty($job['active']);
    }));
    $contactEmail = (string)($content['settings']['email'] ?? $contactEmail);
} catch (Throwable $error) {
    error_log($error->getMessage());
    $loadError = 'Current vacancies are temporarily unavailable. Please try again later.';
}
$escape = static function ($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$normalize = static function (string $value): string {
    return function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value);
};
$types = array_values(array_unique(array_filter(array_map(static function ($job): string {
    return trim((string)($job['employmentType'] ?? ''));
}, $jobs))));
sort($types, SORT_NATURAL | SORT_FLAG_CASE);
$jobCount = count($jobs);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Explore current job vacancies and career opportunities at JARAA Global Engineering.">
<meta name="theme-color" content="#0a1c2a">
<title>Careers | JARAA Global Engineering</title>
<style>
:root{font-family:Inter,"Segoe UI",Arial,sans-serif;color:#142b3c;background:#f4f7fa;font-synthesis:none;--ink:#142b3c;--muted:#6b7e8d;--blue:#1981c3;--orange:#ea7926;--line:#e1e9ef}
*{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;line-height:1.6}a{color:inherit;text-decoration:none}.wrap{width:min(1160px,92%);margin:auto}
.hero{position:relative;overflow:hidden;padding:22px 0 84px;background:radial-gradient(45% 80% at 90% 15%,#147db555,transparent 70%),radial-gradient(42% 70% at 4% 100%,#ea792633,transparent 70%),#0a1c2a;color:#fff}
.hero:after{position:absolute;right:-100px;bottom:-260px;width:580px;height:580px;border:1px solid #ffffff12;border-radius:50%;box-shadow:0 0 0 45px #ffffff08,0 0 0 90px #ffffff05;content:"";pointer-events:none}
.topbar{position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;gap:20px;padding:0 0 32px;border-bottom:1px solid #ffffff20}
.brand{display:flex;align-items:center;gap:12px}.brand img{width:58px;height:58px;object-fit:contain}.brand strong{display:block;font-size:13px;letter-spacing:.13em}.brand small{display:block;margin-top:3px;color:#a8becb;font-size:9px;font-weight:800;letter-spacing:.15em}
.top-links{display:flex;align-items:center;gap:13px;white-space:nowrap;color:#d4e2eb;font-size:11px;font-weight:800}.top-links a{position:relative;padding:6px 0}.top-links a:hover{color:#fff}.top-links a:after{content:"";position:absolute;left:0;bottom:0;height:2px;width:0;background:var(--orange);transition:.3s}.top-links a:hover:after{width:100%}.top-links .contact-link{padding:10px 14px;border:1px solid #ffffff38;border-radius:8px}.top-links .contact-link:after{display:none}.top-links .contact-link:last-child{border:0;background:linear-gradient(135deg,var(--orange),#f58d3f);color:#fff}
.hero-content{position:relative;z-index:1;display:grid;grid-template-columns:1.15fr .85fr;align-items:center;gap:55px;padding:72px 0 20px}
.eyebrow{display:inline-flex;align-items:center;gap:9px;color:#ffb77f;font-size:10px;font-weight:900;letter-spacing:.2em;text-transform:uppercase}.eyebrow:before{width:7px;height:7px;border-radius:50%;background:var(--orange);box-shadow:0 0 13px #ea7926;content:""}
.hero h1{max-width:680px;margin:17px 0 16px;font-size:clamp(42px,6.1vw,76px);line-height:1.02;letter-spacing:-.055em}.hero h1 span{color:#ffb77f}.hero-copy>p{max-width:590px;margin:0;color:#bdcdd8;font-size:16px}
.hero-art{position:relative;min-height:290px;display:grid;place-items:center}.orbit{position:absolute;width:270px;height:270px;border:1px solid #ffffff28;border-radius:50%;box-shadow:0 0 55px #1981c333,inset 0 0 55px #1981c322}.orbit:before,.orbit:after{position:absolute;inset:23px;border:1px dashed #ffffff32;border-radius:50%;content:""}.orbit:after{inset:57px;border-style:solid;border-color:#ea792677}
.art-core{position:relative;display:grid;place-items:center;width:120px;height:120px;border:1px solid #ffffff36;border-radius:30px;background:linear-gradient(145deg,#ffffff1a,#ffffff06);box-shadow:0 24px 70px #0005;font-size:44px;transform:rotate(-8deg)}
.art-label{position:absolute;right:2%;bottom:16px;padding:14px 18px;border:1px solid #ffffff25;border-radius:11px;background:#ffffff0d;backdrop-filter:blur(8px);color:#e5edf2;font-size:10px;font-weight:900;letter-spacing:.11em}
.stats{display:flex;gap:28px;margin-top:30px}.stat{padding-left:14px;border-left:2px solid var(--orange)}.stat strong{display:block;font-size:21px;line-height:1.1}.stat span{color:#aabdc9;font-size:10px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
.section{padding:68px 0}.section-heading{display:flex;justify-content:space-between;align-items:flex-end;gap:20px;margin-bottom:24px}.kicker{color:var(--blue);font-size:10px;font-weight:900;letter-spacing:.18em;text-transform:uppercase}.section-heading h2{margin:6px 0 0;font-size:clamp(27px,4vw,39px);line-height:1.15;letter-spacing:-.04em}.section-heading p{max-width:430px;margin:0;color:var(--muted);font-size:13px}
.filters{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(180px,.7fr) auto;gap:10px;margin-bottom:18px;padding:12px;border:1px solid var(--line);border-radius:13px;background:#fff;box-shadow:0 10px 30px #132f4208}
.searchbox{position:relative}.searchbox span{position:absolute;left:13px;top:10px;color:#7e91a0}.filters input,.filters select{width:100%;height:42px;padding:9px 12px;border:1px solid #dfe7ed;border-radius:8px;background:#fbfcfd;color:var(--ink);font:inherit;font-size:12px;outline:none}.filters input{padding-left:36px}.filters input:focus,.filters select:focus{border-color:#5aa4ca;box-shadow:0 0 0 3px #1981c31a}.clear-button{padding:0 14px;border:0;border-radius:8px;background:#edf4f8;color:#315368;font-size:11px;font-weight:850}
.results-line{display:flex;justify-content:space-between;gap:12px;margin:0 2px 13px;color:var(--muted);font-size:11px}.results-line strong{color:var(--ink)}
.jobs-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.job-card{display:flex;flex-direction:column;min-width:0;padding:23px;border:1px solid var(--line);border-radius:14px;background:#fff;box-shadow:0 12px 35px #132f4209;transition:.25s}.job-card:hover{transform:translateY(-4px);border-color:#bed7e5;box-shadow:0 20px 46px #132f4214}.job-card[hidden]{display:none}
.job-top{display:flex;justify-content:space-between;align-items:flex-start;gap:12px}.job-title{margin:0;font-size:19px;line-height:1.25;letter-spacing:-.02em}.job-mark{display:grid;place-items:center;width:38px;height:38px;flex:0 0 38px;border-radius:10px;background:#edf6fb;color:var(--blue);font-size:18px}
.job-meta{display:flex;gap:8px;flex-wrap:wrap;margin:15px 0}.badge{padding:5px 9px;border-radius:30px;background:#f0f4f7;color:#526b7a;font-size:10px;font-weight:850}.badge.open{background:#e8f8ef;color:#237246}.job-description{margin:0 0 20px;color:#5f7280;font-size:13px;white-space:pre-wrap}.job-footer{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:auto;padding-top:16px;border-top:1px solid #edf1f4}.job-footer small{color:#82919d;font-size:10px}.apply{display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:8px;background:linear-gradient(135deg,var(--orange),#f58d3f);color:#fff;font-size:11px;font-weight:900;box-shadow:0 7px 18px #ea792633;transition:.2s}.apply:hover{transform:translateY(-2px);box-shadow:0 11px 22px #ea792644}
.empty,.error{grid-column:1/-1;padding:32px;border:1px dashed #d1dce4;border-radius:12px;background:#fff;color:var(--muted);text-align:center}.error{border-color:#f1cbc6;background:#fff1ef;color:#a93226}
.why{background:#fff}.value-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-top:24px}.value-card{padding:21px;border:1px solid var(--line);border-radius:12px;background:#fbfcfd}.value-icon{display:grid;place-items:center;width:38px;height:38px;margin-bottom:12px;border-radius:11px;background:#eaf5fa;color:var(--blue);font-size:17px}.value-card h3{margin:0 0 5px;font-size:15px}.value-card p{margin:0;color:var(--muted);font-size:12px}
.bottom-cta{padding:38px 0;background:#0a1c2a;color:#fff}.cta-row{display:flex;align-items:center;justify-content:space-between;gap:24px}.cta-row h2{margin:0;font-size:clamp(23px,3vw,34px);line-height:1.2}.cta-row p{margin:5px 0 0;color:#b9c9d4;font-size:12px}.cta-actions{display:flex;gap:10px;flex-shrink:0}.cta-actions a{padding:11px 15px;border:1px solid #ffffff30;border-radius:8px;color:#fff;font-size:11px;font-weight:850}.cta-actions a.primary{border:0;background:var(--orange)}
.footer{padding:18px 0;background:#07131f;color:#90a5b3;font-size:10px}.footer .wrap{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}
@media(min-width:981px) and (max-width:1200px){.brand>span{display:none}.top-links{gap:10px;font-size:10.5px}.top-links .contact-link{padding:9px 10px}}
@media(max-width:980px){.top-links{display:none}}
@media(max-width:850px){.hero-content{grid-template-columns:1fr .7fr;gap:15px}.hero-art{min-height:230px}.orbit{width:220px;height:220px}.art-core{width:95px;height:95px}.jobs-grid{grid-template-columns:1fr}.section-heading{align-items:flex-start;flex-direction:column}.section-heading p{max-width:600px}}
@media(max-width:600px){.hero{padding-bottom:60px}.topbar{padding-bottom:18px}.brand img{width:46px;height:46px}.top-links{gap:12px;font-size:10px}.top-links .contact-link{padding:8px}.hero-content{grid-template-columns:1fr;padding-top:44px}.hero-art{display:none}.hero h1{font-size:clamp(40px,12vw,58px)}.hero-copy>p{font-size:14px}.stats{gap:17px}.stat strong{font-size:17px}.stat span{font-size:8px}.section{padding:48px 0}.filters{grid-template-columns:1fr}.clear-button{height:40px}.job-card{padding:18px}.value-grid{grid-template-columns:1fr}.cta-row{align-items:flex-start;flex-direction:column}.cta-actions{flex-wrap:wrap}}
@media(prefers-reduced-motion:reduce){*{scroll-behavior:auto!important;transition:none!important}}
</style>
</head>
<body>
<header class="hero">
 <div class="wrap">
  <nav class="topbar" aria-label="Careers navigation">
   <a class="brand" href="index.html"><img src="jaraa-global.png" alt="JARAA Global Engineering"><span><strong>JARAA GLOBAL</strong><small>ENGINEERING · CAREERS</small></span></a>
   <div class="top-links"><a href="index.html">HOME</a><a href="index.html#services">OUR SERVICES</a><a href="index.html#about">ABOUT US</a><a href="industries.html">INDUSTRIES</a><a href="index.html#gallery">GALLERY</a><a href="index.html#certificates">CERTIFICATES</a><a href="index.html#blog">BLOG</a><a href="profiles.php">PROFILES</a><a class="contact-link" href="careers.php">CAREERS</a><a href="index.html#contact">CONTACT</a><a class="contact-link" href="index.html#contact">GET A QUOTE →</a></div>
  </nav>
  <div class="hero-content">
   <div class="hero-copy"><span class="eyebrow">Careers at JARAA</span><h1>Build what<br>moves the <span>world.</span></h1><p>Join a team shaping precision components and dependable engineering solutions. Explore our current opportunities and find where your skills fit.</p>
    <div class="stats"><div class="stat"><strong><?= $jobCount ?></strong><span>Open opportunities</span></div><div class="stat"><strong>Hosur</strong><span>Engineering hub</span></div><div class="stat"><strong>Quality</strong><span>At every step</span></div></div>
   </div>
   <div class="hero-art" aria-hidden="true"><div class="orbit"></div><div class="art-core">⚙</div><div class="art-label">PRECISION · PEOPLE · PROGRESS</div></div>
  </div>
 </div>
</header>

<main>
 <section class="section" id="open-roles"><div class="wrap">
  <div class="section-heading"><div><span class="kicker">Join our team</span><h2>Find your next opportunity</h2></div><p>Search current openings by role, location, or employment type. Select a role to contact the hiring team.</p></div>
  <?php if ($loadError !== ''): ?>
   <p class="error"><?= $escape($loadError) ?></p>
  <?php else: ?>
   <div class="filters" role="search">
    <label class="searchbox"><span aria-hidden="true">⌕</span><input id="jobSearch" type="search" placeholder="Search role or location" aria-label="Search jobs by role or location"></label>
    <select id="typeFilter" aria-label="Filter by employment type"><option value="">All employment types</option><?php foreach ($types as $type): ?><option value="<?= $escape($normalize($type)) ?>"><?= $escape($type) ?></option><?php endforeach; ?></select>
    <button class="clear-button" id="clearFilters" type="button">Clear filters</button>
   </div>
   <div class="results-line"><span><strong id="visibleCount"><?= $jobCount ?></strong> open role<?= $jobCount === 1 ? '' : 's' ?></span><span>Applications are reviewed by our hiring team</span></div>
   <div class="jobs-grid" id="jobsGrid">
   <?php if (!$jobs): ?>
    <div class="empty" id="noJobs">No open roles right now. Please check back soon or get in touch with our team.</div>
   <?php else: foreach ($jobs as $job):
       $title = (string)($job['title'] ?? '');
       $location = (string)($job['location'] ?? '');
       $type = (string)($job['employmentType'] ?? '');
       $searchText = $normalize($title . ' ' . $location . ' ' . $type);
   ?>
    <article class="job-card" data-search="<?= $escape($searchText) ?>" data-type="<?= $escape(mb_strtolower($type, 'UTF-8')) ?>">
     <div class="job-top"><h3 class="job-title"><?= $escape($title) ?></h3><span class="job-mark" aria-hidden="true">↗</span></div>
     <div class="job-meta"><span class="badge open">● Open role</span><span class="badge"><?= $escape($location) ?></span><span class="badge"><?= $escape($type) ?></span></div>
     <p class="job-description"><?= $escape($job['description'] ?? '') ?></p>
     <div class="job-footer"><small>Apply by email · CV/resume welcome</small><a class="apply" href="mailto:<?= $escape($job['email'] ?? '') ?>?subject=<?= rawurlencode('Job application: ' . $title) ?>">Apply now <span aria-hidden="true">→</span></a></div>
    </article>
   <?php endforeach; endif; ?>
    <div class="empty" id="noResults" hidden>No roles match those filters. Try a different keyword or clear your filters.</div>
   </div>
  <?php endif; ?>
 </div></section>

 <section class="section why"><div class="wrap">
  <div class="section-heading"><div><span class="kicker">Why JARAA</span><h2>Good work starts with good people.</h2></div><p>We value practical thinking, careful craftsmanship, and a shared commitment to quality.</p></div>
  <div class="value-grid">
   <article class="value-card"><span class="value-icon" aria-hidden="true">⌖</span><h3>Meaningful engineering</h3><p>Work on precision components and real manufacturing challenges.</p></article>
   <article class="value-card"><span class="value-icon" aria-hidden="true">✓</span><h3>Quality mindset</h3><p>Build with attention to detail, process discipline, and customer needs.</p></article>
   <article class="value-card"><span class="value-icon" aria-hidden="true">↗</span><h3>Room to contribute</h3><p>Bring ideas, take ownership, and grow your skills with the team.</p></article>
  </div>
 </div></section>

 <section class="bottom-cta"><div class="wrap cta-row"><div><h2>Don’t see the right role?</h2><p>Tell us what you do and what kind of work you’re looking for.</p></div><div class="cta-actions"><a class="primary" href="mailto:<?= $escape($contactEmail) ?>?subject=Career%20enquiry">Send a career enquiry →</a><a href="index.html#contact">Contact JARAA</a></div></div></section>
</main>
<footer class="footer"><div class="wrap"><span>© <?= date('Y') ?> JARAA Global Engineering</span><span>Developer: Madhaiyan · <a href="tel:+919345415893">9345415893</a></span><a href="index.html">Return to company website</a></div></footer>
<script>
(() => {
 const search = document.querySelector('#jobSearch');
 const type = document.querySelector('#typeFilter');
 const cards = [...document.querySelectorAll('.job-card')];
 const count = document.querySelector('#visibleCount');
 const noResults = document.querySelector('#noResults');
 if (!search || !type || !count || !noResults) return;
 function filterJobs() {
  const query = search.value.trim().toLocaleLowerCase();
  const selectedType = type.value;
  let visible = 0;
  cards.forEach(card => {
   const matches = card.dataset.search.includes(query) && (!selectedType || card.dataset.type === selectedType);
   card.hidden = !matches;
   if (matches) visible++;
  });
  count.textContent = visible;
  noResults.hidden = visible !== 0 || cards.length === 0;
 }
 search.addEventListener('input', filterJobs);
 type.addEventListener('change', filterJobs);
 document.querySelector('#clearFilters').addEventListener('click', () => {
  search.value = '';
  type.value = '';
  filterJobs();
  search.focus();
 });
})();
</script>
</body>
</html>
