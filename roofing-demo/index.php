<?php
require_once __DIR__ . '/config/config.php';

// Handle POST (fallback for non-JS)
$form_success = false;
$form_wa_link = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['q_name'])) {
  // Delegate to handler logic inline (for no-JS)
  $hp = trim($_POST['website_verify'] ?? '');
  if ($hp === '') {
    $form_success = true;
    $form_data = [
      'name'      => htmlspecialchars(trim($_POST['q_name']     ?? ''), ENT_QUOTES, 'UTF-8'),
      'phone'     => htmlspecialchars(trim($_POST['q_phone']    ?? ''), ENT_QUOTES, 'UTF-8'),
      'location'  => htmlspecialchars(trim($_POST['q_location'] ?? ''), ENT_QUOTES, 'UTF-8'),
      'job_type'  => htmlspecialchars(trim($_POST['q_job']      ?? ''), ENT_QUOTES, 'UTF-8'),
      'roof_type' => htmlspecialchars(trim($_POST['q_rooftype'] ?? ''), ENT_QUOTES, 'UTF-8'),
      'urgency'   => htmlspecialchars(trim($_POST['q_urgency']  ?? ''), ENT_QUOTES, 'UTF-8'),
      'notes'     => htmlspecialchars(trim($_POST['q_notes']    ?? ''), ENT_QUOTES, 'UTF-8'),
    ];
    $form_wa_link = wa_link_from_form($form_data);
  }
}

$page_title = s(BIZ_NAME) . ', ' . s(BIZ_TAGLINE);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= s(BIZ_NAME) ?>, <?= s(BIZ_TAGLINE) ?> Serving <?= s(PRIMARY_CITY) ?> and surrounding areas.">
  <meta property="og:title" content="<?= s(BIZ_NAME) ?>, Roofing in <?= s(PRIMARY_CITY) ?>">
  <meta property="og:description" content="<?= s(BIZ_TAGLINE) ?>">
  <title><?= $page_title ?></title>

  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <!-- Google Fonts: DM Serif Display + DM Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/style.css">

  <!-- Hidden WA number for JS -->
  <input type="hidden" id="waNumber" value="<?= s(WA_NUMBER) ?>">
</head>
<body>

<?php /* ── Demo banner ──────────────────────────────────── */ ?>
<?php if (ADMIN_DEMO_MODE): ?>
<div class="demo-banner" role="banner" aria-label="Demo notice">
  <?= DEMO_BANNER_TEXT ?>
</div>
<?php endif; ?>

<?php /* ── Top bar ──────────────────────────────────────── */ ?>
<div class="top-bar d-none d-md-block" role="complementary" aria-label="Contact information">
  <div class="container d-flex justify-content-between align-items-center">
    <div>
      <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="opacity:.6;vertical-align:-1px;margin-right:4px"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
      Serving <?= s(PRIMARY_CITY) ?> &amp; surrounds
      <span class="sep">|</span>
      <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="opacity:.6;vertical-align:-1px;margin-right:4px"><path d="M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2zm1 17.93V18a1 1 0 0 0-2 0v1.93A8.001 8.001 0 0 1 4.07 13H6a1 1 0 0 0 0-2H4.07A8.001 8.001 0 0 1 11 4.07V6a1 1 0 0 0 2 0V4.07A8.001 8.001 0 0 1 19.93 11H18a1 1 0 0 0 0 2h1.93A8.001 8.001 0 0 1 13 19.93z"/></svg>
      <?= s(WORKING_HOURS_SHORT) ?>
    </div>
    <div>
      <a href="tel:<?= s(BIZ_PHONE) ?>" style="margin-right:1rem;">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="vertical-align:-1px;margin-right:4px"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
        <?= s(BIZ_PHONE_DISPLAY) ?>
      </a>
      <a href="<?= wa_link() ?>" target="_blank" rel="noopener">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="#25D366" aria-hidden="true" style="vertical-align:-1px;margin-right:4px"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.940 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        WhatsApp
      </a>
    </div>
  </div>
