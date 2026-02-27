<?php
/**
 * ============================================================
 * ROOFING DEMO TEMPLATE - MASTER CONFIG
 * ============================================================
 * Edit ONLY this file to customize for any client.
 * No markup changes required for standard customization.
 * ============================================================
 */

// ── Business Identity ────────────────────────────────────────
define('BIZ_NAME',          'ProRoof Nigeria');
define('BIZ_TAGLINE',       'Reliable roofing. Clear pricing. Work that holds.');
define('BIZ_EMAIL',         'hello@proroof.ng');
define('BIZ_PHONE',         '+234 901 800 4458');
define('BIZ_PHONE_DISPLAY', '0901 800 4458');
define('BIZ_PHONE_ACTUAL',  '+2349018004458');

// ── WhatsApp ─────────────────────────────────────────────────
// Digits only, international format, no + or spaces
define('WA_NUMBER', '+2349018004458');

// Message template - variables: {name} {phone} {location} {job_type} {roof_type} {urgency} {notes}
define('WA_PREFILL_TEMPLATE',
  "Hi ProRoof, I'd like a roofing quote.\n" .
  "Name: {name}\nPhone: {phone}\nLocation: {location}\n" .
  "Job: {job_type}\nRoof type: {roof_type}\nUrgency: {urgency}\nNotes: {notes}"
);

// ── Location ─────────────────────────────────────────────────
define('PRIMARY_CITY', 'Lagos');

// Service areas - shown in form dropdown + footer
$SERVICE_AREAS = [
  'Lekki', 'Victoria Island', 'Ikoyi', 'Ajah', 'Sangotedo',
  'Ikeja', 'Surulere', 'Yaba', 'Gbagada', 'Maryland',
  'Ojota', 'Ogba', 'Agege', 'Alimosho', 'Badagry',
];

// ── Services ──────────────────────────────────────────────────
$SERVICES = [
  [
    'title'      => 'Roof Repair',
    'short_desc' => 'Leaks, rusted sheets, sagging sections - diagnosed and fixed. Most repairs completed same day or next.',
    'icon_key'   => 'repair',
    'cta'        => 'Get repair quote',
  ],
  [
    'title'      => 'Full Replacement',
    'short_desc' => 'Old, corroded, or failing roof removed and replaced entirely. Minimal disruption. Clean finish.',
    'icon_key'   => 'replace',
    'cta'        => 'Get replacement quote',
  ],
  [
    'title'      => 'New Installation',
    'short_desc' => 'For new builds and extensions. We work with your engineer drawings and meet local building specs.',
    'icon_key'   => 'new',
    'cta'        => 'Get installation quote',
  ],
  [
    'title'      => 'Roof Inspection',
    'short_desc' => 'Not sure what\'s wrong? We inspect, document findings, and give a written assessment before any work.',
    'icon_key'   => 'inspect',
    'cta'        => 'Book inspection',
  ],
];

// ── Proof Points (trust strip) ────────────────────────────────
$PROOF_POINTS = [
  ['value' => '7-Year',    'label' => 'Material Warranty'],
  ['value' => '48-Hr',     'label' => 'Estimate Turnaround'],
  ['value' => '12+ Yrs',   'label' => 'Experience'],
  ['value' => '100%',      'label' => 'Inspected Before Closeout'],
];

// ── Warranty ──────────────────────────────────────────────────
define('WARRANTY_TEXT',
  '7-year warranty on all materials. 2-year workmanship warranty. ' .
  'Written and signed before work begins.'
);

// ── Experience ───────────────────────────────────────────────
define('YEARS_EXPERIENCE', 12);

// ── Pricing hint (ranges only - never exact prices) ──────────
define('PRICING_HINT',
  'We price by scope, not guesswork. Repairs start from ₦45,000 depending on damage. ' .
  'Full replacement cost depends on roof size and material choice. ' .
  'We send a written quote before any work begins - no surprises.'
);

// ── Gallery ───────────────────────────────────────────────────
$GALLERY_IMAGES = [
  ['path' => 'assets/img/gallery-1.png', 'caption' => 'Zinc replacement - Lekki Phase 1'],
  ['path' => 'assets/img/gallery-2.png', 'caption' => 'Leak repair - Gbagada duplex'],
  ['path' => 'assets/img/gallery-3.png', 'caption' => 'New build install - Ajah'],
  ['path' => 'assets/img/gallery-4.png', 'caption' => 'Full strip & replace - Ikeja'],
  ['path' => 'assets/img/gallery-5.png', 'caption' => 'Concrete tile install - VI'],
  ['path' => 'assets/img/gallery-6.png', 'caption' => 'Ridge repair - Surulere'],
];

$BEFORE_AFTER = [
  [
    'after'  => 'assets/img/a-1.png',
    'before' => 'assets/img/b-1.png',
    'label'  => 'Enugu - Full zinc replacement',
  ],
  [
    'after'  => 'assets/img/a-2.png',
    'before' => 'assets/img/b-2.png',
    'label'  => 'Surulere - Leak repair & ridge seal',
  ],
];

