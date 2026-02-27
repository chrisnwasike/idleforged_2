<?php
require_once __DIR__ . '/config/config.php';

if (!ENABLE_CHECKLIST) {
    header('Location: index.php');
    exit;
}

// Shared icon helpers (duplicated here since this is standalone)
function _wa_icon(int $size = 16): string {
    return '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.940 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>';
}
function _call_icon(int $size = 16): string {
    return '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>';
}

$base_path  = '';
$page_title = CHECKLIST_TITLE . ' — ' . BIZ_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include __DIR__ . '/includes/head.php'; ?>
  <style>
    /* Checklist-specific styles */
    .cl-hero {
      background: var(--blue-deep);
      padding: 4rem 0 3rem;
      color: #fff;
    }
    .cl-hero h1 { color: #fff; font-size: clamp(1.6rem, 3.5vw, 2.4rem); }
    .cl-hero p  { color: rgba(255,255,255,.7); font-size: 1.02rem; max-width: 540px; margin-top: .75rem; }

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
      font-size: 1.05rem;
      color: var(--text);
      margin-bottom: 1rem;
      padding-bottom: .65rem;
      border-bottom: 2px solid var(--border);
      display: flex;
      align-items: center;
      gap: .6rem;
    }
    .cl-section-num {
      width: 28px; height: 28px;
      background: var(--blue-deep);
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
      font-size: .9rem;
      color: var(--text-2);
      line-height: 1.5;
    }
    .cl-item:last-child { border-bottom: none; }
    .cl-checkbox {
      width: 18px; height: 18px;
      border: 1.5px solid var(--border);
      border-radius: 4px;
      flex-shrink: 0;
      margin-top: 2px;
      background: #fff;
      cursor: pointer;
      accent-color: var(--green);
    }
    .cl-note {
      background: var(--bg-2);
      border-left: 3px solid var(--amber);
      padding: .75rem 1rem;
      border-radius: 0 var(--radius) var(--radius) 0;
      font-size: .85rem;
      color: var(--text-3);
      margin-top: 1.5rem;
    }

    /* Print */
    @media print {
      .site-nav, .top-bar, .demo-banner, .no-print,
      .mobile-cta-bar, .cl-cta-band { display: none !important; }
      body { padding-bottom: 0 !important; }
      .cl-hero { background: #fff !important; color: #111 !important; border-bottom: 2px solid #e5e7eb; }
      .cl-hero h1, .cl-hero p { color: #111 !important; }
      .cl-section { border: 1.5px solid #e5e7eb; }
      @page { margin: 1.5cm; }
    }
  </style>
  <script>
    var SITE_CFG = {
      waNumber:    '<?= s(WA_NUMBER) ?>',
      bizName:     '<?= s(BIZ_NAME) ?>',
      scrollReveal: false,
    };
  </script>
</head>
<body>

<?php if (ADMIN_DEMO_MODE): ?>
<div class="demo-banner" role="banner"><?= DEMO_BANNER_TEXT ?></div>
<?php endif; ?>

<div class="top-bar d-none d-md-block">
  <div class="container d-flex justify-content-between">
    <span>Serving <?= s(PRIMARY_CITY) ?> &nbsp;·&nbsp; <?= s(WORKING_HOURS_SHORT) ?></span>
    <a href="index.php" style="color:rgba(255,255,255,.8);">← Back to main site</a>
  </div>
</div>

<?php include __DIR__ . '/includes/nav.php'; ?>

<!-- Hero -->
<section class="cl-hero">
  <div class="container">
    <div class="row">
      <div class="col-lg-7">
        <span style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.12em;color:var(--amber);margin-bottom:.75rem;display:block;">Free planning resource</span>
        <h1><?= s(CHECKLIST_TITLE) ?></h1>
        <p>
          Use this checklist before your site survey. The more detail you can bring,
          the more accurately we can size your system and price your quote.
        </p>
        <div class="d-flex gap-2 mt-3 flex-wrap no-print">
          <a href="#quote" class="btn btn-wa">
            <?= _wa_icon(16) ?> Get a quote now
          </a>
          <button onclick="window.print()" class="btn btn-outline" style="color:rgba(255,255,255,.7)!important;border-color:rgba(255,255,255,.3)!important;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Print this checklist
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Checklist body -->
<section style="padding: 3rem 0 5rem;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">

        <?php foreach ($CHECKLIST_SECTIONS as $si => $section): ?>
        <div class="cl-section">
          <div class="cl-section-title">
            <span class="cl-section-num" aria-hidden="true"><?= $si + 1 ?></span>
            <?= s($section['title']) ?>
          </div>
          <ul style="list-style:none;padding:0;margin:0;">
            <?php foreach ($section['items'] as $item): ?>
            <li class="cl-item">
              <input type="checkbox" class="cl-checkbox" aria-label="<?= s($item) ?>">
              <span><?= s($item) ?></span>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endforeach; ?>

        <?php if (CHECKLIST_FOOTER_NOTE): ?>
        <div class="cl-note">
          <strong>Note:</strong> <?= s(CHECKLIST_FOOTER_NOTE) ?>
        </div>
        <?php endif; ?>

        <!-- CTA after checklist -->
        <div id="quote" style="margin-top:3rem;background:var(--bg-2);border-radius:var(--radius-lg);padding:2rem;text-align:center;border:1.5px solid var(--border);" class="no-print">
          <span class="label-tag">Ready?</span>
          <h3 style="font-size:1.3rem;margin-bottom:.6rem;">Book your free site survey</h3>
          <p style="color:var(--text-3);font-size:.9rem;margin-bottom:1.5rem;">
            Send us your checklist answers on WhatsApp and we'll prepare a quote before we even visit.
          </p>
          <div class="d-flex justify-content-center gap-2 flex-wrap">
            <a href="<?= wa_link('Hi ' . BIZ_NAME . ' — I\'ve completed your solar planning checklist and I\'m ready for a quote / site survey.') ?>"
               class="btn btn-wa btn-lg" target="_blank" rel="noopener">
              <?= _wa_icon(18) ?> Chat on WhatsApp
            </a>
            <a href="index.php#quote" class="btn btn-dark">Fill out quote form</a>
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
