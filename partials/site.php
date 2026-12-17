<?php
declare(strict_types=1);

require_once __DIR__ . '/../admin/bootstrap.php';

const SITE_URL = 'https://www.jaraaglobal.com';
const SITE_NAME = 'JARAA Global Engineering';
const SITE_LINKEDIN = 'https://www.linkedin.com/company/jaraa-global-engineering';
// Confirm with the client that this number is on WhatsApp before launch.
const SITE_WHATSAPP = '917900276002';
const SITE_PROFILE_PDF = 'Jaraa_Global_Engineering_Profile_Updated.pdf';

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function site_content(): array
{
    static $content = null;
    if ($content === null) {
        try {
            $content = read_site_content();
        } catch (Throwable $error) {
            error_log($error->getMessage());
            $content = default_site_content();
        }
    }
    return $content;
}

function site_settings(): array
{
    return (site_content()['settings'] ?? []) + default_site_content()['settings'];
}

function tel_href(string $phone): string
{
    return 'tel:' . preg_replace('/[^\d+]/', '', $phone);
}

function industries(): array
{
    return [
        'aerospace' => [
            'name' => 'Aerospace',
            'summary' => 'Machined and fabricated parts under an AS9100D-certified quality system.',
            'body' => [
                'Aerospace programs need parts that match the drawing every time and paperwork that proves it. Our quality management system is certified to AS9100D:2016, and statistical process control monitors critical dimensions in real time so components hold micron-level tolerances across a batch.',
                'We machine and fabricate components to customer prints, inspect them on our in-house Mitutoyo CMM, and supply inspection records with each delivery as agreed.',
            ],
            'points' => ['AS9100D:2016 quality management system', 'Micron-level tolerances held with SPC', 'CMM inspection reports with each delivery'],
            'image' => 'assets/img/photos/machining-floor.webp',
        ],
        'automobile-ev' => [
            'name' => 'Automobile and EV',
            'summary' => 'IATF 16949 parts, EV enclosures, frames and formed sections.',
            'body' => [
                'Our IATF 16949:2016 certification and APQP and PPAP practices support automotive and electric-vehicle programs from first sample to series supply.',
                'We machine precision components and fabricate EV enclosures, steel frames and formed sections in steel, galvanised steel and aluminium.',
            ],
            'points' => ['IATF 16949:2016 certified', 'EV enclosures, steel frames and formed sections', 'APQP, PPAP and 8D problem solving'],
            'image' => 'assets/img/photos/ev-enclosure.webp',
        ],
        'general-engineering' => [
            'name' => 'General engineering',
            'summary' => 'Electrical panel enclosures, platforms, frames and machined parts.',
            'body' => [
                'For industrial equipment makers we build sheet metal enclosures for electrical panels, cubicles and mounting structures, along with industrial platforms, galvanised steps, brackets and covers.',
                'Laser cutting, CNC turret punching, CNC bending, welding, powder coating and assembly all happen under one roof, so a part goes from drawing to dispatch without changing suppliers.',
            ],
            'points' => ['Electrical panel enclosures and cubicles', 'Industrial platforms and galvanised steps', 'Powder coating after 7-tank pretreatment'],
            'image' => 'assets/img/photos/platform-front.webp',
        ],
        'medical' => [
            'name' => 'Medical',
            'summary' => 'Precision parts with inspection records for medical equipment makers.',
            'body' => [
                'Medical equipment makers rely on us for precision machined components and sheet metal parts delivered on time and in the right quantity.',
                'Every batch is checked against the agreed drawing, and dimensional reports are available for review before parts go into your assembly.',
            ],
            'points' => ['Precision machined and sheet metal parts', 'Dimensional inspection before dispatch', 'Scheduled delivery quantities'],
            'image' => 'assets/img/photos/cmm.webp',
        ],
        'railways' => [
            'name' => 'Railways',
            'summary' => 'High-precision CNC machined components with SPC.',
            'body' => [
                'Railway components demand accuracy over long service lives. We produce high-precision CNC machined components to tolerances of a few microns, with statistical process control on critical features.',
                'Our trained machinists and inspectors check quality at each step, from first-off approval to final inspection.',
            ],
            'points' => ['Tolerances of a few microns', 'Statistical process control', 'First-off and final inspection'],
            'image' => 'assets/img/photos/fab-floor.webp',
        ],
        'oil-gas' => [
            'name' => 'Oil and gas',
            'summary' => 'Machined parts in alloy steel and specialty materials.',
            'body' => [
                'For oil and gas equipment we machine components from alloy steels, ductile iron castings and specialty materials, and we help customers choose the right material for the application.',
                'Material certificates and inspection records can be supplied with each batch as agreed.',
            ],
            'points' => ['Alloy steel and ductile iron castings', 'Material selection support', 'Material certificates on request'],
            'image' => 'assets/img/photos/punch-press.webp',
        ],
    ];
}