// ── Reviews ───────────────────────────────────────────────────
$REVIEWS = [
  [
    'name'     => 'Chukwuemeka A.',
    'location' => 'Lekki Phase 1',
    'text'     => 'My roof had been leaking for two rainy seasons. ProRoof came same day, found three problem points I didn\'t know about, and fixed everything cleanly. No leaks since.',
    'rating'   => 5,
  ],
  [
    'name'     => 'Fatimah O.',
    'location' => 'Gbagada',
    'text'     => 'Got three quotes. ProRoof wasn\'t the cheapest, but they were the only team that gave me a written scope before asking for money. That decided it. Work was solid.',
    'rating'   => 5,
  ],
  [
    'name'     => 'Mr. Babatunde E.',
    'location' => 'Ikeja GRA',
    'text'     => 'They replaced my entire roof in four days with no mess left behind. The foreman explained each step. I recommend them to anyone.',
    'rating'   => 5,
  ],
  [
    'name'     => 'Sandra N.',
    'location' => 'Victoria Island',
    'text'     => 'I was skeptical about getting a quote via WhatsApp but it was simple - they responded in under an hour and sent a full written estimate the next morning.',
    'rating'   => 4,
  ],
];

// ── Working Hours ─────────────────────────────────────────────
define('WORKING_HOURS',       'Mon – Sat, 7am – 6pm');
define('WORKING_HOURS_SHORT', 'Mon–Sat 7am–6pm');

// ── Colors (reference - real values live in CSS variables) ────
define('COLOR_PRIMARY', '#25D366');
define('COLOR_DARK',    '#111827');
define('COLOR_MUTED',   '#6B7280');

// ── Logo ─────────────────────────────────────────────────────
// Leave empty string to use text logo
define('LOGO_PATH', '');
define('LOGO_ALT',  BIZ_NAME . ' logo');

// ── Map ───────────────────────────────────────────────────────
define('ENABLE_MAP',  false);
define('MAP_IFRAME',  ''); // paste full <iframe ...> string here

// ── Feature flags ────────────────────────────────────────────
define('ENABLE_FLOATING_CTA',  true);
define('ENABLE_SCROLL_REVEAL', true);

// ── Storage ──────────────────────────────────────────────────
define('LEAD_STORAGE_PATH', __DIR__ . '/../storage/leads.json');

// ── Demo mode ────────────────────────────────────────────────
define('ADMIN_DEMO_MODE',  true);
define('DEMO_BANNER_TEXT',
  'Demo Template - Your branding replaces this in 48 hours. ' .
  '<a href="https://wa.me/'.BIZ_PHONE_ACTUAL.'?text=Hi+IdleForged+%E2%80%94+I+want+the+roofing+template" ' .
  'target="_blank" rel="noopener" style="color:#fff;font-weight:700;text-decoration:underline;">Get yours →</a>'
);

// ── Utility helpers ───────────────────────────────────────────
function wa_link(string $custom_msg = ''): string {
  $msg = $custom_msg ?: 'Hi ProRoof - I need help with my roof. Can you send me more details?';
  return 'https://wa.me/' . BIZ_PHONE_ACTUAL . '?text=' . rawurlencode($msg);
}

function wa_link_from_form(array $d): string {
  $tpl = WA_PREFILL_TEMPLATE;
  $map = [
    '{name}'      => $d['name']      ?? '',
    '{phone}'     => $d['phone']     ?? '',
    '{location}'  => $d['location']  ?? '',
    '{job_type}'  => $d['job_type']  ?? '',
    '{roof_type}' => $d['roof_type'] ?? '',
    '{urgency}'   => $d['urgency']   ?? '',
    '{notes}'     => $d['notes']     ?? 'None',
  ];
  return 'https://wa.me/' . BIZ_PHONE_ACTUAL . '?text=' . rawurlencode(str_replace(array_keys($map), $map, $tpl));
}

function stars_svg(int $n): string {
  $o = '<span class="stars" aria-label="' . $n . ' out of 5 stars" role="img">';
  for ($i = 1; $i <= 5; $i++) {
    $f = $i <= $n ? '#FBBF24' : '#D1D5DB';
    $o .= '<svg width="15" height="15" viewBox="0 0 24 24" fill="' . $f . '" aria-hidden="true">'
        . '<path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>'
        . '</svg>';
  }
  return $o . '</span>';
}

function s(string $v): string {
  return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

function service_icon(string $key): string {
  $icons = [
    'repair'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>',
    'replace' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="1 4 1 10 7 10"/><polyline points="23 20 23 14 17 14"/><path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4l-4.64 4.36A9 9 0 0 1 3.51 15"/></svg>',
    'new'     => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="3 9 12 2 21 9 21 20 3 20"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
    'inspect' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>',
  ];
  return $icons[$key] ?? $icons['repair'];
}