</div>

<?php /* ── Navbar ───────────────────────────────────────── */ ?>
<nav class="site-nav navbar navbar-expand-lg" id="siteNav" aria-label="Main navigation">
  <div class="container">
    <a class="nav-logo navbar-brand" href="#top" aria-label="<?= s(BIZ_NAME) ?>, go to top">
      <?php if (LOGO_PATH): ?>
        <img src="<?= s(LOGO_PATH) ?>" alt="<?= s(LOGO_ALT) ?>" height="36">
      <?php else: ?>
        <span class="nav-logo-mark" aria-hidden="true">PR</span>
        <?= s(BIZ_NAME) ?>
      <?php endif; ?>
    </a>

    <button class="navbar-toggler border-0" type="button"
      data-bs-toggle="collapse" data-bs-target="#navCollapse"
      aria-controls="navCollapse" aria-expanded="false" aria-label="Toggle navigation">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
        <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
      </svg>
    </button>

    <div class="collapse navbar-collapse" id="navCollapse">
      <ul class="navbar-nav mx-auto align-items-lg-center gap-lg-1">
        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#process">Process</a></li>
        <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="#reviews">Reviews</a></li>
        <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
      </ul>
      <div class="d-flex gap-2 mt-3 mt-lg-0">
        <a href="#quote" class="btn btn-dark btn-sm">Get Quote</a>
        <a href="<?= wa_link() ?>" class="btn btn-wa btn-sm" target="_blank" rel="noopener">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.940 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
          WhatsApp
        </a>
      </div>
    </div>
  </div>
</nav>

<?php /* ── HERO ─────────────────────────────────────────── */ ?>
<section class="hero" id="top" aria-labelledby="hero-headline">
  <div class="container">
    <div class="row align-items-center gy-5">

      <div class="col-lg-6 hero-text">
        <span class="label-tag">
          <svg width="10" height="10" viewBox="0 0 10 10" fill="currentColor" aria-hidden="true" style="margin-right:4px"><circle cx="5" cy="5" r="5"/></svg>
          Serving <?= s(PRIMARY_CITY) ?>, <?= s(WORKING_HOURS_SHORT) ?>
        </span>
        <h1 id="hero-headline">
          A roof that holds,<br>
          <em>fixed fast, quoted first</em>
        </h1>
        <p class="section-intro mt-3">
          <?= s(BIZ_NAME) ?> handles leaks, full replacements, and new installs across <?= s(PRIMARY_CITY) ?>.
          You get a written quote before anyone picks up a tool.
        </p>
        <ul class="hero-bullets" aria-label="Key guarantees">
          <li>
            <span class="bullet-icon" aria-hidden="true">✓</span>
            <?= s(WARRANTY_TEXT) ?>
          </li>
          <li>
            <span class="bullet-icon" aria-hidden="true">✓</span>
            Free written estimate, no deposit, no obligation
          </li>
        </ul>
        <div class="hero-actions">
          <a href="<?= wa_link() ?>" class="btn btn-wa btn-lg" target="_blank" rel="noopener">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.940 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            Chat on WhatsApp
          </a>
          <a href="#quote" class="btn btn-outline">Get a quote form</a>
        </div>
        <p style="font-size:.78rem;color:var(--text-3);margin-top:1rem;">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="vertical-align:-1px;margin-right:4px;opacity:.5"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/></svg>
          We typically reply on WhatsApp within 30 minutes during working hours.
        </p>
      </div>

      <div class="col-lg-6">
        <div class="hero-img-wrap" id="heroImgWrap">
          <img src="assets/img/hero-roof.png" alt="ProRoof Nigeria, clean new roof installation" width="600" height="400">
          <div class="hero-badge" aria-hidden="true">
            <div class="hero-badge-icon">✓</div>
            <div>
              <strong><?= s(YEARS_EXPERIENCE) ?>+ Years in Roofing</strong>
              <span><?= s(PRIMARY_CITY) ?> &amp; surrounds</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<?php /* ── Trust strip ───────────────────────────────────── */ ?>
