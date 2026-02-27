<?php
require_once __DIR__ . '/config/config.php';

// Shared icon helpers used by nav.php and footer.php
function _wa_icon(int $size = 16): string {
    return '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.940 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>';
}
function _call_icon(int $size = 16): string {
    return '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>';
}
$base_path = '';
$page_title = BIZ_NAME . ' — ' . BIZ_TAGLINE;

// No-JS form fallback
$form_success = false; $form_wa_link = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['q_name'])) {
    if (trim($_POST['website_verify'] ?? '') === '') {
        $form_success = true;
        $form_wa_link = wa_link_from_form([
            'name'        => htmlspecialchars(trim($_POST['q_name']         ?? ''), ENT_QUOTES, 'UTF-8'),
            'phone'       => htmlspecialchars(trim($_POST['q_phone']        ?? ''), ENT_QUOTES, 'UTF-8'),
            'location'    => htmlspecialchars(trim($_POST['q_location']     ?? ''), ENT_QUOTES, 'UTF-8'),
            'cust_type'   => htmlspecialchars(trim($_POST['q_cust_type']    ?? ''), ENT_QUOTES, 'UTF-8'),
            'power_setup' => htmlspecialchars(trim($_POST['q_power_setup']  ?? ''), ENT_QUOTES, 'UTF-8'),
            'timeline'    => htmlspecialchars(trim($_POST['q_timeline']     ?? ''), ENT_QUOTES, 'UTF-8'),
            'budget'      => htmlspecialchars(trim($_POST['q_budget']       ?? ''), ENT_QUOTES, 'UTF-8'),
            'survey_date' => htmlspecialchars(trim($_POST['q_survey_date']  ?? ''), ENT_QUOTES, 'UTF-8'),
            'notes'       => htmlspecialchars(trim($_POST['q_notes']        ?? ''), ENT_QUOTES, 'UTF-8'),
        ]);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include __DIR__ . '/includes/head.php'; ?>
  <!-- JS site config (passed to main.js) -->
  <script>
    var SITE_CFG = {
      waNumber:    '<?= s(WA_NUMBER) ?>',
      bizName:     '<?= s(BIZ_NAME) ?>',
      scrollReveal: <?= ENABLE_SCROLL_REVEAL ? 'true' : 'false' ?>,
    };
  </script>
</head>
<body>

<?php /* ── Demo Banner ─────────────────────────────────── */ ?>
<?php if (ADMIN_DEMO_MODE): ?>
<div class="demo-banner" role="banner"><?= DEMO_BANNER_TEXT ?></div>
<?php endif; ?>

<?php /* ── Top bar ─────────────────────────────────────── */ ?>
<div class="top-bar d-none d-md-block">
  <div class="container d-flex justify-content-between align-items-center">
    <div>
      <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="vertical-align:-1px;opacity:.55;margin-right:4px"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
      Serving <?= s(PRIMARY_CITY) ?> &amp; surrounds
      <span class="sep">|</span>
      <?= s(WORKING_HOURS_SHORT) ?>
    </div>
    <div>
      <a href="tel:<?= s(BIZ_PHONE) ?>" style="margin-right:.9rem;"><?= _call_icon(12) ?>&nbsp;<?= s(BIZ_PHONE_DISPLAY) ?></a>
      <a href="<?= wa_link() ?>" target="_blank" rel="noopener"><?= _wa_icon(12) ?>&nbsp;WhatsApp</a>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/nav.php'; ?>

<?php /* ── HERO ─────────────────────────────────────────── */ ?>
<section class="hero" id="top" aria-labelledby="hero-heading">
  <div class="container">
    <div class="row align-items-center gy-5">
      <div class="col-lg-6">
        <div class="hero-eyebrow">
          <span class="hero-eyebrow-dot" aria-hidden="true"></span>
          <?= s(PRIMARY_CITY) ?> &nbsp;·&nbsp; <?= s(WORKING_HOURS_SHORT) ?>
        </div>
        <h1 id="hero-heading">
          Reliable solar power for<br><em>homes &amp; businesses</em>
        </h1>
        <p class="section-intro mt-3">
          Every system starts with a proper load assessment.
          We size to your actual usage — not a standard package that may leave you short.
        </p>
        <ul class="hero-bullets" aria-label="Key guarantees">
          <?php foreach ($TRUST_BULLETS as $b): ?>
          <li>
            <span class="bullet-icon" aria-hidden="true">✓</span>
            <?= s($b) ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <div class="hero-actions">
          <a href="<?= wa_link() ?>" class="btn btn-wa btn-lg" target="_blank" rel="noopener">
            <?= _wa_icon(18) ?> Chat on WhatsApp
          </a>
          <a href="#quote" class="btn btn-dark">Get a Quote</a>
          <a href="#quote" class="btn btn-outline" style="font-size:.82rem;padding:.5rem 1rem;">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Book Site Survey
          </a>
        </div>
        <div class="hero-meta">
          <?= _wa_icon(12) ?>
          <span>We typically reply within 30 minutes during working hours.</span>
          <span class="hero-meta-dot" aria-hidden="true"></span>
          <span>Free site survey, <?= s(PRIMARY_CITY) ?> &amp; surrounds</span>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="hero-img-wrap" id="heroImgWrap">
          <img src="assets/img/hero-solar.png"
               alt="Solar panels installed on a home rooftop with inverter system"
               width="560" height="420" loading="eager">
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
      <div class="col-6 col-lg-3 reveal reveal-delay-<?= min($i,3) ?>">
        <div class="trust-item">
          <div class="trust-value"><?= s($pp['value']) ?></div>
          <div class="trust-label"><?= s($pp['label']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php /* ── Packages ─────────────────────────────────────── */ ?>
<section class="section-py" id="packages" aria-labelledby="pkg-heading">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-8">
        <span class="label-tag label-tag-amber">
          <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
          Common packages
        </span>
        <h2 id="pkg-heading">Find the right starting point</h2>
        <p class="section-intro mt-2">
          These are common configurations. Your actual quote depends on a load assessment.
          Prices are ranges — exact cost is quoted after we understand your needs.
        </p>
      </div>
    </div>
    <div class="row gy-4 align-items-stretch">
      <?php foreach ($PACKAGES as $i => $pkg): ?>
      <div class="col-lg-4 reveal reveal-delay-<?= $i ?>">
        <div class="package-card <?= $pkg['recommended'] ? 'recommended' : '' ?>" style="height:100%;">
          <?php if ($pkg['recommended']): ?>
          <div class="package-badge">Most popular</div>
          <?php endif; ?>
          <div class="package-name"><?= s($pkg['name']) ?></div>
          <p class="package-best-for"><?= s($pkg['best_for']) ?></p>
          <div class="package-price"><?= s($pkg['price_range_text']) ?></div>
          <p class="package-price-note">Range — final quote after load assessment</p>
          <ul class="package-includes">
            <?php foreach ($pkg['includes'] as $inc): ?>
            <li>
              <span class="check-icon" aria-hidden="true">✓</span>
              <?= s($inc) ?>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php if (!empty($pkg['excludes'])): ?>
          <div class="package-excludes">
            <strong>Note:</strong> <?= s($pkg['excludes']) ?>
          </div>
          <?php endif; ?>
          <a href="<?= wa_link('Hi SunPower — I\'m interested in the ' . $pkg['name'] . ' package. Can you help?') ?>"
             class="btn <?= $pkg['recommended'] ? 'btn-amber' : 'btn-outline-green' ?> w-100"
             target="_blank" rel="noopener">
            <?= _wa_icon(14) ?> <?= s($pkg['cta_text']) ?>
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <p class="package-disclaimer">Final quote depends on a site load assessment. We do not install oversized or undersized systems.</p>
  </div>
</section>

<?php /* ── Equipment brands ─────────────────────────────── */ ?>
<div class="brands-strip">
  <div class="container">
    <div class="row gy-3 align-items-start">
      <?php foreach ($EQUIPMENT_BRANDS as $cat => $brands): ?>
      <div class="col-12 col-md-4">
        <div class="brand-group-title"><?= s($cat) ?></div>
        <div>
          <?php foreach ($brands as $b): ?>
          <span class="brand-pill">
            <svg width="8" height="8" viewBox="0 0 8 8" fill="var(--green)" aria-hidden="true"><circle cx="4" cy="4" r="4"/></svg>
            <?= s($b) ?>
          </span>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php /* ── Services ─────────────────────────────────────── */ ?>
<section class="section-py bg-alt" id="services" aria-labelledby="svc-heading">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7">
        <span class="label-tag">What we do</span>
        <h2 id="svc-heading">Services</h2>
        <p class="section-intro mt-2">
          We work on all common inverter and solar brands. New installs, upgrades, servicing, and faults.
        </p>
      </div>
    </div>
    <div class="row gy-4">
      <?php foreach ($SERVICES as $i => $svc): ?>
      <div class="col-sm-6 col-lg-3 reveal reveal-delay-<?= $i % 4 ?>">
        <div class="service-card">
          <div class="service-icon" aria-hidden="true">
            <?= service_icon($svc['icon_key']) ?>
          </div>
          <h3><?= s($svc['title']) ?></h3>
          <p><?= s($svc['short_desc']) ?></p>
          <a href="<?= wa_link('Hi SunPower — I need help with: ' . $svc['title']) ?>"
             class="service-link" target="_blank" rel="noopener">
            <?= s($svc['cta']) ?>
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php /* ── Warranty section ─────────────────────────────── */ ?>
<section class="section-py-sm" aria-label="Warranty and after-sales">
  <div class="container">
    <div class="row gy-3 align-items-center">
      <div class="col-lg-6 reveal">
        <span class="label-tag">Warranty</span>
        <h3 style="font-size:1.35rem;margin-bottom:.75rem;">What we stand behind</h3>
        <p style="color:var(--text-3);font-size:.9rem;line-height:1.75;"><?= s(WARRANTY_TEXT) ?></p>
      </div>
      <div class="col-lg-6 reveal reveal-delay-1">
        <span class="label-tag label-tag-amber">After-sales</span>
        <h3 style="font-size:1.35rem;margin-bottom:.75rem;">We don't disappear after install</h3>
        <p style="color:var(--text-3);font-size:.9rem;line-height:1.75;"><?= s(AFTER_SALES_TEXT) ?></p>
      </div>
    </div>
  </div>
</section>

<?php /* ── Process ──────────────────────────────────────── */ ?>
<section class="section-py bg-alt" id="process" aria-labelledby="proc-heading">
  <div class="container">
    <div class="row align-items-start gy-5">
      <div class="col-lg-5 reveal">
        <span class="label-tag">How we work</span>
        <h2 id="proc-heading">What happens after you reach out</h2>
        <p class="section-intro mt-2">
          No vague timelines. No surprise costs. Here's the exact sequence — from first contact to a running system.
        </p>
        <a href="<?= wa_link() ?>" class="btn btn-wa mt-3" target="_blank" rel="noopener">
          <?= _wa_icon(16) ?> Start with WhatsApp
        </a>
      </div>
      <div class="col-lg-6 offset-lg-1 reveal reveal-delay-1">
        <?php
        $steps = [
            [
                'n' => '1',
                'title' => 'Load assessment',
                'body' => 'We visit your site (or collect details via WhatsApp for remote assessment). We catalogue every device you want the system to handle — wattages, hours of use, surge currents.',
            ],
            [
                'n' => '2',
                'title' => 'System design & written quote',
                'body' => 'We size the inverter, battery, and panels to your actual load. You receive a written quote with itemised components, labour, and timeline. Work begins only after your approval.',
            ],
            [
                'n' => '3',
                'title' => 'Installation',
                'body' => 'Our team installs, wires, and tests the full system. Commissioning is done in your presence. We explain how to use and monitor the system before we leave.',
            ],
            [
                'n' => '4',
                'title' => 'After-sales support',
                'body' => 'Your warranty starts from commissioning date. ' . AFTER_SALES_TEXT,
            ],
        ];
        foreach ($steps as $idx => $st):
        ?>
        <div class="process-line">
          <div class="process-num" aria-hidden="true"><?= $st['n'] ?></div>
          <div class="process-body">
            <h4><?= s($st['title']) ?></h4>
            <p><?= s($st['body']) ?></p>
          </div>
        </div>
        <?php if ($idx < count($steps) - 1): ?>
        <div class="process-connector" aria-hidden="true"></div>
        <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php /* ── Gallery ──────────────────────────────────────── */ ?>
<section class="section-py" id="gallery" aria-labelledby="gal-heading">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7">
        <span class="label-tag">Installation gallery</span>
        <h2 id="gal-heading">Work from the field</h2>
        <p class="section-intro mt-2">Click any image to view full size.</p>
      </div>
    </div>
    <div class="row g-3">
      <?php foreach ($GALLERY_IMAGES as $i => $gimg): ?>
      <div class="col-6 col-md-4 reveal reveal-delay-<?= min($i,4) ?>">
        <div class="gallery-item"
             tabindex="0" role="button"
             aria-label="View <?= s($gimg['caption']) ?>"
             data-src="<?= s($gimg['path']) ?>"
             data-caption="<?= s($gimg['caption']) ?>">
          <img src="<?= s($gimg['path']) ?>"
               alt="<?= s($gimg['caption']) ?>"
               loading="lazy">
          <div class="gallery-caption"><?= s($gimg['caption']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Gallery lightbox modal -->
<div class="modal fade" id="galleryModal" tabindex="-1" aria-label="Image viewer" aria-modal="true" role="dialog">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0">
      <div class="modal-header border-0 pb-0">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-1 pb-3 px-3">
        <img id="lightboxImg" src="" alt="" class="lightbox-img">
        <p id="lightboxCaption" class="modal-caption"></p>
      </div>
    </div>
  </div>
</div>

<?php /* ── Reviews ──────────────────────────────────────── */ ?>
<section class="section-py bg-alt" id="reviews" aria-labelledby="rev-heading">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7">
        <span class="label-tag">Customer reviews</span>
        <h2 id="rev-heading">What our customers say</h2>
        <p class="section-intro mt-2">Homeowners, business owners, and facility managers across <?= s(PRIMARY_CITY) ?>.</p>
      </div>
    </div>
    <div class="row gy-4">
      <?php foreach ($REVIEWS as $i => $rev): ?>
      <div class="col-md-6 col-lg-3 d-flex reveal reveal-delay-<?= $i % 4 ?>">
        <div class="review-card">
          <?= stars_svg($rev['rating']) ?>
          <p class="review-text">"<?= s($rev['text']) ?>"</p>
          <div class="d-flex align-items-center gap-2">
            <div class="reviewer-avatar" aria-hidden="true"><?= mb_strtoupper(mb_substr($rev['name'], 0, 1)) ?></div>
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

<?php /* ── Quote / Survey Form ──────────────────────────── */ ?>
<section class="section-py quote-section" id="quote" aria-labelledby="form-heading">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div class="text-center mb-5">
          <span class="label-tag">Free quote &amp; site survey</span>
          <h2 id="form-heading">Get a written solar quote</h2>
          <p class="section-intro mx-auto mt-2">
            Tell us about your setup and what you need to power.
            We'll get back with a proper sized estimate — no obligation.
          </p>
        </div>

        <div class="form-card">
          <!-- Success state -->
          <div class="form-success <?= $form_success ? 'visible' : '' ?>" id="formSuccess" aria-live="polite">
            <div class="success-icon" aria-hidden="true">✓</div>
            <h3 style="font-size:1.3rem;margin-bottom:.5rem;">Quote request received</h3>
            <p style="color:var(--text-3);font-size:.9rem;margin-bottom:1rem;">
              We'll review your details and follow up. To get started immediately, open WhatsApp with your details pre-filled:
            </p>
            <a href="<?= $form_success ? s($form_wa_link) : '#' ?>"
               id="successWaBtn" class="btn btn-wa btn-lg"
               target="_blank" rel="noopener">
              <?= _wa_icon(18) ?> Open WhatsApp with my details
            </a>
            <div class="next-steps mt-3">
              <strong style="font-size:.85rem;color:var(--text);display:block;margin-bottom:.4rem;">What happens next:</strong>
              <ul style="list-style:none;padding:0;margin:0;">
                <li>We review your details and call or WhatsApp within a few hours</li>
                <li>We schedule a free site survey at a time that works for you</li>
                <li>You receive a written quote before any work begins</li>
              </ul>
            </div>
          </div>

          <!-- Form -->
          <form id="quoteForm" method="POST"
                action="handlers/quote_submit.php"
                novalidate aria-label="Quote and site survey request"
                <?= $form_success ? 'style="display:none"' : '' ?>>

            <!-- Honeypot -->
            <div class="honeypot" aria-hidden="true">
              <label for="website_verify">Leave blank</label>
              <input type="text" id="website_verify" name="website_verify" tabindex="-1" autocomplete="off">
            </div>

            <div class="row g-3">
              <!-- Name -->
              <div class="col-sm-6">
                <label class="form-label" for="q_name">Full name <span style="color:#DC2626" aria-label="required">*</span></label>
                <input type="text" class="form-control" id="q_name" name="q_name"
                       autocomplete="name" required placeholder="Your full name">
                <div class="form-error" id="q_name_err" role="alert">Name is required.</div>
              </div>

              <!-- Phone -->
              <div class="col-sm-6">
                <label class="form-label" for="q_phone">Phone / WhatsApp <span style="color:#DC2626" aria-label="required">*</span></label>
                <input type="tel" class="form-control" id="q_phone" name="q_phone"
                       autocomplete="tel" required placeholder="08xx xxx xxxx">
                <div class="form-error" id="q_phone_err" role="alert">Enter a valid phone number.</div>
              </div>

              <!-- Location -->
              <div class="col-sm-6">
                <label class="form-label" for="q_location">Your area <span style="color:#DC2626" aria-label="required">*</span></label>
                <select class="form-select" id="q_location" name="q_location" required>
                  <option value="">— Select area —</option>
                  <?php foreach ($SERVICE_AREAS as $area): ?>
                  <option><?= s($area) ?></option>
                  <?php endforeach; ?>
                  <option value="Other">Other (specify in notes)</option>
                </select>
                <div class="form-error" id="q_location_err" role="alert">Please select your area.</div>
              </div>

              <!-- Customer type -->
              <div class="col-sm-6">
                <label class="form-label" for="q_cust_type">I am a <span style="color:#DC2626" aria-label="required">*</span></label>
                <select class="form-select" id="q_cust_type" name="q_cust_type" required>
                  <option value="">— Select —</option>
                  <option>Homeowner</option>
                  <option>Tenant</option>
                  <option>Shop owner</option>
                  <option>Office manager</option>
                  <option>Clinic / medical facility</option>
                  <option>Facility manager</option>
                  <option>Other</option>
                </select>
                <div class="form-error" id="q_cust_type_err" role="alert">Please select customer type.</div>
              </div>

              <!-- Current setup -->
              <div class="col-12">
                <label class="form-label" for="q_power_setup">Current power setup <span style="color:#DC2626" aria-label="required">*</span></label>
                <select class="form-select" id="q_power_setup" name="q_power_setup" required>
                  <option value="">— What do you currently use? —</option>
                  <option>PHCN / grid only (no backup)</option>
                  <option>Generator only</option>
                  <option>PHCN + generator</option>
                  <option>Existing inverter + battery (no solar)</option>
                  <option>Existing solar system (needs upgrade or repair)</option>
                  <option>New building — no power setup yet</option>
                </select>
                <div class="form-error" id="q_power_setup_err" role="alert">Please select your current setup.</div>
              </div>

              <!-- What to power -->
              <div class="col-12">
                <fieldset>
                  <legend class="form-label">What do you want the system to power?</legend>
                  <div class="form-check-group">
                    <?php
                    $power_items = ['Lights', 'Ceiling fans', 'TV', 'Fridge', 'Freezer', 'Air conditioner (AC)', 'Desktop / laptop computers', 'Water pump', 'CCTV / security', 'Other'];
                    foreach ($power_items as $pitem):
                        $id = 'cb_' . preg_replace('/[^a-z]/', '_', strtolower($pitem));
                        $id = ($pitem === 'Air conditioner (AC)') ? 'cb_ac' : $id;
                    ?>
                    <div class="form-check-pill">
                      <input type="checkbox" id="<?= $id ?>" name="q_to_power[]" value="<?= s($pitem) ?>">
                      <label for="<?= $id ?>"><?= s($pitem) ?></label>
                    </div>
                    <?php endforeach; ?>
                  </div>
                </fieldset>
              </div>

              <!-- AC count (conditional) -->
              <div class="col-sm-6" id="acCountField" style="display:none;">
                <label class="form-label" for="q_ac_count">How many AC units?</label>
                <select class="form-select" id="q_ac_count" name="q_ac_count">
                  <option value="">— Select —</option>
                  <option>1</option><option>2</option><option>3</option>
                  <option>4</option><option>5+</option>
                </select>
              </div>

              <!-- Budget -->
              <div class="col-sm-6">
                <label class="form-label" for="q_budget">Budget range</label>
                <select class="form-select" id="q_budget" name="q_budget">
                  <option value="">— Select range (optional) —</option>
                  <option>Under ₦500,000</option>
                  <option>₦500,000 – ₦1,000,000</option>
                  <option>₦1,000,000 – ₦2,000,000</option>
                  <option>₦2,000,000 – ₦5,000,000</option>
                  <option>Above ₦5,000,000</option>
                  <option>Not sure yet</option>
                </select>
              </div>

              <!-- Timeline -->
              <div class="col-sm-6">
                <label class="form-label" for="q_timeline">When do you need this? <span style="color:#DC2626" aria-label="required">*</span></label>
                <select class="form-select" id="q_timeline" name="q_timeline" required>
                  <option value="">— Select timeline —</option>
                  <option>As soon as possible</option>
                  <option>This week</option>
                  <option>This month</option>
                  <option>Planning — not urgent yet</option>
                </select>
                <div class="form-error" id="q_timeline_err" role="alert">Please select a timeline.</div>
              </div>

              <!-- Survey date -->
              <div class="col-sm-6">
                <label class="form-label" for="q_survey_date">Preferred survey date <span style="font-weight:400;color:var(--text-3)">(optional)</span></label>
                <input type="date" class="form-control" id="q_survey_date" name="q_survey_date"
                       min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
              </div>

              <!-- Notes -->
              <div class="col-12">
                <label class="form-label" for="q_notes">Anything else we should know <span style="font-weight:400;color:var(--text-3)">(optional)</span></label>
                <textarea class="form-control" id="q_notes" name="q_notes"
                          placeholder="Roof type, generator size, specific concerns, or anything helpful…"></textarea>
              </div>

              <!-- Submit -->
              <div class="col-12">
                <button type="submit" class="btn btn-wa w-100 btn-lg">
                  <?= _wa_icon(18) ?> Send quote request
                </button>
                <p class="form-privacy mt-2">
                  <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="vertical-align:-1px;opacity:.5"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
                  Your details are used only to prepare and follow up on your solar quote. Never shared.
                </p>
              </div>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
</section>

<?php /* ── Checklist CTA ─────────────────────────────────── */ ?>
<?php if (ENABLE_CHECKLIST): ?>
<section class="section-py-sm" aria-label="Planning checklist">
  <div class="container">
    <div class="checklist-strip reveal">
      <div class="row align-items-center gy-3">
        <div class="col-lg-8">
          <span style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:var(--amber);margin-bottom:.5rem;display:block;">Free resource</span>
          <h3><?= s(CHECKLIST_TITLE) ?></h3>
          <p>Before your site survey, use this checklist to prepare your load list and key details. Your installer will size your system more accurately if you bring these answers.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
          <a href="checklist.php" class="btn btn-amber btn-lg">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
            View Checklist
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php /* ── FAQ ────────────────────────────────────────────── */ ?>
<section class="section-py bg-alt" id="faq" aria-labelledby="faq-heading">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="text-center mb-5">
          <span class="label-tag">Common questions</span>
          <h2 id="faq-heading">Straightforward answers</h2>
        </div>
        <?php
        $faqs = [
            [
                'q' => 'Why does load assessment matter before buying?',
                'a' => 'Most complaints about solar systems in Nigeria come from wrong sizing. An undersized system runs flat by evening. An oversized one wastes your money. We assess your actual devices, wattages, and usage hours before recommending anything.',
            ],
            [
                'q' => 'What warranty comes with installation?',
                'a' => WARRANTY_TEXT,
            ],
            [
                'q' => 'How long do lithium batteries last?',
                'a' => 'Quality lithium iron phosphate (LiFePO4) batteries are rated for 2,000–6,000 charge cycles depending on brand and usage. At one full cycle per day that\'s 5–15+ years. Avoiding deep discharge and keeping them from extreme heat extends lifespan significantly.',
            ],
            [
                'q' => 'How long does installation take?',
                'a' => 'A standard home system takes 1–2 days. Larger commercial systems or those requiring significant electrical rewiring take 3–5 days. We give a realistic timeline in the written quote before we start.',
            ],
            [
                'q' => 'How does payment work?',
                'a' => 'We typically take a deposit before materials are procured and the balance on or before commissioning. Payment terms are stated clearly in the written quote. We do not begin procurement before you approve the scope in writing.',
            ],
            [
                'q' => 'Do you cover my area?',
                'a' => 'We currently serve: ' . implode(', ', $SERVICE_AREAS) . '. If your area isn\'t listed, message us — we may be able to arrange a visit.',
            ],
            [
                'q' => 'What happens if something goes wrong after installation?',
                'a' => AFTER_SALES_TEXT . ' For faults outside warranty, we still respond and quote a repair. We service systems we didn\'t install too.',
            ],
        ];
        foreach ($faqs as $i => $faq):
            $fid = 'faq_bd_' . $i;
        ?>
        <div class="faq-item reveal">
          <button class="faq-btn" type="button" aria-expanded="false" aria-controls="<?= $fid ?>">
            <?= s($faq['q']) ?>
            <span class="faq-icon" aria-hidden="true">
              <svg width="10" height="10" viewBox="0 0 10 10" fill="currentColor"><path d="M5 1v8M1 5h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            </span>
          </button>
          <div class="faq-body" id="<?= $fid ?>" role="region">
            <div class="faq-body-inner"><?= s($faq['a']) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php if (ENABLE_MAP && MAP_IFRAME): ?>
<section class="section-py-sm" aria-label="Service area map">
  <div class="container">
    <h3 class="mb-3" style="font-family:var(--font-head);font-size:1.2rem;">Our service area</h3>
    <div style="border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow);">
      <?= MAP_IFRAME ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php /* ── Final CTA ─────────────────────────────────────── */ ?>
<section class="cta-band" aria-labelledby="cta-heading">
  <div class="container">
    <span class="label-tag" style="background:rgba(255,255,255,.12);color:rgba(255,255,255,.7);">Ready to start?</span>
    <h2 id="cta-heading">Get a solar quote today</h2>
    <p>Free site survey. Written quote before any work. <?= s(WORKING_HOURS) ?>.</p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="<?= wa_link() ?>" class="btn btn-wa btn-lg" target="_blank" rel="noopener">
        <?= _wa_icon(18) ?> Chat on WhatsApp
      </a>
      <a href="tel:<?= s(BIZ_PHONE) ?>" class="btn btn-amber btn-lg">
        <?= _call_icon(18) ?> Call <?= s(BIZ_PHONE_DISPLAY) ?>
      </a>
      <a href="#quote" class="btn btn-outline" style="color:rgba(255,255,255,.8)!important;border-color:rgba(255,255,255,.3)!important;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        Book Site Survey
      </a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Main JS -->
<script src="assets/js/main.js"></script>

</body>
</html>
