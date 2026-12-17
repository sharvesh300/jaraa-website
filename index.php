<?php
declare(strict_types=1);
require __DIR__ . '/partials/site.php';

$content = site_content();
$settings = site_settings();
$gallery = $content['gallery'] ?? [];
$posts = array_values(array_filter($content['posts'] ?? [], static fn($post): bool => !empty($post['published'])));
usort($posts, static fn($a, $b): int => strcmp((string)($b['date'] ?? ''), (string)($a['date'] ?? '')));
$mapQuery = rawurlencode($settings['company'] . ', ' . $settings['address']);

$jsonld = [
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => $settings['company'],
    'alternateName' => SITE_NAME,
    'url' => SITE_URL . '/',
    'logo' => SITE_URL . '/assets/img/logo.webp',
    'email' => $settings['email'],
    'telephone' => $settings['phone'],
    'sameAs' => [SITE_LINKEDIN],
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'Plot No. E 19-J, SIPCOT Industrial Park Phase-II, Expansion-II, Moranapalli Village',
        'addressLocality' => 'Hosur',
        'postalCode' => '635109',
        'addressRegion' => 'Tamil Nadu',
        'addressCountry' => 'IN',
    ],
    'hasCredential' => ['IATF 16949:2016', 'AS9100D:2016', 'ISO 9001:2015', 'ISO 14001:2015'],
];

$clients = [
    ['01.png', 'Buhler'], ['02.png', 'Virya Mobility'], ['03.png', 'Indo-MIM'], ['04.png', 'AVTEC, CK Birla Group'],
    ['05.png', 'Schneider Electric'], ['06.png', 'Siemens Healthineers'], ['7.png', 'Prospira'], ['8.png', 'Skanray Healthcare'],
    ['9.png', 'Electra EV'], ['10.png', 'Gardner Aerospace'], ['11.png', 'BFG India'], ['12.png', 'Uno Minda'],
];

$certificates = [
    ['02', 'IATF 16949:2016', 'Automotive quality management · DQS'],
    ['04', 'AS9100D:2016', 'Aerospace quality management · DQS'],
    ['03', 'ISO 9001:2015', 'Quality management · DQS'],
    ['01', 'ISO 14001:2015', 'Environmental management · ICL'],
];

page_head([
    'title' => 'JARAA Global Engineering | CNC Machining, Sheet Metal Fabrication and Die Casting, Hosur',
    'description' => 'Precision CNC machining, sheet metal fabrication and die casting from a 30,000 sq ft facility in Hosur, Tamil Nadu. IATF 16949, AS9100D, ISO 9001 and ISO 14001 certified.',
    'path' => '/',
    'jsonld' => $jsonld,
]);
site_header();
?>
<section class="hero" aria-labelledby="heroTitle">
 <div class="hero-media"><img src="assets/img/photos/shop-floor.webp" alt="" fetchpriority="high"></div>
 <div class="wrap hero-inner">
  <div>
   <span class="hero-eyebrow">Hosur, Tamil Nadu · Engineering, manufacturing, partnering</span>
   <h1 id="heroTitle">Precision machining and sheet metal fabrication, built to your drawing.</h1>
   <p class="hero-sub">We make machined components, die-cast parts and fabricated assemblies for automotive, EV, aerospace, medical and industrial OEMs from a 30,000 sq ft facility in Hosur.</p>
   <div class="hero-actions">
    <a class="btn btn-primary" href="#contact">Request a quote</a>
    <a class="btn btn-ghost-light" href="<?= e(SITE_PROFILE_PDF) ?>" target="_blank" rel="noopener">Download company profile</a>
   </div>
   <ul class="trust-strip" aria-label="Certifications and inspection">
    <li>IATF 16949:2016</li><li>AS9100D:2016</li><li>ISO 9001:2015</li><li>ISO 14001:2015</li><li>In-house Mitutoyo CMM</li>
   </ul>
  </div>
  <div class="hero-3d" aria-hidden="true"><canvas id="hero3d"></canvas></div>
 </div>
</section>

<section class="stats" aria-label="Company facts">
 <div class="wrap stats-row">
  <div class="stat"><b>30,000</b><span>sq ft facility in Hosur</span></div>
  <div class="stat"><b>18+</b><span>years in fabrication and heavy engineering</span></div>
  <div class="stat"><b>4</b><span>certified management systems</span></div>
  <div class="stat"><b>13</b><span>OEM and industrial customers</span></div>
 </div>
</section>

