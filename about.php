<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'About IdleForged';
$page_desc = 'IdleForged is a conversion design studio built for local service businesses. We build landing pages that turn searches into WhatsApp estimate requests.';
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/nav.php';
?>

<!-- Page header -->
<section class="section-py pb-4" aria-labelledby="about-heading">
  <div class="container">
    <div class="row align-items-center gy-5">
      <div class="col-lg-6">
        <span class="section-label">About</span>
        <h1 class="section-title" id="about-heading">A studio built around one question: <em>is the page converting?</em></h1>
        <p class="lead">IdleForged exists because most local service businesses have too much competition online and not enough to show for the traffic they get.</p>
      </div>
      <div class="col-lg-5 offset-lg-1">
        <div class="card-if" style="border-left: 3px solid var(--accent);">
          <p style="font-size:0.95rem; line-height:1.75; color:var(--text-muted); margin:0;">
            "I've seen roofing companies spend ₦80,000 on ads and get zero WhatsApp messages, not because the ad was bad, but because the page gave visitors no reason to act. That's the problem we fix."
          </p>
          <p style="font-size:0.82rem; color:var(--text-light); margin-top:1rem; margin-bottom:0;">— Founder, IdleForged</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Founder story -->
<section class="section-py bg-alt" aria-labelledby="story-heading">
  <div class="container">
    <div class="row">
      <div class="col-lg-7">
        <span class="section-label">Background</span>
        <h2 id="story-heading">Where this started</h2>
        <div class="mt-4" style="font-size:0.95rem; color:var(--text-muted); line-height:1.8;">
          <p>We started working with construction businesses, roofers, aluminium fabricators, borehole drillers, because they're skilled at what they do but often rely entirely on word of mouth. Referrals are great. They're also unpredictable.</p>
          <p>The problem isn't that people don't search Google for these services. They do. The problem is that most businesses either have no page at all, or they have a page that looks fine on a laptop and fails on the phone, which is where 80% of searches happen.</p>
          <p>We built IdleForged to close that gap. Not with flashy tech or complex systems, but with well-built, clearly written pages that do one thing: make it easy for someone who needs your service to contact you immediately on WhatsApp.</p>
          <p>The method applies to any local service business. Construction is where we started because we understand the industry, the way jobs are priced, what customers need to see before they trust a contractor, and how competitive local search can be in Lagos, Abuja, PH, and Benin.</p>
        </div>
      </div>
      <div class="col-lg-4 offset-lg-1 mt-4 mt-lg-0">
        <div class="card-if">
          <h5 style="font-size:0.85rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:var(--text-light);">At a glance</h5>
          <ul class="list-unstyled mt-3" style="font-size:0.9rem;">
            <li class="py-2 border-bottom" style="border-color:var(--border) !important;">
              <span style="color:var(--text-muted);">Focus:</span>&nbsp;
              <strong>WhatsApp-first conversion pages</strong>
            </li>
            <li class="py-2 border-bottom" style="border-color:var(--border) !important;">
              <span style="color:var(--text-muted);">Primary market:</span>&nbsp;
              <strong>Nigerian local service businesses</strong>
            </li>
            <li class="py-2 border-bottom" style="border-color:var(--border) !important;">
              <span style="color:var(--text-muted);">Turnaround:</span>&nbsp;
              <strong>48 hours from brief to live</strong>
            </li>
            <li class="py-2">
              <span style="color:var(--text-muted);">Ads:</span>&nbsp;
              <strong>Optional, not required</strong>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Principles -->
<section class="section-py" aria-labelledby="principles-heading">
  <div class="container">
    <div class="row">
      <div class="col-lg-7">
        <span class="section-label">How we work</span>
        <h2 id="principles-heading">What we won't compromise on</h2>
        <div class="mt-4">
          <div class="principle-card reveal">
            <h5>Speed over perfection</h5>
            <p>A live page that converts at 3% beats a perfect page that launches in 3 months. We move fast, ship early, and improve based on real data.</p>
          </div>
          <div class="principle-card reveal">
            <h5>Clarity over cleverness</h5>
            <p>Jargon loses leads. We write in plain language that tells a visitor exactly what you do, where you do it, and how to reach you. Nothing more complicated than that.</p>
          </div>
          <div class="principle-card reveal">
            <h5>Measurable outcomes</h5>
            <p>If we can't track whether the page is working, we're guessing. We install tracking from day one, even when it's basic, so there's a baseline to improve from.</p>
          </div>
          <div class="principle-card reveal">
            <h5>You own what we build</h5>
            <p>No lock-in. When we deliver a page, the files are yours. If you move to a different host or a different developer, you take everything with you. We don't hold assets hostage.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section-py bg-alt">
  <div class="container">
    <div class="cta-section reveal">
      <h2 class="mb-3">See if we're a good fit</h2>
      <p class="mb-4">The fastest way to find out is a short WhatsApp conversation. Tell us what you do and where you operate. We'll tell you honestly whether a conversion page will move the needle.</p>
      <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="<?= whatsapp_link() ?>" class="btn btn-wa btn-lg" target="_blank" rel="noopener">
          <i class="bi bi-whatsapp me-2" aria-hidden="true"></i> Chat on WhatsApp
        </a>
        <a href="<?= BASE_URL ?>/audit.php" class="btn btn-lg" style="border: 1px solid rgba(255,255,255,0.3); color:#fff;">
          Run free audit first
        </a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
