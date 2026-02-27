<?php
require_once __DIR__ . '/config/config.php';

$base_path  = '';
$page_title = BIZ_NAME . ' — ' . BIZ_TAGLINE;

// No-JS fallback for form
$form_success = false;
$form_wa_link = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['q_name'])) {
    if (trim($_POST['website_verify'] ?? '') === '') {
        $form_success = true;
        $form_wa_link = wa_link_from_form([
            'name'        => htmlspecialchars(trim($_POST['q_name']         ?? ''), ENT_QUOTES, 'UTF-8'),
            'phone'       => htmlspecialchars(trim($_POST['q_phone']        ?? ''), ENT_QUOTES, 'UTF-8'),
            'location'    => htmlspecialchars(trim($_POST['q_location']     ?? ''), ENT_QUOTES, 'UTF-8'),
            'prop_type'   => htmlspecialchars(trim($_POST['q_prop_type']    ?? ''), ENT_QUOTES, 'UTF-8'),
            'purpose'     => htmlspecialchars(trim($_POST['q_purpose']      ?? ''), ENT_QUOTES, 'UTF-8'),
            'water_status'=> htmlspecialchars(trim($_POST['q_water_status'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'access'      => htmlspecialchars(trim($_POST['q_access']       ?? ''), ENT_QUOTES, 'UTF-8'),
            'timeline'    => htmlspecialchars(trim($_POST['q_timeline']     ?? ''), ENT_QUOTES, 'UTF-8'),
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
  <script>
    var SITE_CFG = {
      waNumber:    '<?= s(WA_NUMBER) ?>',
      bizName:     '<?= s(BIZ_NAME) ?>',
      scrollReveal: <?= ENABLE_SCROLL_REVEAL ? 'true' : 'false' ?>,
    };
  </script>
</head>
<body>

<?php if (ADMIN_DEMO_MODE): ?>
<div class="demo-banner" role="banner"><?= DEMO_BANNER_TEXT ?></div>
<?php endif; ?>

<!-- Top bar -->
<div class="top-bar d-none d-md-block">
  <div class="container d-flex justify-content-between align-items-center">
    <div>
      <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="vertical-align:-1px;opacity:.5;margin-right:4px"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
      Serving <?= s(PRIMARY_CITY) ?> &amp; surrounds
      <span class="sep">|</span>
      <?= s(WORKING_HOURS_SHORT) ?>
    </div>
    <div>
      <a href="tel:<?= s(BIZ_PHONE) ?>" style="margin-right:.9rem"><?= _call_icon(11) ?>&nbsp;<?= s(BIZ_PHONE_DISPLAY) ?></a>
      <a href="<?= wa_link() ?>" target="_blank" rel="noopener"><?= _wa_icon(11) ?>&nbsp;WhatsApp</a>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/nav.php'; ?>

<!-- ═══════════════════════════════════════════════════════ -->
<!-- HERO                                                    -->
<!-- ═══════════════════════════════════════════════════════ -->
<section class="hero" id="top" aria-labelledby="hero-heading">
  <div class="container">
    <div class="row align-items-center gy-5">
      <div class="col-lg-6">
        <div class="hero-eyebrow">
          <span class="hero-eyebrow-dot" aria-hidden="true"></span>
          <?= s(PRIMARY_CITY) ?> &nbsp;·&nbsp; <?= s(WORKING_HOURS_SHORT) ?>
        </div>
        <h1 id="hero-heading">
          Borehole drilling with<br><em>clear scope</em> and proper testing
        </h1>
        <p class="section-intro mt-3">
          Site survey before mobilisation. Full casing and gravel pack.
          Test pumping on every borehole. Written handover document.
        </p>
        <ul class="hero-bullets" aria-label="Key guarantees">
          <?php foreach ($TRUST_BULLETS as $b): ?>
          <li>
            <span class="bullet-icon" aria-hidden="true">✓</span>
            <?= s($b) ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <div class="hero-responsible-note" role="note">
          <strong>Note:</strong> <?= s(DRILLING_NOTES) ?>
        </div>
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
          <span>Reply usually within 30 minutes during working hours.</span>
          <span class="hero-meta-dot" aria-hidden="true"></span>
          <span>Free site survey, <?= s(PRIMARY_CITY) ?> &amp; surrounds</span>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="hero-img-wrap">
          <img src="assets/img/complete-1.png"
               alt="Borehole drilling rig on a residential site with drilling in progress"
               width="560" height="420" loading="eager">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════ -->
<!-- TRUST STRIP                                             -->
<!-- ═══════════════════════════════════════════════════════ -->
<section class="trust-strip" aria-label="Key statistics">
  <div class="container">
    <div class="row gy-3">
      <?php foreach ($PROOF_POINTS as $i => $pp): ?>
      <div class="col-6 col-lg-3 reveal reveal-delay-<?= min($i, 3) ?>">
        <div class="trust-item">
          <div class="trust-value"><?= s($pp['value']) ?></div>
          <div class="trust-label"><?= s($pp['label']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════ -->
<!-- SERVICES                                                -->
<!-- ═══════════════════════════════════════════════════════ -->
<section class="section-py" id="services" aria-labelledby="svc-heading">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7">
        <span class="label-tag">What we do</span>
        <h2 id="svc-heading">Services</h2>
        <p class="section-intro mt-2">
          New drilling, rehabilitation, pump work, and water storage. Each job quoted after a proper site assessment.
        </p>
      </div>
    </div>
    <div class="row gy-4">
      <?php foreach ($SERVICES as $i => $svc): ?>
      <div class="col-sm-6 col-lg-4 reveal reveal-delay-<?= $i % 3 ?>">
        <div class="service-card">
          <div class="service-icon" aria-hidden="true">
            <?= svc_icon($svc['icon_key']) ?>
          </div>
          <h3><?= s($svc['title']) ?></h3>
          <p><?= s($svc['short_desc']) ?></p>
          <a href="<?= wa_link('Hi ' . BIZ_NAME . ' — I need help with: ' . $svc['title']) ?>"
             class="service-link" target="_blank" rel="noopener">
            <?= s($svc['cta']) ?>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════ -->
<!-- PROCESS                                                 -->
<!-- ═══════════════════════════════════════════════════════ -->
<section class="section-py bg-alt" id="process" aria-labelledby="proc-heading">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7">
        <span class="label-tag label-tag-blue">How we work</span>
        <h2 id="proc-heading">The drilling process, step by step</h2>
        <p class="section-intro mt-2">
          Six defined stages. No shortcuts on casing, no skipping test pumping.
          You know what's happening at each stage before we move to the next.
        </p>
      </div>
    </div>
    <div class="process-grid">
      <?php foreach ($PROCESS_STEPS as $i => $step): ?>
      <div class="process-card reveal reveal-delay-<?= $i % 4 ?>">
        <div class="d-flex align-items-center gap-2 mb-2">
          <div class="process-num" aria-hidden="true"><?= $i + 1 ?></div>
          <div class="process-icon-wrap" aria-hidden="true"><?= proc_icon($step['icon']) ?></div>
        </div>
        <h4><?= s($step['title']) ?></h4>
        <p><?= s($step['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════ -->
<!-- SCOPE CLARITY                                           -->
<!-- ═══════════════════════════════════════════════════════ -->
<section class="section-py" id="scope" aria-labelledby="scope-heading">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7">
        <span class="label-tag">Scope clarity</span>
        <h2 id="scope-heading">What's included — and what isn't</h2>
        <p class="section-intro mt-2">
          Borehole projects sometimes go over budget because the scope wasn't clear at the start.
          We put everything in writing before we mobilise.
        </p>
      </div>
    </div>
    <div class="row gy-4">
      <!-- Included -->
      <div class="col-lg-4 reveal">
        <div class="scope-card scope-card-included">
          <div class="scope-head scope-head-green">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" style="margin-right:5px" aria-hidden="true"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
            Standard scope — included
          </div>
          <ul class="scope-list" aria-label="What is included">
            <?php foreach ($SCOPE_INCLUDED as $item): ?>
            <li>
              <span class="scope-icon-green" aria-hidden="true">●</span>
              <?= s($item) ?>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

      <!-- Variables -->
      <div class="col-lg-4 reveal reveal-delay-1">
        <div class="scope-card scope-card-variable">
          <div class="scope-head scope-head-amber">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" style="margin-right:5px" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
            What may change the quote
          </div>
          <ul class="scope-list" aria-label="Variables that may affect cost">
            <?php foreach ($SCOPE_VARIABLES as $item): ?>
            <li>
              <span class="scope-icon-amber" aria-hidden="true">▲</span>
              <?= s($item) ?>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

      <!-- Excluded -->
      <div class="col-lg-4 reveal reveal-delay-2">
        <div class="scope-card scope-card-excluded">
          <div class="scope-head scope-head-muted">
            Not included unless quoted separately
          </div>
          <ul class="scope-list" aria-label="What is not included unless specifically quoted">
            <?php foreach ($SCOPE_EXCLUDED as $item): ?>
            <li>
              <span class="scope-icon-muted" aria-hidden="true">○</span>
              <?= s($item) ?>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>

    <!-- CTA below scope -->
    <div class="text-center mt-5 reveal">
      <p style="color:var(--text-3);font-size:.9rem;margin-bottom:1.25rem;">
        Every job gets a written scope before mobilisation. No verbal agreements on cost.
      </p>
      <a href="#quote" class="btn btn-blue">Request written quote</a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════ -->
<!-- EQUIPMENT                                               -->
<!-- ═══════════════════════════════════════════════════════ -->
<section class="section-py-sm bg-alt" aria-labelledby="equip-heading">
  <div class="container">
    <div class="row gy-4 align-items-start">
      <div class="col-lg-5 reveal">
        <span class="label-tag label-tag-blue">Equipment</span>
        <h2 id="equip-heading">What we use on site</h2>
        <p class="section-intro mt-2">
          Professional-grade rig and materials on every job.
          No improvised casing, no skipping gravel pack to cut corners.
        </p>
        <a href="<?= wa_link('Hi ' . BIZ_NAME . ' — I have a question about equipment and site requirements.') ?>"
           class="btn btn-wa mt-3" target="_blank" rel="noopener">
          <?= _wa_icon(15) ?> Ask about your site
        </a>
      </div>
      <div class="col-lg-7 reveal reveal-delay-1">
        <ul class="equipment-list-grid">
          <?php foreach ($EQUIPMENT_LIST as $item): ?>
          <li>
            <span class="equipment-dot" aria-hidden="true">●</span>
            <?= s($item) ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php if (EQUIPMENT_NOTE): ?>
        <div class="equipment-note"><?= s(EQUIPMENT_NOTE) ?></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════ -->
<!-- GALLERY                                                 -->
<!-- ═══════════════════════════════════════════════════════ -->
<section class="section-py" id="gallery" aria-labelledby="gal-heading">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7">
        <span class="label-tag">Project gallery</span>
        <h2 id="gal-heading">From the field</h2>
        <p class="section-intro mt-2">Click any image to view larger.</p>
      </div>
    </div>
    <div class="row g-3">
      <?php foreach ($GALLERY_IMAGES as $i => $gimg): ?>
      <div class="col-6 col-md-3 reveal reveal-delay-<?= min($i, 4) ?>">
        <div class="gallery-item"
             tabindex="0" role="button"
             aria-label="View: <?= s($gimg['caption']) ?>"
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

<!-- Gallery lightbox -->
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

<!-- ═══════════════════════════════════════════════════════ -->
<!-- REVIEWS                                                 -->
<!-- ═══════════════════════════════════════════════════════ -->
<section class="section-py bg-alt" id="reviews" aria-labelledby="rev-heading">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7">
        <span class="label-tag">Customer reviews</span>
        <h2 id="rev-heading">What our customers say</h2>
        <p class="section-intro mt-2">Homeowners, property developers, and businesses across <?= s(PRIMARY_CITY) ?>.</p>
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

<!-- ═══════════════════════════════════════════════════════ -->
<!-- QUOTE FORM                                              -->
<!-- ═══════════════════════════════════════════════════════ -->
<section class="section-py quote-section" id="quote" aria-labelledby="form-heading">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div class="text-center mb-5">
          <span class="label-tag">Free site survey & quote</span>
          <h2 id="form-heading">Request a borehole quote</h2>
          <p class="section-intro mx-auto mt-2">
            Tell us about your site and requirements.
            We'll get back with next steps — no obligation.
          </p>
        </div>

        <div class="form-card">
          <!-- Success -->
          <div class="form-success <?= $form_success ? 'visible' : '' ?>" id="formSuccess" aria-live="polite">
            <div class="success-icon" aria-hidden="true">✓</div>
            <h3 style="font-size:1.3rem;margin-bottom:.5rem;">Quote request received</h3>
            <p style="color:var(--text-3);font-size:.9rem;margin-bottom:1.1rem;">
              We'll review your details and be in touch. To speed things up, open WhatsApp with your details already filled in:
            </p>
            <a href="<?= $form_success ? s($form_wa_link) : '#' ?>"
               id="successWaBtn" class="btn btn-wa btn-lg"
               target="_blank" rel="noopener">
              <?= _wa_icon(18) ?> Open WhatsApp with my details
            </a>
            <div class="next-steps mt-3">
              <strong style="font-size:.85rem;color:var(--text);display:block;margin-bottom:.4rem;">What happens next:</strong>
              <ul style="list-style:none;padding:0;margin:0;">
                <li>We review your details and call or message you to confirm</li>
                <li>We schedule a free site survey at a time that works</li>
                <li>You receive a written scope and quote before we mobilise</li>
              </ul>
            </div>
          </div>

          <!-- Form -->
          <form id="quoteForm" method="POST"
                action="handlers/quote_submit.php"
                novalidate aria-label="Borehole quote and site survey request"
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

              <!-- Property type -->
              <div class="col-sm-6">
                <label class="form-label" for="q_prop_type">Property type <span style="color:#DC2626" aria-label="required">*</span></label>
                <select class="form-select" id="q_prop_type" name="q_prop_type" required>
                  <option value="">— Select —</option>
                  <option>Detached home</option>
                  <option>Duplex / semi-detached</option>
                  <option>Apartment block</option>
                  <option>Commercial building</option>
                  <option>School / educational</option>
                  <option>Clinic / hospital</option>
                  <option>Hotel / hospitality</option>
                  <option>Farm / agricultural</option>
                  <option>Factory / industrial</option>
                  <option>Other</option>
                </select>
                <div class="form-error" id="q_prop_type_err" role="alert">Please select property type.</div>
              </div>

              <!-- Purpose -->
              <div class="col-sm-6">
                <label class="form-label" for="q_purpose">Purpose <span style="color:#DC2626" aria-label="required">*</span></label>
                <select class="form-select" id="q_purpose" name="q_purpose" required>
                  <option value="">— Select —</option>
                  <option>Domestic / household use</option>
                  <option>Commercial operations</option>
                  <option>Farm / irrigation</option>
                  <option>Construction water supply</option>
                  <option>Mixed use</option>
                  <option>Other</option>
                </select>
                <div class="form-error" id="q_purpose_err" role="alert">Please select a purpose.</div>
              </div>

              <!-- Current water situation -->
              <div class="col-sm-6">
                <label class="form-label" for="q_water_status">Current water situation <span style="color:#DC2626" aria-label="required">*</span></label>
                <select class="form-select" id="q_water_status" name="q_water_status" required>
                  <option value="">— Select —</option>
                  <option>No borehole — relying on tanker water</option>
                  <option>No borehole — well or hand pump only</option>
                  <option>Old borehole (not working or low yield)</option>
                  <option>Existing borehole — needs pump replacement</option>
                  <option>New property — no water source yet</option>
                  <option>Other</option>
                </select>
                <div class="form-error" id="q_water_status_err" role="alert">Please select your situation.</div>
              </div>

              <!-- Rig access -->
              <div class="col-sm-6">
                <label class="form-label" for="q_access">Rig access to site</label>
                <select class="form-select" id="q_access" name="q_access">
                  <option value="">— Select if known —</option>
                  <option>Easy — wide gate, clear path</option>
                  <option>Tight — narrow entry or obstacles</option>
                  <option>Unknown — needs site check</option>
                </select>
              </div>

              <!-- Plot size -->
              <div class="col-sm-6">
                <label class="form-label" for="q_plot_size">Approximate plot size <span style="font-weight:400;color:var(--text-3)">(optional)</span></label>
                <input type="text" class="form-control" id="q_plot_size" name="q_plot_size"
                       placeholder="e.g. 500sqm, half plot, full plot">
              </div>

              <!-- Extras -->
              <div class="col-12">
                <fieldset>
                  <legend class="form-label">Also needed? <span style="font-weight:400;color:var(--text-3)">(optional)</span></legend>
                  <div class="form-check-group">
                    <?php
                    $extras_opts = ['Pump supply & installation', 'Overhead tank setup', 'Ground-level storage tank', 'Water treatment / filtration', 'Electrical wiring for pump'];
                    foreach ($extras_opts as $opt):
                        $eid = 'ex_' . preg_replace('/[^a-z]/', '_', strtolower($opt));
                    ?>
                    <div class="form-check-pill">
                      <input type="checkbox" id="<?= $eid ?>" name="q_extras[]" value="<?= s($opt) ?>">
                      <label for="<?= $eid ?>"><?= s($opt) ?></label>
                    </div>
                    <?php endforeach; ?>
                  </div>
                </fieldset>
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
                          placeholder="Site notes, access concerns, area not in the list, existing equipment…"></textarea>
              </div>

              <!-- Submit -->
              <div class="col-12">
                <button type="submit" class="btn btn-wa w-100 btn-lg">
                  <?= _wa_icon(18) ?> Send quote request
                </button>
                <p class="form-privacy mt-2">
                  <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="vertical-align:-1px;opacity:.5"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
                  Your details are used only to prepare and follow up on your borehole quote. Never shared.
                </p>
              </div>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════ -->
<!-- CHECKLIST CTA                                           -->
<!-- ═══════════════════════════════════════════════════════ -->
<?php if (ENABLE_CHECKLIST): ?>
<section class="section-py-sm" aria-label="Site readiness checklist">
  <div class="container">
    <div class="checklist-strip reveal">
      <div class="row align-items-center gy-3">
        <div class="col-lg-8">
          <span style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:rgba(255,255,255,.45);margin-bottom:.5rem;display:block;">Free resource</span>
          <h3><?= s(CHECKLIST_TITLE) ?></h3>
          <p>Before the site survey, use this checklist to prepare access details, power information, and usage expectations. Your driller will give a more accurate quote if you bring these answers.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
          <a href="checklist.php" class="btn btn-wa btn-lg">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
            View Checklist
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ═══════════════════════════════════════════════════════ -->
<!-- FAQ                                                     -->
<!-- ═══════════════════════════════════════════════════════ -->
<section class="section-py bg-alt" id="faq" aria-labelledby="faq-heading">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="text-center mb-5">
          <span class="label-tag">Common questions</span>
          <h2 id="faq-heading">Honest answers</h2>
        </div>
        <?php
        $faqs = [
            [
                'q' => 'Can you guarantee I\'ll get water, and how deep will the borehole be?',
                'a' => 'No responsible driller can guarantee this before drilling. Water-bearing zones depend on local geology, which varies across Lagos. Depth can range from 30m to 100m+ depending on your area. A site survey helps estimate likely depth and reduces risk — but drilling always carries some uncertainty. We explain this clearly and honestly before you commit to anything.',
            ],
            [
                'q' => 'How long does the whole process take, from survey to handover?',
                'a' => 'Site survey: 1 day. Quote preparation: 1–3 days. Drilling (once mobilised): 1–4 days depending on depth and geology. Pump installation (if included): 1 day. Total from survey to running water is typically 1–2 weeks, sometimes less.',
            ],
            [
                'q' => 'Why does the casing material matter?',
                'a' => 'The casing prevents the borehole walls from collapsing and keeps surface contaminants out of your water. Steel casing is standard for deeper or harder rock applications. High-grade PVC is used in softer formations. Cutting corners on casing quality leads to borehole failure within a few years — we use rated materials and specify exactly what\'s being used in the written quote.',
            ],
            [
                'q' => 'How do I know which pump to choose?',
                'a' => 'Pump selection depends on: borehole depth, test pump yield, static water level, distance to overhead tank, and your daily demand. We select the pump after test pumping results are observed — not before drilling. We will not overspecify to inflate the bill.',
            ],
            [
                'q' => 'Does the borehole need maintenance?',
                'a' => 'Yes. Pumps have manufacturer-recommended service intervals (typically annual). Borehole flushing every 3–5 years helps maintain yield. If water quality changes — smell, colour, iron taste — a water quality test is the first step. We offer maintenance calls and can advise if your existing system needs attention.',
            ],
            [
                'q' => 'How does payment work?',
                'a' => 'We typically take a deposit before mobilisation and the balance on or before commissioning. Payment structure is stated clearly in the written scope before work begins. We do not begin drilling before the terms are agreed in writing.',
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
    <h3 class="mb-3" style="font-family:var(--font-head);font-size:1.15rem;">Our service area</h3>
    <div class="map-wrap"><?= MAP_IFRAME ?></div>
  </div>
</section>
<?php endif; ?>

<!-- ═══════════════════════════════════════════════════════ -->
<!-- FINAL CTA BAND                                          -->
<!-- ═══════════════════════════════════════════════════════ -->
<section class="cta-band" aria-labelledby="cta-final-heading">
  <div class="container">
    <span class="label-tag" style="background:rgba(255,255,255,.1);color:rgba(255,255,255,.65);">Ready to start?</span>
    <h2 id="cta-final-heading">Get a borehole quote today</h2>
    <p>Free site survey. Written scope before we mobilise. <?= s(WORKING_HOURS) ?>.</p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="<?= wa_link() ?>" class="btn btn-wa btn-lg" target="_blank" rel="noopener">
        <?= _wa_icon(18) ?> Chat on WhatsApp
      </a>
      <a href="tel:<?= s(BIZ_PHONE) ?>" class="btn btn-blue btn-lg">
        <?= _call_icon(18) ?> Call <?= s(BIZ_PHONE_DISPLAY) ?>
      </a>
      <a href="#quote" class="btn btn-outline" style="color:rgba(255,255,255,.75)!important;border-color:rgba(255,255,255,.28)!important;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        Book Site Survey
      </a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
