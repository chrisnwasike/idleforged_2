<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'Privacy Policy';
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/nav.php';
?>
<section class="section-py">
  <div class="container">
    <div class="col-lg-8">
      <h1>Privacy Policy</h1>
      <p class="text-muted" style="font-size:0.85rem;">Last updated: <?= date('F Y') ?></p>
      <div class="legal-content mt-4">
        <h2>What we collect</h2>
        <p>When you submit a form on this site (contact or audit), we collect: your name, business type, city, WhatsApp number, and any optional fields you fill. We do not collect payment information. We do not use tracking cookies or ad pixels on this site.</p>

        <h2>How we use it</h2>
        <p>Your details are used only to respond to your enquiry. We do not sell, share, or distribute your information to third parties. We do not send unsolicited marketing messages.</p>

        <h2>Storage</h2>
        <p>Form submissions are stored in a private file on our server. Access is restricted to the IdleForged team.</p>

        <h2>Third-party services</h2>
        <p>This site loads Google Fonts and Bootstrap from CDN providers. These services may record your IP address when the fonts are loaded. We do not control their privacy practices.</p>

        <h2>Contact</h2>
        <p>For any privacy question, email us at <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>.</p>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