<section class="trust-strip" aria-label="Key statistics">
  <div class="container">
    <div class="row gy-3">
      <?php foreach ($PROOF_POINTS as $i => $pp): ?>
      <div class="col-6 col-lg-3 reveal reveal-delay-<?= $i ?>">
        <div class="trust-item">
          <div class="trust-value"><?= s($pp['value']) ?></div>
          <div class="trust-label"><?= s($pp['label']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php /* ── Services ─────────────────────────────────────── */ ?>
<section class="section-py" id="services" aria-labelledby="services-heading">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7">
        <span class="label-tag">What we do</span>
        <h2 id="services-heading">Services</h2>
        <p class="section-intro mt-2">
          We work on all roof types common in <?= s(PRIMARY_CITY) ?>, zinc, concrete tiles, standing seam, and flat roofs.
          Every job gets a written scope before we start.
        </p>
      </div>
    </div>
    <div class="row gy-4">
      <?php foreach ($SERVICES as $i => $svc): ?>
      <div class="col-md-6 col-lg-3 reveal reveal-delay-<?= $i ?>">
        <div class="service-card">
          <div class="service-icon" aria-hidden="true">
            <?= service_icon($svc['icon_key']) ?>
          </div>
          <h3><?= s($svc['title']) ?></h3>
          <p><?= s($svc['short_desc']) ?></p>
          <a href="<?= wa_link('Hi ProRoof, I need a ' . $svc['title'] . ' quote.') ?>"
             class="service-link" target="_blank" rel="noopener">
            <?= s($svc['cta']) ?>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php /* ── Warranty badge ───────────────────────────────── */ ?>
<section class="section-py-sm bg-green" aria-label="Warranty">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center">
        <div class="warranty-badge d-inline-flex reveal">
          <div class="warranty-icon" aria-hidden="true">🛡️</div>
          <div class="warranty-text">
            <strong>Our warranty commitment</strong>
            <span><?= s(WARRANTY_TEXT) ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php /* ── Process ──────────────────────────────────────── */ ?>
<section class="section-py bg-alt" id="process" aria-labelledby="process-heading">
  <div class="container">
    <div class="row align-items-center gy-5">
      <div class="col-lg-5 reveal">
        <span class="label-tag">How we work</span>
        <h2 id="process-heading">What happens after you contact us</h2>
        <p class="section-intro mt-2">
          No vague timelines. No surprises on the bill. Here's the exact sequence.
        </p>
        <a href="<?= wa_link() ?>" class="btn btn-wa mt-3" target="_blank" rel="noopener">
          Start the process
        </a>
      </div>
      <div class="col-lg-6 offset-lg-1 reveal reveal-delay-1">
        <div class="process-step">
          <div class="step-num" aria-hidden="true">1</div>
          <div class="step-content">
            <h4>Site inspection</h4>
            <p>We visit at a time that works for you, usually within 24–48 hours. We assess the full roof, not just the visible problem.</p>
          </div>
        </div>
        <div class="process-connector" aria-hidden="true"></div>

        <div class="process-step">
          <div class="step-num" aria-hidden="true">2</div>
          <div class="step-content">
            <h4>Written quote</h4>
            <p>You receive a detailed written scope with itemised costs. No work starts until you've approved it in writing.</p>
          </div>
        </div>
        <div class="process-connector" aria-hidden="true"></div>

        <div class="process-step">
          <div class="step-num" aria-hidden="true">3</div>
          <div class="step-content">
            <h4>Installation & sign-off</h4>
            <p>Work is done to spec. Before we close out, we walk the roof with you, document the work, and issue your warranty papers.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php /* ── Gallery / Before-After ────────────────────────── */ ?>
<section class="section-py" id="gallery" aria-labelledby="gallery-heading">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7">
        <span class="label-tag">Our work</span>
        <h2 id="gallery-heading">Before &amp; after</h2>
        <p class="section-intro mt-2">Drag the divider left or right to compare.</p>
      </div>
    </div>

    <!-- Before/After sliders -->
    <div class="row gy-4 mb-5">
      <?php foreach ($BEFORE_AFTER as $ba): ?>
      <div class="col-lg-6 reveal">
        <div class="ba-wrap" role="img" aria-label="Before and after comparison: <?= s($ba['label']) ?>">
          <img class="ba-img before" src="<?= s($ba['before']) ?>" alt="Before: <?= s($ba['label']) ?>" loading="lazy">
          <img class="ba-img after"  src="<?= s($ba['after'])  ?>" alt="After: <?= s($ba['label']) ?>"  loading="lazy">
          <div class="ba-divider"  aria-hidden="true"></div>
          <div class="ba-handle"   aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="7" y1="12" x2="17" y2="12"/><polyline points="3 8 7 12 3 16"/><polyline points="21 8 17 12 21 16"/></svg>
          </div>
          <span class="ba-label before" aria-hidden="true">Before</span>
          <span class="ba-label after"  aria-hidden="true">After</span>
        </div>
        <p style="font-size:.82rem;color:var(--text-3);margin-top:.6rem;text-align:center;"><?= s($ba['label']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Gallery grid -->
    <div class="row g-3">
      <?php foreach ($GALLERY_IMAGES as $i => $gimg): ?>
      <div class="col-6 col-md-4 reveal reveal-delay-<?= min($i, 4) ?>">
        <div class="gallery-item">
          <img src="<?= s($gimg['path']) ?>"
               alt="<?= s($gimg['caption']) ?>"
               loading="lazy"
               style="width:100%;aspect-ratio:3/2;object-fit:cover;">
          <div class="gallery-caption"><?= s($gimg['caption']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<?php /* ── Reviews ──────────────────────────────────────── */ ?>
<section class="section-py bg-alt" id="reviews" aria-labelledby="reviews-heading">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7">
        <span class="label-tag">What customers say</span>
        <h2 id="reviews-heading">From people who hired us</h2>
        <p class="section-intro mt-2">Honest words from homeowners and facility managers across <?= s(PRIMARY_CITY) ?>.</p>
      </div>
    </div>
    <div class="row gy-4">
      <?php foreach ($REVIEWS as $i => $rev): ?>
      <div class="col-md-6 col-lg-3 d-flex reveal reveal-delay-<?= $i % 4 ?>">
        <div class="review-card d-flex flex-column">
          <?= stars_svg($rev['rating']) ?>
          <p class="review-text">"<?= s($rev['text']) ?>"</p>
          <div class="review-footer">
            <div class="reviewer-avatar" aria-hidden="true">
              <?= mb_strtoupper(mb_substr($rev['name'], 0, 1)) ?>
            </div>
            <div>
              <div class="reviewer-name"><?= s($rev['name']) ?></div>
              <div class="reviewer-loc"><?= s($rev['location']) ?></div>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php /* ── Quote form ────────────────────────────────────── */ ?>
<section class="section-py quote-section" id="quote" aria-labelledby="quote-heading">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="text-center mb-5">
          <span class="label-tag">Free estimate</span>
          <h2 id="quote-heading">Get a written quote</h2>
          <p class="section-intro mx-auto mt-2">
            Fill in the details below. We'll send a written estimate by WhatsApp or visit for assessment.
            No payment required to get a quote.
          </p>
        </div>

        <div class="form-card">
          <!-- Success state -->
          <div class="form-success <?= $form_success ? 'visible' : '' ?>" id="formSuccess" aria-live="polite">
            <div class="success-icon" aria-hidden="true">✓</div>
            <h3 style="font-size:1.3rem;margin-bottom:.5rem;">Quote request received</h3>
            <p style="color:var(--text-3);font-size:.92rem;margin-bottom:1.5rem;">
              We'll review your details and follow up within a few hours. To speed things up, open WhatsApp with your details pre-filled:
            </p>
            <a href="<?= $form_success ? s($form_wa_link) : '#' ?>"
               id="successWaBtn"
               class="btn btn-wa btn-lg"
               target="_blank" rel="noopener">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.940 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
              Open WhatsApp with my details
            </a>
          </div>

          <!-- Form -->
          <form
            id="quoteForm"
            method="POST"
            action="handlers/quote_submit.php"
            novalidate
            aria-label="Quote request form"
            <?= $form_success ? 'style="display:none"' : '' ?>>

            <!-- Honeypot -->
            <div class="honeypot" aria-hidden="true">
              <label for="website_verify">Leave blank</label>
              <input type="text" id="website_verify" name="website_verify" tabindex="-1" autocomplete="off">
            </div>

            <div class="row g-3">
              <div class="col-sm-6">
                <label class="form-label" for="q_name">Full name <span aria-label="required" style="color:#DC2626">*</span></label>
                <input type="text" class="form-control" id="q_name" name="q_name"
                  autocomplete="name" required placeholder="Your full name">
                <div class="form-error-msg" id="q_name_err" role="alert">Name is required.</div>
              </div>

              <div class="col-sm-6">
                <label class="form-label" for="q_phone">Phone / WhatsApp <span aria-label="required" style="color:#DC2626">*</span></label>
                <input type="tel" class="form-control" id="q_phone" name="q_phone"
                  autocomplete="tel" required placeholder="08xx xxx xxxx">
                <div class="form-error-msg" id="q_phone_err" role="alert">Valid phone number required.</div>
              </div>

              <div class="col-12">
                <label class="form-label" for="q_location">Your location <span aria-label="required" style="color:#DC2626">*</span></label>
                <select class="form-select" id="q_location" name="q_location" required>
                  <option value="">— Select your area,</option>
                  <?php foreach ($SERVICE_AREAS as $area): ?>
                  <option value="<?= s($area) ?>"><?= s($area) ?></option>
                  <?php endforeach; ?>
                  <option value="Other">Other (please specify in notes)</option>
                </select>
                <div class="form-error-msg" id="q_location_err" role="alert">Please select your location.</div>
              </div>

              <div class="col-sm-6">
                <label class="form-label" for="q_job">Type of job <span aria-label="required" style="color:#DC2626">*</span></label>
                <select class="form-select" id="q_job" name="q_job" required>
                  <option value="">— Select job type,</option>
                  <option>Roof repair (leak or damage)</option>
                  <option>Full roof replacement</option>
                  <option>New roof installation</option>
                  <option>Roof inspection only</option>
                  <option>Not sure, need inspection first</option>
                </select>
                <div class="form-error-msg" id="q_job_err" role="alert">Please select a job type.</div>
              </div>

              <div class="col-sm-6">
                <label class="form-label" for="q_rooftype">Roof type <span aria-label="required" style="color:#DC2626">*</span></label>
                <select class="form-select" id="q_rooftype" name="q_rooftype" required>
                  <option value="">— Select roof type,</option>
                  <option>Zinc / corrugated iron sheets</option>
                  <option>Concrete / clay tiles</option>
                  <option>Flat / low-pitch concrete</option>
                  <option>Standing seam metal</option>
                  <option>Asphalt shingles</option>
                  <option>Not sure</option>
                </select>
                <div class="form-error-msg" id="q_rooftype_err" role="alert">Please select roof type.</div>
              </div>

              <div class="col-12">
                <label class="form-label" for="q_urgency">How urgent? <span aria-label="required" style="color:#DC2626">*</span></label>
                <select class="form-select" id="q_urgency" name="q_urgency" required>
                  <option value="">— Select urgency,</option>
                  <option>Today or tomorrow, urgent</option>
                  <option>This week</option>
                  <option>This month</option>
                  <option>Planning, not urgent yet</option>
                </select>
                <div class="form-error-msg" id="q_urgency_err" role="alert">Please select urgency.</div>
              </div>

              <div class="col-12">
                <label class="form-label" for="q_notes">Additional notes <span style="font-weight:400;color:var(--text-3)">(optional)</span></label>
                <textarea class="form-control" id="q_notes" name="q_notes"
                  placeholder="Describe the issue, roof size, building type, or anything helpful…"></textarea>
              </div>

              <div class="col-12">
                <button type="submit" class="btn btn-wa form-submit-btn btn-lg">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.940 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                  Send quote request
                </button>
                <p class="form-privacy">
                  <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="vertical-align:-1px;opacity:.6"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
                  Your details are only used to prepare and send your quote. Not shared.
                </p>
              </div>
            </div>
          </form>
        </div>

        <!-- Pricing hint -->
        <div style="margin-top:1.5rem;padding:1.25rem 1.5rem;background:var(--bg-3);border-radius:var(--radius);border-left:3px solid var(--green);">
          <p style="font-size:.85rem;color:var(--text-3);margin:0;">
            <strong style="color:var(--text);">About pricing:</strong> <?= s(PRICING_HINT) ?>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php /* ── FAQ ────────────────────────────────────────────── */ ?>
<section class="section-py" id="faq" aria-labelledby="faq-heading">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="text-center mb-5">
          <span class="label-tag">Common questions</span>
          <h2 id="faq-heading">Straight answers</h2>
        </div>
        <?php
        $faqs = [
          [
            'q' => 'How much does a roof repair or replacement cost?',
            'a' => PRICING_HINT,
          ],
          [
            'q' => 'How long does a typical job take?',
            'a' => 'Leak repairs: same day to 2 days depending on complexity. Full replacements: typically 3–7 days for a standard residential roof. We give a realistic timeline in the written quote before work begins.',
          ],
          [
            'q' => 'What warranty do you offer?',
            'a' => WARRANTY_TEXT . ' Warranty documents are signed and issued on completion of work.',
          ],
          [
            'q' => 'What roofing materials do you use?',
            'a' => 'We use quality-graded zinc sheets, concrete tiles, standing seam panels, and compatible ridge and gutter systems. We can advise on the best option for your building type and budget during inspection.',
          ],
          [
            'q' => 'Do you serve my area?',
            'a' => 'We currently cover: ' . implode(', ', $SERVICE_AREAS) . '. If your area isn\'t listed, message us on WhatsApp, we may still be able to help.',
          ],
          [
            'q' => 'Do I pay before you start?',
            'a' => 'A deposit is required before materials are purchased, but only after you\'ve approved the written quote. We don\'t collect money before sending you a detailed scope of work.',
          ],
        ];
        foreach ($faqs as $i => $faq):
          $id = 'faq_body_' . $i;
        ?>
        <div class="faq-item reveal">
          <button class="faq-btn" type="button" aria-expanded="false" aria-controls="<?= $id ?>">
            <?= s($faq['q']) ?>
            <span class="faq-icon" aria-hidden="true">
              <svg width="10" height="10" viewBox="0 0 10 10" fill="currentColor"><path d="M5 1v8M1 5h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            </span>
          </button>
          <div class="faq-body" id="<?= $id ?>" role="region">
            <div class="faq-body-inner"><?= s($faq['a']) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php /* ── Map (optional) ──────────────────────────────── */ ?>
<?php if (ENABLE_MAP && MAP_IFRAME): ?>
<section class="section-py-sm bg-alt" aria-label="Service area map">
  <div class="container">
    <h3 class="mb-3" style="font-family:var(--font-head);font-size:1.3rem;">Our service area</h3>
    <div class="map-wrap"><?= MAP_IFRAME ?></div>
  </div>
</section>
<?php endif; ?>

<?php /* ── Final CTA band ──────────────────────────────── */ ?>
<section class="cta-band" aria-labelledby="cta-heading">
  <div class="container">
    <span class="label-tag" style="background:rgba(255,255,255,.1);color:rgba(255,255,255,.7);">Ready to fix your roof?</span>
    <h2 id="cta-heading">Contact us today</h2>
    <p>Free inspection. Written quote before any work. <?= s(WORKING_HOURS) ?>.</p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="<?= wa_link() ?>" class="btn btn-wa btn-lg" target="_blank" rel="noopener">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.940 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        Chat on WhatsApp
      </a>
      <a href="tel:<?= s(BIZ_PHONE) ?>" class="btn btn-call btn-lg">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
        Call <?= s(BIZ_PHONE_DISPLAY) ?>
      </a>
    </div>
  </div>
</section>

<?php /* ── Footer ───────────────────────────────────────── */ ?>
<footer class="site-footer" role="contentinfo">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-4">
        <a href="#top" class="nav-logo footer-logo mb-3 d-inline-flex">
          <span class="nav-logo-mark" style="background:#fff;color:#111" aria-hidden="true">PR</span>
          <?= s(BIZ_NAME) ?>
        </a>
        <p class="footer-meta mt-2"><?= s(BIZ_TAGLINE) ?></p>
        <p class="footer-meta mt-2"><?= s(WORKING_HOURS) ?></p>
        <div class="d-flex gap-2 mt-3">
          <a href="<?= wa_link() ?>" class="btn btn-wa btn-sm" target="_blank" rel="noopener">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.940 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            WhatsApp
          </a>
          <a href="tel:<?= s(BIZ_PHONE) ?>" class="btn btn-call btn-sm">Call us</a>
        </div>
      </div>

      <div class="col-6 col-lg-2 offset-lg-1">
        <div class="footer-head">Services</div>
        <ul class="footer-links">
          <?php foreach ($SERVICES as $svc): ?>
          <li><a href="#services"><?= s($svc['title']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="col-6 col-lg-2">
        <div class="footer-head">We serve</div>
        <ul class="footer-links">
          <?php foreach (array_slice($SERVICE_AREAS, 0, 8) as $area): ?>
          <li><a href="#quote"><?= s($area) ?></a></li>
          <?php endforeach; ?>
          <?php if (count($SERVICE_AREAS) > 8): ?>
          <li style="color:rgba(255,255,255,.35);font-size:.82rem;">+ <?= count($SERVICE_AREAS) - 8 ?> more areas</li>
          <?php endif; ?>
        </ul>
      </div>

      <div class="col-lg-3">
        <div class="footer-head">Contact</div>
        <p class="footer-meta">
          <a href="tel:<?= s(BIZ_PHONE) ?>" style="color:rgba(255,255,255,.6)"><?= s(BIZ_PHONE_DISPLAY) ?></a><br>
          <a href="mailto:<?= s(BIZ_EMAIL) ?>" style="color:rgba(255,255,255,.6)"><?= s(BIZ_EMAIL) ?></a>
        </p>
        <div class="footer-head mt-3" style="margin-top:1rem!important">Quick links</div>
        <ul class="footer-links">
          <li><a href="#services">Services</a></li>
          <li><a href="#gallery">Gallery</a></li>
          <li><a href="#quote">Get a quote</a></li>
          <li><a href="#faq">FAQ</a></li>
        </ul>
      </div>
    </div>

    <hr class="footer-hr">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 footer-bottom">
      <p>&copy; <?= date('Y') ?> <?= s(BIZ_NAME) ?>. All rights reserved.</p>
      <p>Your details are used only to contact you about your roofing enquiry. Not shared or sold.</p>
    </div>
  </div>
</footer>

<?php /* ── Mobile sticky CTA bar ───────────────────────── */ ?>
<?php if (ENABLE_FLOATING_CTA): ?>
<div class="mobile-cta-bar d-lg-none" role="complementary" aria-label="Quick contact">
  <a href="<?= wa_link() ?>" class="btn btn-wa" target="_blank" rel="noopener">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.940 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
    WhatsApp
  </a>
  <a href="tel:<?= s(BIZ_PHONE) ?>" class="btn btn-call">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
    Call us
  </a>
</div>
<?php endif; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
<!-- Custom JS -->
<script src="assets/js/main.js" defer></script>

</body>
</html>