<section class="section" id="services">
 <div class="wrap">
  <div class="section-head reveal">
   <div><span class="tag">What we do</span><h2>Three core capabilities under one roof</h2></div>
   <p>From a single prototype to repeat production, your part moves from drawing review to dispatch inside one certified facility.</p>
  </div>
  <div class="grid-3">
   <article class="card reveal">
    <div class="card-media"><img src="assets/img/photos/machining-floor.webp" alt="Rows of CNC machining centres on the JARAA shop floor" loading="lazy"></div>
    <div class="card-body">
     <h3>CNC machining</h3>
     <p>Milling, turning and drilling of precision components to your drawing, including castings in ductile iron and alloy steel.</p>
     <ul class="spec-list"><li>Micron-level tolerances held with SPC</li><li>Specialty materials and material selection support</li><li>CMM inspection reports with each batch</li></ul>
     <a class="text-link" href="#capabilities">See machining capability</a>
    </div>
   </article>
   <article class="card reveal">
    <div class="card-media"><img src="assets/img/photos/fab-floor.webp" alt="Sheet metal fabrication shop with laser cutting and welding stations" loading="lazy"></div>
    <div class="card-body">
     <h3>Sheet metal fabrication</h3>
     <p>Laser cutting, CNC punching, bending, welding, powder coating and assembly for enclosures, panels, frames and platforms.</p>
     <ul class="spec-list"><li>Fibre laser, 1500 × 3000 mm bed</li><li>CNC bending up to 3 m, 150 tonnes</li><li>7-tank pretreatment and powder coating</li></ul>
     <a class="text-link" href="#capabilities">See fabrication equipment</a>
    </div>
   </article>
   <article class="card reveal">
    <div class="card-media graphic" aria-hidden="true"><svg viewBox="0 0 96 96" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 30h60l-6 44H24z"/><path d="M30 30V18h36v12M36 48h24M38 60h20"/><circle cx="48" cy="48" r="4"/></svg></div>
    <div class="card-body">
     <h3>Die casting</h3>
     <p>Die-cast components with attention to dimensional consistency and finish, machined and inspected in-house before dispatch.</p>
     <ul class="spec-list"><li>Die-cast parts to your drawing</li><li>Machining and finishing of castings</li><li>Dimensional inspection on CMM</li></ul>
     <a class="text-link" href="#contact">Discuss a casting</a>
    </div>
   </article>
  </div>
  <div class="grid-2 products-row" id="products">
   <a class="product-card reveal" href="products.php#earthmoving">
    <span class="tag">Product line</span>
    <h3>Earthmoving equipment parts</h3>
    <p>Bucket teeth, tooth adapters, cutting edges, ripper teeth and wear parts for excavators, backhoe loaders and wheel loaders.</p>
    <span class="text-link">View earthmoving parts</span>
   </a>
   <a class="product-card reveal" href="products.php#precast">
    <span class="tag">Product line</span>
    <h3>Concrete pipe and precast machinery</h3>
    <p>Pipe machines, precast molds, box culvert and manhole systems, from one custom mold to a complete production plant.</p>
    <span class="text-link">View precast machinery</span>
   </a>
  </div>
 </div>
</section>

<section class="section section-tint" id="capabilities">
 <div class="wrap cap-grid">
  <div class="cap-photos reveal">
   <figure><img src="assets/img/photos/machining-floor.webp" alt="CNC machining centres in rows" loading="lazy"><figcaption>Machining floor</figcaption></figure>
   <figure><img src="assets/img/photos/punch-press.webp" alt="Muratec Motorum CNC turret punch press" loading="lazy"><figcaption>CNC turret punch</figcaption></figure>
   <figure><img src="assets/img/photos/cmm.webp" alt="Mitutoyo coordinate measuring machine" loading="lazy"><figcaption>Mitutoyo CMM</figcaption></figure>
  </div>
  <div class="reveal">
   <span class="tag">Capabilities and equipment</span>
   <h2>Equipment you can check before you place an order</h2>
   <p class="lead">Our technicians are trained to read surface finish and tolerance requirements, and every critical feature is measured on our own CMM.</p>
   <table class="table">
    <caption class="sr-only">Fabrication and inspection equipment</caption>
    <thead><tr><th scope="col">Equipment</th><th scope="col">Units</th></tr></thead>
    <tbody>
     <tr><td>Fibre laser cutting machine, 1500 × 3000 mm bed</td><td>1</td></tr>
     <tr><td>CNC bending machine, 3 m, 150 tonnes</td><td>1</td></tr>
     <tr><td>Muratec Motorum M-2044 EZ CNC turret punch, 20 tonnes, 22 stations</td><td>1</td></tr>
     <tr><td>CNC cutting machines</td><td>3</td></tr>
     <tr><td>Welding machines</td><td>2</td></tr>
     <tr><td>Mitutoyo CMM, 705 × 1000 × 600 mm</td><td>1</td></tr>
     <tr><td>Micro height gauge and profile projector</td><td>1 each</td></tr>
    </tbody>
   </table>
   <ul class="chips" aria-label="Quality practices"><li>APQP</li><li>PPAP</li><li>SPC</li><li>8D</li><li>Poka-yoke</li><li>Kaizen</li><li>TPM</li><li>5S</li></ul>
  </div>
 </div>
