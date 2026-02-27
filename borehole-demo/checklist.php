<?php
require_once __DIR__ . '/config/config.php';

if (!ENABLE_CHECKLIST) {
    header('Location: index.php');
    exit;
}

$base_path  = '';
$page_title = CHECKLIST_TITLE . ' — ' . BIZ_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include __DIR__ . '/includes/head.php'; ?>
  <style>
    .cl-hero {
      background: var(--blue-deep);
      padding: 4rem 0 3rem;
      color: #fff;
    }
    .cl-hero h1 { color: #fff; font-size: clamp(1.6rem, 3.5vw, 2.3rem); }
    .cl-hero p  { color: rgba(255,255,255,.65); font-size: .98rem; max-width: 520px; margin-top: .75rem; }

    .cl-section {
      background: var(--bg);
      border: 1.5px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 1.75rem 2rem;
      margin-bottom: 1.5rem;
      break-inside: avoid;
    }
    .cl-section-title {
      font-family: var(--font-head);
      font-weight: 700;
      font-size: 1rem;
      color: var(--text);
      margin-bottom: 1rem;
      padding-bottom: .6rem;
      border-bottom: 2px solid var(--border);
      display: flex;
      align-items: center;
      gap: .6rem;
    }
    .cl-num {
      width: 28px; height: 28px;
      background: var(--blue);
      color: #fff;
      border-radius: 50%;
      font-size: .8rem;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .cl-item {
      display: flex;
      align-items: flex-start;
      gap: .75rem;
      padding: .5rem 0;
      border-bottom: 1px solid var(--bg-3);
      font-size: .89rem;
      color: var(--text-2);
      line-height: 1.55;
    }
    .cl-item:last-child { border-bottom: none; }
    .cl-cb {
      width: 17px; height: 17px;
      border: 1.5px solid var(--border);
      border-radius: 4px;
      flex-shrink: 0;
      margin-top: 2px;
      background: #fff;
      cursor: pointer;
      accent-color: var(--blue);
    }
    .cl-note {
      background: var(--blue-light);
      border-left: 3px solid var(--blue);
      padding: .75rem 1rem;
      border-radius: 0 var(--radius) var(--radius) 0;
      font-size: .84rem;
      color: #1E3A8A;
      margin-top: 1.5rem;
      line-height: 1.6;
    }

    @media print {
      .site-nav, .top-bar, .demo-banner, .no-print,
      .mobile-cta-bar, .cta-section { display: none !important; }
      body { padding-bottom: 0 !important; }
      .cl-hero { background: #fff !important; color: #111 !important; border-bottom: 2px solid #e5e7eb; }
      .cl-hero h1, .cl-hero p { color: #111 !important; }
      @page { margin: 1.5cm; }
    }
  </style>
  <script>
    var SITE_CFG = {
      waNumber: '<?= s(WA_NUMBER) ?>',
      bizName:  '<?= s(BIZ_NAME) ?>',
      scrollReveal: false,
    };
  </script>
</head>
<body>

<?php if (ADMIN_DEMO_MODE): ?>
<div class="demo-banner"><?= DEMO_BANNER_TEXT ?></div>
<?php endif; ?>

<div class="top-bar d-none d-md-block">
  <div class="container d-flex justify-content-between">
    <span>Serving <?= s(PRIMARY_CITY) ?> &amp; surrounds &nbsp;·&nbsp; <?= s(WORKING_HOURS_SHORT) ?></span>
    <a href="index.php" style="color:rgba(255,255,255,.7);">← Back to main site</a>
  </div>
</div>

<?php include __DIR__ . '/includes/nav.php'; ?>

<section class="cl-hero">
  <div class="container">
    <div class="row">
      <div class="col-lg-7">
        <span style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:var(--green);margin-bottom:.75rem;display:block;">Free planning resource</span>
        <h1><?= s(CHECKLIST_TITLE) ?></h1>
        <p>
          Complete this checklist before your site survey.
          Your driller will give a more accurate quote — and spot fewer surprises — if you can answer these questions in advance.
        </p>
        <div class="d-flex gap-2 mt-3 flex-wrap no-print">
          <a href="#cta" class="btn btn-wa">
            <?= _wa_icon(15) ?> Get a quote now
          </a>
          <button onclick="window.print()" class="btn btn-outline" style="color:rgba(255,255,255,.7)!important;border-color:rgba(255,255,255,.28)!important;">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Print checklist
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<section style="padding:3rem 0 5rem;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">

        <?php foreach ($CHECKLIST_SECTIONS as $si => $section): ?>
        <div class="cl-section">
          <div class="cl-section-title">
            <span class="cl-num" aria-hidden="true"><?= $si + 1 ?></span>
            <?= s($section['title']) ?>
          </div>
          <ul style="list-style:none;padding:0;margin:0;">
            <?php foreach ($section['items'] as $item): ?>
            <li class="cl-item">
              <input type="checkbox" class="cl-cb" aria-label="<?= s($item) ?>">
              <span><?= s($item) ?></span>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endforeach; ?>

        <?php if (CHECKLIST_FOOTER_NOTE): ?>
        <div class="cl-note"><?= s(CHECKLIST_FOOTER_NOTE) ?></div>
        <?php endif; ?>

        <!-- CTA -->
        <div id="cta" class="no-print" style="margin-top:3rem;background:var(--bg-2);border-radius:var(--radius-lg);padding:2rem;text-align:center;border:1.5px solid var(--border);">
          <span class="label-tag label-tag-blue">Ready to proceed?</span>
          <h3 style="font-size:1.25rem;margin-bottom:.6rem;">Book your free site survey</h3>
          <p style="color:var(--text-3);font-size:.9rem;margin-bottom:1.5rem;">
            Send your checklist answers on WhatsApp and we'll prepare before we even arrive on site.
          </p>
          <div class="d-flex justify-content-center gap-2 flex-wrap">
            <a href="<?= wa_link('Hi ' . BIZ_NAME . ' — I\'ve completed your site readiness checklist and I\'m ready to discuss a borehole project.') ?>"
               class="btn btn-wa btn-lg" target="_blank" rel="noopener">
              <?= _wa_icon(18) ?> Chat on WhatsApp
            </a>
            <a href="index.php#quote" class="btn btn-dark">Fill quote form</a>
          </div>
          <p style="font-size:.76rem;color:var(--text-3);margin-top:1rem;">
            <?= s(WORKING_HOURS) ?> &nbsp;·&nbsp; <?= s(BIZ_PHONE_DISPLAY) ?>
          </p>
        </div>

      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
