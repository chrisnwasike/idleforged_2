<?php
// includes/footer.php — requires config.php
global $SERVICE_AREAS, $SERVICES;
$base_path = $base_path ?? '';
?>
<footer class="site-footer" role="contentinfo">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-4">
        <a href="<?= $base_path ?>index.php#top" class="nav-logo footer-logo-text mb-2 d-inline-flex" style="font-family:var(--font-head);font-weight:800;font-size:1.1rem;color:#fff!important;text-decoration:none;display:flex;align-items:center;gap:.5rem;">
          <span class="nav-logo-mark" aria-hidden="true">☀️</span>
          <?= s(BIZ_NAME) ?>
        </a>
        <p class="footer-meta mt-2"><?= s(BIZ_TAGLINE) ?></p>
        <p class="footer-meta mt-1"><?= s(WORKING_HOURS) ?></p>
        <div class="d-flex gap-2 mt-3 flex-wrap">
          <a href="<?= wa_link() ?>" class="btn btn-wa btn-sm" target="_blank" rel="noopener">
            <?= _wa_icon(13) ?> WhatsApp
          </a>
          <a href="tel:<?= s(BIZ_PHONE) ?>" class="btn btn-amber btn-sm">
            <?= _call_icon(13) ?> Call
          </a>
        </div>
      </div>

      <div class="col-6 col-lg-2 offset-lg-1">
        <div class="footer-head">Services</div>
        <ul class="footer-links">
          <?php foreach ($SERVICES as $sv): ?>
          <li><a href="<?= $base_path ?>index.php#services"><?= s($sv['title']) ?></a></li>
          <?php endforeach; ?>
          <?php if (ENABLE_CHECKLIST): ?>
          <li><a href="<?= $base_path ?>checklist.php">Planning Checklist</a></li>
          <?php endif; ?>
        </ul>
      </div>

      <div class="col-6 col-lg-2">
        <div class="footer-head">Coverage</div>
        <ul class="footer-links">
          <?php foreach (array_slice($SERVICE_AREAS, 0, 8) as $area): ?>
          <li><a href="<?= $base_path ?>index.php#quote"><?= s($area) ?></a></li>
          <?php endforeach; ?>
          <?php if (count($SERVICE_AREAS) > 8): ?>
          <li style="color:rgba(255,255,255,.28);font-size:.8rem;">+ <?= count($SERVICE_AREAS) - 8 ?> more areas</li>
          <?php endif; ?>
        </ul>
      </div>

      <div class="col-lg-3">
        <div class="footer-head">Contact</div>
        <p class="footer-meta">
          <a href="tel:<?= s(BIZ_PHONE) ?>" style="color:rgba(255,255,255,.55)"><?= s(BIZ_PHONE_DISPLAY) ?></a><br>
          <a href="mailto:<?= s(BIZ_EMAIL) ?>" style="color:rgba(255,255,255,.55)"><?= s(BIZ_EMAIL) ?></a>
        </p>
        <div class="footer-head mt-3">Quick Links</div>
        <ul class="footer-links">
          <li><a href="<?= $base_path ?>index.php#packages">Packages</a></li>
          <li><a href="<?= $base_path ?>index.php#quote">Get Quote</a></li>
          <li><a href="<?= $base_path ?>index.php#faq">FAQ</a></li>
        </ul>
      </div>
    </div>

    <hr class="footer-hr">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 footer-bottom">
      <p>&copy; <?= date('Y') ?> <?= s(BIZ_NAME) ?>. All rights reserved.</p>
      <p>Your details are used only to follow up on your solar enquiry. Never shared.</p>
    </div>
  </div>
</footer>

<?php if (ENABLE_FLOATING_CTA): ?>
<div class="mobile-cta-bar d-lg-none" role="complementary" aria-label="Quick contact options">
  <a href="<?= wa_link() ?>" class="btn btn-wa" target="_blank" rel="noopener">
    <?= _wa_icon(14) ?> Chat
  </a>
  <a href="tel:<?= s(BIZ_PHONE) ?>" class="btn btn-amber">
    <?= _call_icon(14) ?> Call
  </a>
  <a href="<?= $base_path ?>index.php#quote" class="btn btn-dark">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
    Survey
  </a>
</div>
<?php endif; ?>