function nav_items(): array
{
    $industries = [];
    foreach (industries() as $slug => $industry) {
        $industries[] = [$industry['name'], 'industries.php#' . $slug];
    }
    return [
        ['Services', './#services', [
            ['CNC machining', './#services'],
            ['Sheet metal fabrication', './#services'],
            ['Die casting', './#services'],
            ['Capabilities and equipment', './#capabilities'],
        ]],
        ['Products', 'products.php', [
            ['Earthmoving equipment parts', 'products.php#earthmoving'],
            ['Concrete pipe and precast machinery', 'products.php#precast'],
        ]],
        ['Industries', 'industries.php', $industries],
        ['About', './#about', []],
        ['Resources', './#gallery', [
            ['Gallery', './#gallery'],
            ['Certificates', './#certificates'],
            ['Blog', './#blog'],
            ['Company profiles', 'profiles.php'],
        ]],
        ['Careers', 'careers.php', []],
    ];
}

function page_head(array $meta): void
{
    $title = $meta['title'] ?? SITE_NAME;
    $description = $meta['description'] ?? 'Precision CNC machining, sheet metal fabrication and die casting from Hosur, Tamil Nadu. IATF 16949, AS9100D and ISO 9001 certified.';
    $path = $meta['path'] ?? '/';
    $image = SITE_URL . '/' . ($meta['image'] ?? 'assets/img/og-image.jpg');
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<link rel="canonical" href="<?= e(SITE_URL . $path) ?>">
<meta name="theme-color" content="#0b2236">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:url" content="<?= e(SITE_URL . $path) ?>">
<meta property="og:image" content="<?= e($image) ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" type="image/png" href="jaraa-global.png">
<link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="assets/css/site.css">
<?php if (!empty($meta['jsonld'])): ?>
<script type="application/ld+json"><?= json_encode($meta['jsonld'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endif; ?>
<script>document.documentElement.classList.add('js')</script>
</head>
<?php
}

function site_header(string $active = ''): void
{
    $settings = site_settings();
    ?>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header" id="siteHeader">
 <div class="wrap header-row">
  <a class="brand" href="./" aria-label="<?= e(SITE_NAME) ?> home">
   <img src="assets/img/logo.webp" alt="" width="44" height="45">
   <span><strong>JARAA</strong> Global Engineering</span>
  </a>
  <nav class="main-nav" id="mainNav" aria-label="Main">
   <ul class="nav-list">
   <?php foreach (nav_items() as $index => [$label, $href, $children]): $isActive = $active === $label; ?>
    <li class="nav-item<?= $children ? ' has-menu' : '' ?>">
     <?php if ($children): ?>
      <button class="nav-link" type="button" aria-expanded="false" aria-controls="menu-<?= $index ?>"<?= $isActive ? ' aria-current="page"' : '' ?>><?= e($label) ?><svg aria-hidden="true" viewBox="0 0 12 12"><path d="M2.5 4.5 6 8l3.5-3.5" fill="none" stroke="currentColor" stroke-width="1.6"/></svg></button>
      <ul class="sub-menu" id="menu-<?= $index ?>">
       <?php foreach ($children as [$childLabel, $childHref]): ?>
        <li><a href="<?= e($childHref) ?>"><?= e($childLabel) ?></a></li>
       <?php endforeach; ?>
      </ul>
     <?php else: ?>
      <a class="nav-link" href="<?= e($href) ?>"<?= $isActive ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
     <?php endif; ?>
    </li>
   <?php endforeach; ?>
   </ul>
   <div class="nav-actions-mobile">
    <a class="btn btn-primary" href="./#contact">Get a quote</a>
    <a class="btn btn-outline" href="<?= e(tel_href($settings['phone'])) ?>">Call <?= e($settings['phone']) ?></a>
   </div>
  </nav>
  <div class="header-actions">
   <a class="header-phone" href="<?= e(tel_href($settings['phone'])) ?>"><?= e($settings['phone']) ?></a>
   <a class="btn btn-primary btn-sm" href="./#contact">Get a quote</a>
  </div>
  <button class="menu-toggle" id="menuToggle" type="button" aria-controls="mainNav" aria-expanded="false" aria-label="Open menu"><span></span><span></span><span></span></button>
 </div>
</header>
<main id="main" tabindex="-1">
<?php
}

function site_footer(): void
{
    $settings = site_settings();
    ?>
</main>
<footer class="site-footer">
 <div class="wrap footer-grid">
  <div class="footer-brand">
   <a class="brand brand-light" href="./"><img src="assets/img/logo.webp" alt="" width="44" height="45"><span><strong>JARAA</strong> Global Engineering</span></a>
   <p>Precision machining, sheet metal fabrication and die casting from Hosur, Tamil Nadu.</p>
   <ul class="cert-pills" aria-label="Certifications">
    <li>IATF 16949</li><li>AS9100D</li><li>ISO 9001</li><li>ISO 14001</li>
   </ul>
  </div>
  <div>
   <h2>Company</h2>
   <ul class="footer-links">
    <li><a href="./#services">Services</a></li>
    <li><a href="products.php">Products</a></li>
    <li><a href="./#about">About</a></li>
    <li><a href="./#gallery">Gallery</a></li>
    <li><a href="./#blog">Blog</a></li>
    <li><a href="profiles.php">Company profiles</a></li>
    <li><a href="careers.php">Careers</a></li>
   </ul>
  </div>
  <div>
   <h2>Industries</h2>
   <ul class="footer-links">
    <?php foreach (industries() as $slug => $industry): ?>
     <li><a href="industries.php#<?= e($slug) ?>"><?= e($industry['name']) ?></a></li>
    <?php endforeach; ?>
   </ul>
  </div>
  <div>
   <h2>Contact</h2>
   <ul class="footer-links footer-contact">
    <li><a href="<?= e(tel_href($settings['phone'])) ?>"><?= e($settings['phone']) ?></a></li>
    <li><a href="mailto:<?= e($settings['email']) ?>"><?= e($settings['email']) ?></a></li>
    <li><?= e($settings['address']) ?></li>
    <li><a href="<?= e(SITE_LINKEDIN) ?>" target="_blank" rel="noopener">LinkedIn</a></li>
   </ul>
  </div>
 </div>
 <div class="footer-bottom"><div class="wrap"><span>© <?= date('Y') ?> <?= e($settings['company']) ?>. All rights reserved.</span><a href="./#contact">Request a quote</a></div></div>
</footer>
<nav class="action-bar" aria-label="Quick contact">
 <a href="<?= e(tel_href($settings['phone'])) ?>">Call</a>
 <a href="https://wa.me/<?= e(SITE_WHATSAPP) ?>" target="_blank" rel="noopener">WhatsApp</a>
 <a class="action-quote" href="./#contact">Get a quote</a>
</nav>
<dialog class="lightbox" id="lightbox" aria-label="Image preview">
 <div class="lightbox-bar"><span id="lightboxCaption"></span><button type="button" id="lightboxClose" aria-label="Close preview">×</button></div>
 <img id="lightboxImage" alt="">
</dialog>
<script src="assets/js/site.js" defer></script>
</body>
</html>
<?php
}
