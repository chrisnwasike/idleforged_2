<footer class="site-footer" role="contentinfo">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-4">
        <a class="footer-brand" href="<?= BASE_URL ?>/">
          <span class="brand-mark">IF</span>
          <span class="brand-name">IdleForged</span>
        </a>
        <p class="footer-tagline mt-3">We build conversion-focused landing pages for local service businesses, designed to turn searches into WhatsApp estimate requests.</p>
        <a href="<?= whatsapp_link() ?>" class="btn btn-wa btn-sm mt-2" target="_blank" rel="noopener">
          <i class="bi bi-whatsapp me-1" aria-hidden="true"></i> Chat on WhatsApp
        </a>
      </div>
      <div class="col-6 col-lg-2 offset-lg-1">
        <h6 class="footer-heading">Services</h6>
        <ul class="footer-links">
          <li><a href="<?= BASE_URL ?>/#pricing">Capture Page</a></li>
          <li><a href="<?= BASE_URL ?>/#pricing">Growth System</a></li>
          <li><a href="<?= BASE_URL ?>/#pricing">Lead Engine</a></li>
          <li><a href="<?= BASE_URL ?>/audit.php">Free Audit</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-2">
        <h6 class="footer-heading">Company</h6>
        <ul class="footer-links">
          <li><a href="<?= BASE_URL ?>/about.php">About</a></li>
          <li><a href="<?= BASE_URL ?>/demos.php">Demos</a></li>
          <li><a href="<?= BASE_URL ?>/contact.php">Contact</a></li>
        </ul>
      </div>
      <div class="col-lg-3">
        <h6 class="footer-heading">Cities we work with</h6>
        <p class="footer-meta">Lagos · Abuja · Port Harcourt · Ibadan · Kano · Benin City · Enugu, and any city where customers search Google.</p>
        <p class="footer-meta mt-2"><a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></p>
        <p class="footer-meta">Reply within 1 business day.</p>
      </div>
    </div>
    <hr class="footer-hr">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 footer-bottom">
      <p class="footer-legal mb-0">&copy; <?= date('Y') ?> IdleForged. All rights reserved.</p>
      <div class="d-flex gap-3">
        <a href="<?= BASE_URL ?>/privacy.php" class="footer-legal-link">Privacy</a>
        <a href="<?= BASE_URL ?>/terms.php" class="footer-legal-link">Terms</a>
      </div>
    </div>
  </div>
</footer>

<!-- Mobile sticky CTA bar -->
<div class="mobile-sticky-bar d-lg-none" role="complementary" aria-label="Quick contact">
  <a href="<?= whatsapp_link() ?>" class="btn btn-wa w-100" target="_blank" rel="noopener">
    <i class="bi bi-whatsapp me-2" aria-hidden="true"></i> Chat on WhatsApp
  </a>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
<!-- Custom JS -->
<script src="<?= BASE_URL ?>/assets/js/main.js" defer></script>
</body>
</html>