</section>

<section class="section" id="volume">
 <div class="wrap">
  <div class="section-head reveal">
   <div><span class="tag">Production volume</span><h2>Low, medium or high volume</h2></div>
   <p>We plan fixtures, inspection and scheduling around the quantity you need, so you don’t pay for tooling you won’t use.</p>
  </div>
  <div class="grid-3">
   <div class="volume-card reveal"><span class="vol">Low volume</span><h3>Prototypes and trial orders</h3><p>Flexible, lower upfront cost and quick to adapt when the design or demand changes.</p></div>
   <div class="volume-card reveal"><span class="vol">Medium volume</span><h3>Batch production</h3><p>Dedicated fixtures and first-article approval for repeat batches with consistent quality.</p></div>
   <div class="volume-card reveal"><span class="vol">High volume</span><h3>Series supply</h3><p>Stable processes under SPC, PPAP documentation and scheduled deliveries to your line.</p></div>
  </div>
 </div>
</section>

<section class="section section-tint" id="about">
 <div class="wrap">
  <div class="about-grid">
   <div class="about-photo reveal"><img src="assets/img/photos/facility.webp" alt="JARAA Global Engineering facility building in SIPCOT Hosur" loading="lazy"></div>
   <div class="reveal">
    <span class="tag">About JARAA</span>
    <h2>A precision-focused manufacturing partner</h2>
    <p>Jaraa Global Engineering is known for its precision-focused mindset and attention to detail. We work closely with customers to develop solutions that meet product specifications and schedules.</p>
    <p>With experience in materials and machining technology, we take a collaborative engineering approach to help customers choose the right material for their application.</p>
    <div class="statement"><h3>Vision</h3><p>To be an admired centre of excellence in machining, sub-assemblies and fabrication, and a one-stop solution for our customers.</p></div>
    <div class="statement"><h3>Mission</h3><p>To offer comprehensive engineering solutions that meet each client’s needs, in a work environment that is engaging and productive.</p></div>
    <div class="statement"><h3>Quality policy</h3><p>Continual improvement by delivering quality parts at the specified time and in the required quantity, for total customer satisfaction.</p></div>
   </div>
  </div>
  <div class="team" aria-label="Leadership team">
   <article class="person reveal"><div class="avatar" aria-hidden="true">RS</div><h3>Mr. Ramkumar S.</h3><p class="role">Managing Director</p><p>24 years in industrial manufacturing, with expertise in precision components, tooling and fixtures across India and Dubai.</p></article>
   <article class="person reveal"><div class="avatar" aria-hidden="true">US</div><h3>Mrs. Umarani S.</h3><p class="role">Director, Finance</p><p>15 years of experience in accounting and finance.</p></article>
   <article class="person reveal"><div class="avatar" aria-hidden="true">PS</div><h3>Mr. Prasanna S.</h3><p class="role">Business Head</p><p>25 years in supply chain management and business development with multinational companies in India and the USA.</p></article>
   <article class="person reveal"><div class="avatar" aria-hidden="true">MP</div><h3>Mr. Murugesan P.</h3><p class="role">Plant Manager</p><p>Leads plant operations and business development for the sheet metal, earthmoving and precast product lines.</p></article>
  </div>
 </div>
</section>

<section class="section" id="industries">
 <div class="wrap">
  <div class="section-head reveal">
   <div><span class="tag">Industries</span><h2>Parts for demanding industries</h2></div>
   <p>Each industry has its own standards. Our certifications and inspection routines are set up to meet them.</p>
  </div>
  <div class="industry-grid">
   <?php foreach (industries() as $slug => $industry): ?>
    <a class="industry-tile reveal" href="industries.php#<?= e($slug) ?>"><h3><?= e($industry['name']) ?></h3><p><?= e($industry['summary']) ?></p><span class="text-link">Learn more</span></a>
   <?php endforeach; ?>
  </div>
 </div>
</section>

