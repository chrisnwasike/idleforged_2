<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'Terms of Service';
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/nav.php';
?>
<section class="section-py">
  <div class="container">
    <div class="col-lg-8">
      <h1>Terms of Service</h1>
      <p class="text-muted" style="font-size:0.85rem;">Last updated: <?= date('F Y') ?></p>
      <div class="legal-content mt-4">
        <h2>Services</h2>
        <p>IdleForged provides web design and conversion optimization services for local service businesses. Specific deliverables, timelines, and pricing are agreed in writing before work begins.</p>

        <h2>Payment</h2>
        <p>Payment terms are agreed per project. Work begins on receipt of agreed deposit. Files are handed over on completion of full payment.</p>

        <h2>Ownership</h2>
        <p>Upon full payment, the client owns all page files and content created for their project. IdleForged retains no ongoing license to the work unless separately agreed.</p>

        <h2>Advertising</h2>
        <p>Where advertising setup is included in a package, ad spend is paid directly by the client to Google or Meta. IdleForged is not responsible for ad performance or platform decisions.</p>

        <h2>Limitation of liability</h2>
        <p>IdleForged is not liable for revenue loss, missed leads, or business outcomes beyond the scope of the deliverables agreed. We build correctly; we cannot guarantee traffic or conversion rates, which depend on factors outside our control.</p>

        <h2>Contact</h2>
        <p>Questions: <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></p>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
