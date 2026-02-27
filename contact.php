<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'Contact IdleForged';
$page_desc = 'Get in touch with IdleForged. Tell us about your business and we\'ll respond within 1 business day.';
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/nav.php';

$success = isset($_GET['submitted']) && $_GET['submitted'] === '1';
?>

<section class="section-py" aria-labelledby="contact-heading">
  <div class="container">
    <div class="row gy-5">

      <div class="col-lg-5">
        <span class="section-label">Get in touch</span>
        <h1 id="contact-heading">Tell us about your business</h1>
        <p class="lead">The fastest way to start is WhatsApp. If you'd rather send a written message first, use the form.</p>

        <div class="mt-4 d-flex flex-column gap-3">
          <a href="<?= whatsapp_link() ?>" class="btn btn-wa" target="_blank" rel="noopener" style="width:fit-content;">
            <i class="bi bi-whatsapp me-2" aria-hidden="true"></i> Chat on WhatsApp
          </a>
          <div>
            <p class="text-muted" style="font-size:0.85rem; margin-bottom:0.25rem;">
              <i class="bi bi-envelope me-1" aria-hidden="true"></i>
              <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>
            </p>
            <p class="text-muted" style="font-size:0.82rem;">
              <i class="bi bi-clock me-1" aria-hidden="true"></i>
              We reply within 1 business day.
            </p>
          </div>
        </div>

        <div class="mt-4 pt-4" style="border-top:1px solid var(--border);">
          <h6 style="font-size:0.8rem; text-transform:uppercase; letter-spacing:0.1em; color:var(--text-light);">Cities we work with</h6>
          <p class="text-muted" style="font-size:0.88rem;">Lagos · Abuja · Port Harcourt · Ibadan · Kano · Benin City · Enugu, and anywhere else in Nigeria where customers search Google for your service.</p>
        </div>
      </div>

      <div class="col-lg-6 offset-lg-1">
        <?php if ($success): ?>
        <div class="success-box">
          <div class="success-icon"><i class="bi bi-check-circle-fill" aria-hidden="true"></i></div>
          <h5>Message received</h5>
          <p class="text-muted" style="font-size:0.88rem; margin:0;">We'll respond on WhatsApp or email within 1 business day.</p>
          <a href="<?= BASE_URL ?>/" class="btn btn-outline-primary btn-sm mt-3">Back to home</a>
        </div>
        <?php else: ?>
        <div class="card-if">
          <form method="POST" action="<?= BASE_URL ?>/handlers/contact_submit.php" data-if-form novalidate>
            <div class="row gy-3">
              <div class="col-sm-6">
                <label for="contact-name" class="form-label">Your name <span class="text-danger" aria-label="required">*</span></label>
                <input type="text" class="form-control" id="contact-name" name="name" required autocomplete="name">
              </div>
              <div class="col-sm-6">
                <label for="contact-biztype" class="form-label">Business type <span class="text-danger" aria-label="required">*</span></label>
                <input type="text" class="form-control" id="contact-biztype" name="business_type" placeholder="e.g. Solar installer" required>
              </div>
              <div class="col-12">
                <label for="contact-city" class="form-label">City <span class="text-danger" aria-label="required">*</span></label>
                <input type="text" class="form-control" id="contact-city" name="city" required autocomplete="address-level2">
              </div>
              <div class="col-12">
                <label for="contact-wa" class="form-label">WhatsApp number <span class="text-danger" aria-label="required">*</span></label>
                <input type="tel" class="form-control" id="contact-wa" name="whatsapp_number" placeholder="+234 800 000 0000" required autocomplete="tel">
              </div>
              <div class="col-12">
                <label for="contact-adspend" class="form-label">Monthly ad spend (optional)</label>
                <select class="form-select" id="contact-adspend" name="monthly_ad_spend">
                  <option value="">Not running ads yet</option>
                  <option>Under ₦50,000 / month</option>
                  <option>₦50,000 – ₦150,000 / month</option>
                  <option>₦150,000 – ₦500,000 / month</option>
                  <option>Above ₦500,000 / month</option>
                </select>
                <div class="form-text">Helps us understand what package suits you.</div>
              </div>
              <!-- Honeypot -->
              <div class="honeypot" aria-hidden="true">
                <input type="text" name="website_url_verify" tabindex="-1" autocomplete="off">
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-primary btn-lg w-100">
                  Send message
                </button>
              </div>
            </div>
          </form>
        </div>
        <?php endif; ?>
      </div>

    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