<section class="section section-tint" id="process">
 <div class="wrap">
  <div class="section-head reveal">
   <div><span class="tag">How we work</span><h2>From requirement to finished part</h2></div>
   <p>A clear process keeps your project on track at every stage.</p>
  </div>
  <div class="process-grid">
   <div class="step reveal"><span class="step-num">Step 1</span><h3>Share your requirement</h3><p>Send your drawing, sample, material and quantity.</p></div>
   <div class="step reveal"><span class="step-num">Step 2</span><h3>Review and quote</h3><p>We check feasibility and confirm the timeline and price.</p></div>
   <div class="step reveal"><span class="step-num">Step 3</span><h3>Manufacturing</h3><p>Production follows the agreed specification and control plan.</p></div>
   <div class="step reveal"><span class="step-num">Step 4</span><h3>Inspection and delivery</h3><p>Parts are measured against your drawing before dispatch.</p></div>
  </div>
  <div class="one-stop reveal">
   <div><span class="tag">One-stop solution</span><h3>Everything your part needs, in one place</h3></div>
   <ul class="chips"><li>Design assistance</li><li>Quick prototyping</li><li>Fast estimates</li><li>Precise tolerances</li><li>Quick turnaround</li><li>Quality assurance</li></ul>
  </div>
 </div>
</section>

<section class="section" id="gallery">
 <div class="wrap">
  <div class="section-head reveal">
   <div><span class="tag">Gallery</span><h2>Work from our shop floor</h2></div>
   <p>Platforms, enclosures, frames and machined parts made in our Hosur facility. Select a photo to enlarge it.</p>
  </div>
  <div class="gallery-grid">
   <?php if (!$gallery): ?>
    <p class="empty-note">Project photos are being updated.</p>
   <?php else: foreach (array_slice($gallery, 0, 9) as $item): $title = $item['title'] ?? 'JARAA project'; ?>
    <button class="gallery-item reveal" type="button" data-lightbox="<?= e($item['image']) ?>" data-caption="<?= e($title) ?>"><img src="<?= e($item['image']) ?>" alt="<?= e($title) ?>" loading="lazy"><span><?= e($title) ?></span></button>
   <?php endforeach; endif; ?>
  </div>
 </div>
</section>

<section class="section section-tint" id="certificates">
 <div class="wrap">
  <div class="section-head reveal">
   <div><span class="tag">Certifications</span><h2>Audited quality and environmental systems</h2></div>
   <p>Select a certificate to view the full document.</p>
  </div>
  <div class="cert-list">
   <?php foreach ($certificates as [$file, $name, $scope]): ?>
    <button class="cert reveal" type="button" data-lightbox="assets/img/certificates/<?= $file ?>.webp" data-caption="<?= e($name) ?> certificate">
     <img src="assets/img/certificates/<?= $file ?>-thumb.webp" alt="" loading="lazy">
     <span><b><?= e($name) ?></b><small><?= e($scope) ?></small><em>View certificate</em></span>
    </button>
   <?php endforeach; ?>
  </div>
 </div>
</section>

<section class="section" id="clients">
 <div class="wrap">
  <div class="section-head reveal">
   <div><span class="tag">Clients we serve</span><h2>Trusted by OEMs across industries</h2></div>
   <p>Automotive, EV, aerospace, medical and industrial manufacturers rely on our parts and assemblies.</p>
  </div>
  <ul class="logo-grid">
   <?php foreach ($clients as [$logo, $name]): ?>
    <li class="reveal"><img src="clientlogos/<?= e($logo) ?>" alt="<?= e($name) ?>" loading="lazy"></li>
   <?php endforeach; ?>
  </ul>
  <figure class="testimonial reveal">
   <div>
    <blockquote>Exceptional precision and reliability define our experience with Jaraa Global in CNC product manufacturing. Their state-of-the-art technology and unwavering commitment to quality have made them an invaluable partner. From concept to delivery, Jaraa Global consistently surpasses expectations.</blockquote>
    <figcaption>Rajesh S., Virya Mobility</figcaption>
   </div>
  </figure>
 </div>
</section>

<section class="section section-tint" id="blog">
 <div class="wrap">
  <div class="section-head reveal">
   <div><span class="tag">Blog</span><h2>Insights from precision manufacturing</h2></div>
   <p>Notes on casting, machining and quality from the JARAA team.</p>
  </div>
  <div class="grid-3">
   <?php if (!$posts): ?>
    <p class="empty-note">New articles are on the way.</p>
   <?php else: foreach (array_slice($posts, 0, 3) as $post): $url = 'blog.php?id=' . rawurlencode((string)$post['id']); ?>
    <article class="card post-card reveal">
     <?php if (!empty($post['image'])): ?><div class="card-media"><img src="<?= e($post['image']) ?>" alt="" loading="lazy"></div><?php endif; ?>
     <div class="card-body">
      <time datetime="<?= e($post['date'] ?? '') ?>"><?= e(!empty($post['date']) ? date('j M Y', strtotime((string)$post['date'])) : '') ?></time>
      <h3><a href="<?= e($url) ?>"><?= e($post['title'] ?? '') ?></a></h3>
      <p><?= e($post['excerpt'] ?? '') ?></p>
      <a class="text-link" href="<?= e($url) ?>" aria-label="Read article: <?= e($post['title'] ?? '') ?>">Read article</a>
     </div>
    </article>
   <?php endforeach; endif; ?>
  </div>
 </div>
