<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'Demo Landing Pages';
$page_desc = 'See IdleForged landing page demos for roofing, solar, borehole, POP ceiling, aluminum, and interlocking businesses, built for WhatsApp conversions.';
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/nav.php';

$demos = [
  [
    'name' => 'Roofing',
    'emoji' => '🏠',
    'bg' => 'url(assets/img/roofing-bg.png) center/cover no-repeat',
    'tag' => 'Construction',
    'subdomain' => '/roofing-demo/',
    'optimized' => 'WhatsApp estimate requests, trust signals, project gallery',
    'desc' => 'Built for roofers serving residential and commercial properties. Clear CTA above the fold. Materials list. Social proof copy.'
  ],
  [
    'name' => 'Solar Installation',
    'emoji' => '☀️',
    'bg' => 'url(assets/img/solar-bg.png) center/cover no-repeat',
    'tag' => 'Energy',
    'subdomain' => '/solar-demo/',
    'optimized' => 'ROI calculator framing, WhatsApp CTA, panel specs',
    'desc' => 'Speaks to the electricity problem directly. Helps visitors understand what they\'re buying before they ask for a quote.'
  ],
  [
    'name' => 'Borehole Drilling',
    'emoji' => '💧',
    'bg' => 'url(assets/img/borehole-bg.png) center/cover no-repeat',
    'tag' => 'Water',
    'subdomain' => '/borehole-demo/',
    'optimized' => 'Service area map, WhatsApp request flow, FAQ',
    'desc' => 'Covers the key questions: depth, pump type, yield testing, and what\'s included. Designed to pre-qualify before the call.'
  ],
  // [
  //   'name' => 'POP Ceiling',
  //   'emoji' => '🏛️',
  //   'bg' => 'url("assets/img/roofing-bg.png") center/cover no-repeat',
  //   'tag' => 'Interior',
  //   'subdomain' => '/popceilings-demo/',
  //   'optimized' => 'Gallery-first layout, style categories, WhatsApp CTA',
  //   'desc' => 'Visual-heavy by design. Showcases ceiling types with descriptions. Estimate request is one tap away from any design.'
  // ],
  // [
  //   'name' => 'Aluminum Works',
  //   'emoji' => '🪟',
  //   'bg' => 'url("assets/img/roofing-bg.png") center/cover no-repeat',
  //   'tag' => 'Fabrication',
  //   'subdomain' => '/aluminum-demo/',
  //   'optimized' => 'Product types, custom order flow, WhatsApp inquiry',
  //   'desc' => 'Covers doors, windows, railings, and roofing sheets. Helps visitors communicate what they want before contacting you.'
  // ],
  // [
  //   'name' => 'Interlocking Paving',
  //   'emoji' => '🧱',
  //   'bg' => 'url("assets/img/roofing-bg.png") center/cover no-repeat',
  //   'tag' => 'Landscaping',
  //   'subdomain' => '/interlocking-demo/',
  //   'optimized' => 'Pattern catalog, size estimator framing, WhatsApp CTA',
  //   'desc' => 'Helps prospects visualize their compound or driveway. Pattern options clearly laid out. Strong call to "get a site visit."'
  // ],
  // [
  //   'name' => 'Real Estate',
  //   'emoji' => '🏢',
  //   'bg' => 'url("assets/img/roofing-bg.png") center/cover no-repeat',
  //   'tag' => 'Property',
  //   'subdomain' => '#',
  //   'optimized' => 'Listing highlights, WhatsApp inquiry, location map',
  //   'desc' => 'Optional niche. Works for agents or developers with specific property listings they want to promote directly.',
  //   'optional' => true
  // ],
];
?>

<!-- Page header -->
<section class="section-py pb-4" aria-labelledby="demos-heading">
  <div class="container">
    <div class="row">
      <div class="col-lg-7">
        <span class="section-label">Live demos</span>
        <h1 class="section-title" id="demos-heading">See what a conversion page looks like in your niche</h1>
        <p class="lead">Each demo is a standalone landing page built for a specific trade. Open them on your phone to see the mobile experience.</p>
      </div>
    </div>
  </div>
</section>

<!-- Notice -->
<section class="pb-4">
  <div class="container">
    <div class="notice d-inline-block">
      <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
      Templates are customized per business within 48 hours of briefing. What you see are starting points, not final designs.
    </div>
  </div>
</section>

<!-- Demo grid -->
<section class="section-py pt-2">
  <div class="container">
    <div class="row gy-4">
      <?php foreach ($demos as $i => $demo): ?>
      <div class="col-sm-6 col-lg-4 reveal" style="transition-delay: <?= ($i % 3) * 0.1 ?>s">
        <div class="demo-card">
          <div class="demo-card-thumb" style="background:<?= $demo['bg'] ?>" role="img" aria-label="<?= htmlspecialchars($demo['name']) ?> demo">
          </div>
          <div class="demo-card-body">
            <span class="demo-tag"><?= htmlspecialchars($demo['tag']) ?></span>
            <?php if (!empty($demo['optional'])): ?>
            <span class="demo-tag" style="background:#f3f3ef; color:var(--text-muted);">Optional niche</span>
            <?php endif; ?>
            <h3 style="font-size:1.15rem; margin-bottom:0.5rem;"><?= htmlspecialchars($demo['name']) ?></h3>
            <p style="font-size:0.85rem; color:var(--text-muted); margin-bottom:0.75rem;"><?= htmlspecialchars($demo['desc']) ?></p>
            <p style="font-size:0.78rem; color:var(--text-light); margin-bottom:1rem;">
              <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>
              <?= htmlspecialchars($demo['optimized']) ?>
            </p>
            <?php if (BASE_URL !== '#'): ?>
            <a href="<?= BASE_URL ?><?= htmlspecialchars($demo['subdomain']) ?>" class="btn btn-outline-primary btn-sm w-100" target="_blank" rel="noopener">
              Open demo <i class="bi bi-arrow-up-right ms-1" aria-hidden="true"></i>
            </a>
            <?php else: ?>
            <a href="<?= whatsapp_link('Hi IdleForged, I\'m interested in a ' . $demo['name'] . ' landing page.') ?>" class="btn btn-outline-secondary btn-sm w-100" target="_blank" rel="noopener">
              Enquire about this niche
            </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Not your niche? -->
    <div class="row mt-5">
      <div class="col-lg-8 offset-lg-2">
        <div class="card-if text-center">
          <h4>Don't see your trade?</h4>
          <p class="text-muted" style="font-size:0.92rem;">These demos cover the most common local service niches. If your business isn't listed, send us a message, we've built pages for plumbers, electricians, painters, tilers, and more.</p>
          <a href="<?= whatsapp_link('Hi IdleForged, I need a landing page for my [business type]. Do you cover this?') ?>" class="btn btn-wa" target="_blank" rel="noopener">
            <i class="bi bi-whatsapp me-1" aria-hidden="true"></i> Ask about your niche
          </a>
        </div>
      </div>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
