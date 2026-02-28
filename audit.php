<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'Free Website Conversion Audit';
$page_desc = 'Score your service business website in 2 minutes. See exactly where you\'re losing leads and get prioritized recommendations.';
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/nav.php';

$success = isset($_GET['submitted']) && $_GET['submitted'] === '1';
?>

<!-- Page header -->
<section class="section-py pb-4" aria-labelledby="audit-heading">
  <div class="container">
    <div class="row">
      <div class="col-lg-7">
        <span class="section-label">Free tool</span>
        <h1 id="audit-heading">Website Conversion Audit</h1>
        <p class="lead">Answer 12 questions about your current online presence. We calculate a score and show you the three areas most likely to be costing you leads.</p>
        <div class="notice mt-3">
          <strong>What this is:</strong> A structured self-assessment for service business owners. Takes about 2 minutes.<br>
          <strong>What this isn't:</strong> A technical site crawl. For a full technical audit, use the form at the bottom to request one.
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Audit tool -->
<section class="section-py pt-0">
  <div class="container">
    <div class="row gy-4">

      <!-- Checklist -->
      <div class="col-lg-8" id="auditChecklist">

        <!-- Group A: Trust Signals -->
        <div class="audit-group">
          <div class="audit-group-title">A, Trust signals</div>

          <div class="audit-item" data-audit-group="trust">
            <span class="audit-question">Does your page show photos of actual completed work (not stock images)?</span>
            <div class="audit-toggle" role="group" aria-label="Answer">
              <button class="toggle-btn yes" type="button" aria-pressed="false">Yes</button>
              <button class="toggle-btn no" type="button" aria-pressed="false">No</button>
            </div>
          </div>

          <div class="audit-item" data-audit-group="trust">
            <span class="audit-question">Is your business name and location clearly visible above the fold?</span>
            <div class="audit-toggle" role="group" aria-label="Answer">
              <button class="toggle-btn yes" type="button" aria-pressed="false">Yes</button>
              <button class="toggle-btn no" type="button" aria-pressed="false">No</button>
            </div>
          </div>

          <div class="audit-item" data-audit-group="trust">
            <span class="audit-question">Does the page include at least one real testimonial or customer mention?</span>
            <div class="audit-toggle" role="group" aria-label="Answer">
              <button class="toggle-btn yes" type="button" aria-pressed="false">Yes</button>
              <button class="toggle-btn no" type="button" aria-pressed="false">No</button>
            </div>
          </div>

        </div>

        <!-- Group B: Mobile speed & clarity -->
        <div class="audit-group">
          <div class="audit-group-title">B, Mobile speed &amp; clarity</div>

          <div class="audit-item" data-audit-group="mobile">
            <span class="audit-question">Does your page load in under 4 seconds on a mobile connection?</span>
            <div class="audit-toggle" role="group" aria-label="Answer">
              <button class="toggle-btn yes" type="button" aria-pressed="false">Yes</button>
              <button class="toggle-btn no" type="button" aria-pressed="false">No</button>
            </div>
          </div>

          <div class="audit-item" data-audit-group="mobile">
            <span class="audit-question">Can a visitor understand what you do within 5 seconds of landing?</span>
            <div class="audit-toggle" role="group" aria-label="Answer">
              <button class="toggle-btn yes" type="button" aria-pressed="false">Yes</button>
              <button class="toggle-btn no" type="button" aria-pressed="false">No</button>
            </div>
          </div>

          <div class="audit-item" data-audit-group="mobile">
            <span class="audit-question">Is the text readable without zooming on a standard phone screen?</span>
            <div class="audit-toggle" role="group" aria-label="Answer">
              <button class="toggle-btn yes" type="button" aria-pressed="false">Yes</button>
              <button class="toggle-btn no" type="button" aria-pressed="false">No</button>
            </div>
          </div>

        </div>

        <!-- Group C: WhatsApp conversion path -->
        <div class="audit-group">
          <div class="audit-group-title">C, WhatsApp conversion path</div>

          <div class="audit-item" data-audit-group="wa">
            <span class="audit-question">Is there a WhatsApp button visible without scrolling on mobile?</span>
            <div class="audit-toggle" role="group" aria-label="Answer">
              <button class="toggle-btn yes" type="button" aria-pressed="false">Yes</button>
              <button class="toggle-btn no" type="button" aria-pressed="false">No</button>
            </div>
          </div>

          <div class="audit-item" data-audit-group="wa">
            <span class="audit-question">Does your WhatsApp link pre-fill a message so visitors don't have to think?</span>
            <div class="audit-toggle" role="group" aria-label="Answer">
              <button class="toggle-btn yes" type="button" aria-pressed="false">Yes</button>
              <button class="toggle-btn no" type="button" aria-pressed="false">No</button>
            </div>
          </div>

          <div class="audit-item" data-audit-group="wa">
            <span class="audit-question">Is there a clear prompt telling visitors what to do next (e.g. "Send us a message to get a free estimate")?</span>
            <div class="audit-toggle" role="group" aria-label="Answer">
              <button class="toggle-btn yes" type="button" aria-pressed="false">Yes</button>
              <button class="toggle-btn no" type="button" aria-pressed="false">No</button>
            </div>
          </div>

          <div class="audit-item" data-audit-group="wa">
            <span class="audit-question">Does the page have only one primary call to action (not five options competing)?</span>
            <div class="audit-toggle" role="group" aria-label="Answer">
              <button class="toggle-btn yes" type="button" aria-pressed="false">Yes</button>
              <button class="toggle-btn no" type="button" aria-pressed="false">No</button>
            </div>
          </div>

        </div>

        <!-- Group D: Lead capture & follow-up -->
        <div class="audit-group">
          <div class="audit-group-title">D, Lead capture &amp; follow-up</div>

          <div class="audit-item" data-audit-group="leads">
            <span class="audit-question">Do you know how many people visit your page each week?</span>
            <div class="audit-toggle" role="group" aria-label="Answer">
              <button class="toggle-btn yes" type="button" aria-pressed="false">Yes</button>
              <button class="toggle-btn no" type="button" aria-pressed="false">No</button>
            </div>
          </div>

          <div class="audit-item" data-audit-group="leads">
            <span class="audit-question">Do you track how many visitors actually tap your WhatsApp button?</span>
            <div class="audit-toggle" role="group" aria-label="Answer">
              <button class="toggle-btn yes" type="button" aria-pressed="false">Yes</button>
              <button class="toggle-btn no" type="button" aria-pressed="false">No</button>
            </div>
          </div>

          <div class="audit-item" data-audit-group="leads">
            <span class="audit-question">Do you typically reply to new WhatsApp enquiries within 1 hour?</span>
            <div class="audit-toggle" role="group" aria-label="Answer">
              <button class="toggle-btn yes" type="button" aria-pressed="false">Yes</button>
              <button class="toggle-btn no" type="button" aria-pressed="false">No</button>
            </div>
          </div>

        </div>

        <!-- Lead capture form -->
        <div class="card-if mt-4">
          <h3 style="font-size:1.2rem;">Get your full audit findings</h3>
          <p class="text-muted" style="font-size:0.88rem;">Share your details and we'll follow up with specific recommendations for your business. We only use this to respond to your audit request.</p>

          <?php if ($success): ?>
          <div class="success-box">
            <div class="success-icon"><i class="bi bi-check-circle-fill" aria-hidden="true"></i></div>
            <h5>Submitted successfully</h5>
            <p class="text-muted" style="font-size:0.88rem; margin:0;">We'll review your audit and respond on WhatsApp within 1 business day.</p>
          </div>
          <?php else: ?>
          <form method="POST" action="<?= BASE_URL ?>/handlers/audit_submit.php" data-if-form novalidate>
            <div class="row gy-3">
              <div class="col-sm-6">
                <label for="audit-name" class="form-label">Your name <span class="text-danger" aria-label="required">*</span></label>
                <input type="text" class="form-control" id="audit-name" name="name" required autocomplete="name">
              </div>
              <div class="col-sm-6">
                <label for="audit-biztype" class="form-label">Business type <span class="text-danger" aria-label="required">*</span></label>
                <input type="text" class="form-control" id="audit-biztype" name="business_type" placeholder="e.g. Roofing, Solar" required>
              </div>
              <div class="col-sm-6">
                <label for="audit-city" class="form-label">City <span class="text-danger" aria-label="required">*</span></label>
                <input type="text" class="form-control" id="audit-city" name="city" required autocomplete="address-level2">
              </div>
              <div class="col-sm-6">
                <label for="audit-website" class="form-label">Website URL <span class="text-muted fw-normal">(optional)</span></label>
                <input type="url" class="form-control" id="audit-website" name="website_url" placeholder="https://">
              </div>
              <div class="col-12">
                <label for="audit-wa" class="form-label">WhatsApp number <span class="text-danger" aria-label="required">*</span></label>
                <input type="tel" class="form-control" id="audit-wa" name="whatsapp_number" placeholder="+234 901 800 4458" required autocomplete="tel">
              </div>
              <div class="col-12">
                <label for="audit-leadsource" class="form-label">Where do most of your leads come from?</label>
                <select class="form-select" id="audit-leadsource" name="lead_source">
                  <option value="">Select one</option>
                  <option>Word of mouth / referrals</option>
                  <option>Google search</option>
                  <option>Facebook / Instagram ads</option>
                  <option>Walking by my workshop / site</option>
                  <option>I'm not sure</option>
                  <option>I don't get consistent leads</option>
                </select>
              </div>
              <!-- Honeypot -->
              <div class="honeypot" aria-hidden="true">
                <input type="text" name="website_url_verify" tabindex="-1" autocomplete="off">
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-wa btn-lg w-100">
                  <i class="bi bi-whatsapp me-1" aria-hidden="true"></i> Send my audit details
                </button>
                <p class="form-text mt-2">
                  <i class="bi bi-lock me-1" aria-hidden="true"></i>
                  We only use this to respond to your audit request. We don't send spam.
                </p>
              </div>
            </div>
          </form>
          <?php endif; ?>
        </div>

      </div>

      <!-- Score sidebar -->
      <div class="col-lg-4">
        <div class="score-display" role="region" aria-live="polite" aria-label="Your audit score">
          <p style="font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.1em; color:var(--text-light); margin-bottom:0.5rem;">Your score</p>
          <div class="score-number" id="scoreNumber">0</div>
          <div class="score-progress" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
            <div class="score-fill" id="scoreFill" style="width:0%"></div>
          </div>
          <div class="score-band text-muted" id="scoreBand">Answer the questions →</div>
          <div class="score-recs mt-3">
            <p style="font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.1em; color:var(--text-light); margin-bottom:0.5rem;">Recommendations</p>
            <ul class="list-unstyled" id="scoreRecs" style="margin:0; padding:0;">
              <li style="font-size:0.82rem; color:var(--text-light);">Complete the checklist to see recommendations.</li>
            </ul>
          </div>
          <div class="mt-3 pt-3" style="border-top:1px solid var(--border);">
            <a href="<?= whatsapp_link('Hi IdleForged, I just ran the conversion audit. Can we discuss the results?') ?>" class="btn btn-wa btn-sm w-100" target="_blank" rel="noopener">
              <i class="bi bi-whatsapp me-1" aria-hidden="true"></i> Discuss results
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