</section>

<section class="section section-dark" id="contact">
 <div class="wrap contact-grid">
  <div class="reveal">
   <span class="tag">Request for quote</span>
   <h2>Have a part or project in mind?</h2>
   <p>Send your drawing and quantities. We’ll review feasibility and come back with a quotation.</p>
   <ul class="contact-list">
    <li><small>Phone</small><a href="<?= e(tel_href($settings['phone'])) ?>"><?= e($settings['phone']) ?></a></li>
    <li><small>Email</small><a href="mailto:<?= e($settings['email']) ?>"><?= e($settings['email']) ?></a></li>
    <li><small>Address</small><span><?= e($settings['company']) ?>, <?= e($settings['address']) ?></span></li>
   </ul>
   <div class="map"><iframe title="Map showing the JARAA Global Engineering location in Hosur" src="https://maps.google.com/maps?q=<?= e($mapQuery) ?>&amp;z=16&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
   <a class="map-link" href="https://www.google.com/maps/search/?api=1&amp;query=<?= e($mapQuery) ?>" target="_blank" rel="noopener">Open in Google Maps</a>
  </div>
  <form class="rfq reveal" id="rfqForm" action="enquiry.php" method="post" enctype="multipart/form-data" novalidate data-email="<?= e($settings['email']) ?>" data-phone="<?= e($settings['phone']) ?>">
   <h3>Request a quote</h3>
   <p class="rfq-intro">Fields marked optional can be left blank.</p>
   <div class="field-grid">
    <div class="field"><label for="name">Name</label><input id="name" name="name" autocomplete="name" required aria-describedby="nameError"><span class="field-error" id="nameError"></span></div>
    <div class="field"><label for="company">Company <span class="opt">(optional)</span></label><input id="company" name="company" autocomplete="organization"></div>
    <div class="field"><label for="email">Work email</label><input id="email" name="email" type="email" autocomplete="email" required aria-describedby="emailError"><span class="field-error" id="emailError"></span></div>
    <div class="field"><label for="phone">Phone</label><input id="phone" name="phone" type="tel" autocomplete="tel" required aria-describedby="phoneError"><span class="field-error" id="phoneError"></span></div>
    <div class="field"><label for="service">Service</label><select id="service" name="service"><option>CNC machining</option><option>Sheet metal fabrication</option><option>Die casting</option><option>Earthmoving equipment parts</option><option>Concrete pipe and precast machinery</option><option>Something else</option></select></div>
    <div class="field"><label for="quantity">Quantity <span class="opt">(optional)</span></label><input id="quantity" name="quantity" placeholder="500 pcs per month"></div>
    <div class="field full"><label for="material">Material <span class="opt">(optional)</span></label><input id="material" name="material" placeholder="EN8 steel, aluminium 6061, ductile iron"></div>
    <div class="field full"><label for="details">Project details</label><textarea id="details" name="details" required aria-describedby="detailsError" placeholder="Part description, tolerances, finish and delivery timeline"></textarea><span class="field-error" id="detailsError"></span></div>
    <div class="field full">
     <label for="drawing">Drawing <span class="opt">(optional)</span></label>
     <div class="dropzone"><input id="drawing" name="drawing" type="file" accept=".pdf,.dwg,.dxf,.step,.stp,.igs,.iges,.jpg,.jpeg,.png,.zip" aria-describedby="drawingHelp drawingError"><span id="drawingHelp"><strong>Choose a file</strong> or drop it here · PDF, DWG, DXF, STEP, IGES or ZIP, up to 10 MB</span><div id="drawingName"></div></div>
     <span class="field-error" id="drawingError"></span>
    </div>
   </div>
   <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
   <div class="form-foot"><button class="btn btn-primary" type="submit">Send request for quote</button><small>We reply by email or phone. Your drawing is only used to prepare the quote.</small></div>
   <div class="form-status" id="formStatus" role="status" tabindex="-1" hidden></div>
  </form>
 </div>
</section>
<?php site_footer(); ?>
