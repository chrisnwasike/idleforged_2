<?php
// includes/nav.php — requires config.php to be loaded
// $base_path: set to '../' if in subdirectory, '' if root
$base_path = $base_path ?? '';
?>
<nav class="site-nav navbar navbar-expand-lg" id="siteNav" aria-label="Main navigation">
  <div class="container">
    <a class="nav-logo navbar-brand" href="<?= $base_path ?>index.php#top" aria-label="<?= s(BIZ_NAME) ?> — home">
      <?php if (LOGO_PATH): ?>
        <img src="<?= $base_path . s(LOGO_PATH) ?>" alt="<?= s(LOGO_ALT) ?>" height="36">
      <?php else: ?>
        <span class="nav-logo-mark" aria-hidden="true">☀️</span>
        <?= s(BIZ_NAME) ?>
      <?php endif; ?>
    </a>

    <button class="navbar-toggler border-0 p-1" type="button"
      data-bs-toggle="collapse" data-bs-target="#navCollapse"
      aria-controls="navCollapse" aria-expanded="false" aria-label="Toggle navigation">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
        <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
      </svg>
    </button>

    <div class="collapse navbar-collapse" id="navCollapse">
      <ul class="navbar-nav mx-auto align-items-lg-center gap-lg-1">
        <li class="nav-item"><a class="nav-link" href="<?= $base_path ?>index.php#packages">Packages</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base_path ?>index.php#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base_path ?>index.php#process">Process</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base_path ?>index.php#gallery">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base_path ?>index.php#reviews">Reviews</a></li>
        <?php if (ENABLE_CHECKLIST): ?>
        <li class="nav-item"><a class="nav-link" href="<?= $base_path ?>checklist.php">Checklist</a></li>
        <?php endif; ?>
      </ul>
      <div class="d-flex gap-2 mt-3 mt-lg-0 align-items-center">
        <a href="<?= $base_path ?>index.php#quote" class="btn btn-dark btn-sm">Get Quote</a>
        <a href="<?= wa_link() ?>" class="btn btn-wa btn-sm" target="_blank" rel="noopener">
          <?= _wa_icon(14) ?> WhatsApp
        </a>
      </div>
    </div>
  </div>
</nav>
