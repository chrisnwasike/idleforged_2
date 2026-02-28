<?php
/**
 * ============================================================
 * SOLAR DEMO TEMPLATE — MASTER CONFIG
 * ============================================================
 * Edit ONLY this file to customize the site for any client.
 * No markup changes needed for standard customization.
 * ============================================================
 */

// ── Business Identity ────────────────────────────────────────
define('BIZ_NAME',          'SunPower Energy');
define('BIZ_TAGLINE',       'Reliable solar systems for homes and businesses. Properly sized. Properly installed.');
define('BIZ_EMAIL',         'hello@sunpowerenergy.ng');
define('BIZ_PHONE',         '+234 901 800 4458');
define('BIZ_PHONE_DISPLAY', '0901 800 4458');

// ── WhatsApp ─────────────────────────────────────────────────
// Digits only. International format. No + or spaces.
define('WA_NUMBER', '2349018004458');

// Template variables: {name} {phone} {location} {cust_type}
// {power_setup} {timeline} {budget} {survey_date} {notes}
define('WA_PREFILL_TEMPLATE',
    "Hi SunPower Energy, I'd like a solar quote.\n" .
    "Name: {name}\nPhone: {phone}\nLocation: {location}\n" .
    "Customer type: {cust_type}\nCurrent setup: {power_setup}\n" .
    "Timeline: {timeline}\nBudget range: {budget}\n" .
    "Survey date: {survey_date}\nNotes: {notes}"
);

// ── Location ─────────────────────────────────────────────────
define('PRIMARY_CITY', 'Lagos');

$SERVICE_AREAS = [
    'Lekki', 'Victoria Island', 'Ikoyi', 'Ajah', 'Sangotedo',
    'Ikeja', 'Surulere', 'Yaba', 'Gbagada', 'Maryland',
    'Magodo', 'Ojota', 'Ogba', 'Agege', 'Ikorodu',
    'Badagry', 'Festac', 'Amuwo-Odofin',
];

// ── Packages ─────────────────────────────────────────────────
// price_range_text must be ranges, never exact. Recommended = true for ONE.
$PACKAGES = [
    [
        'name'             => 'Home Essential',
        'best_for'         => 'Small apartments, 1–2 bedroom homes. Lights, fans, TV, and phone charging.',
        'includes'         => [
            '1–2 solar panels (200W–400W)',
            '1.5–2kVA inverter',
            '100Ah–150Ah lithium battery',
            'Professional installation',
            '1-year workmanship warranty',
        ],
        'excludes'         => 'AC units, fridges, or heavy loads not covered.',
        'price_range_text' => '₦350,000 – ₦550,000',
        'recommended'      => false,
        'cta_text'         => 'Get home quote',
    ],
    [
        'name'             => 'Home Comfort',
        'best_for'         => '3–4 bedroom homes. Handles lights, fans, TV, fridge, and select AC use.',
        'includes'         => [
            '4–6 solar panels (400W–600W each)',
            '3.5–5kVA inverter',
            '200Ah–300Ah lithium battery bank',
            'Professional installation & wiring',
            '2-year workmanship warranty',
            '12-month after-sales support',
        ],
        'excludes'         => 'Multiple AC units simultaneously require custom quote.',
        'price_range_text' => '₦900,000 – ₦1,500,000',
        'recommended'      => true,
        'cta_text'         => 'Get comfort quote',
    ],
    [
        'name'             => 'Business Power',
        'best_for'         => 'Shops, offices, clinics, small factories. Heavy load coverage including multiple ACs.',
        'includes'         => [
            '8–16 solar panels',
            '7.5–15kVA hybrid inverter',
            '400Ah–800Ah lithium battery bank',
            'Full electrical integration',
            '2-year workmanship warranty',
            '18-month after-sales support + monitoring',
        ],
        'excludes'         => 'Load sizing done at site survey. Heavy industrial machinery quoted separately.',
        'price_range_text' => '₦2,200,000 – ₦5,500,000',
        'recommended'      => false,
        'cta_text'         => 'Get business quote',
    ],
];

// ── Services ─────────────────────────────────────────────────
$SERVICES = [
    [
        'title'      => 'New System Install',
        'short_desc' => 'Full solar + inverter + battery system, sized from a proper load assessment. Not guesswork.',
        'icon_key'   => 'install',
        'cta'        => 'Get install quote',
    ],
    [
        'title'      => 'System Upgrade',
        'short_desc' => 'More panels, bigger battery, or a higher-capacity inverter. We work with your existing setup.',
        'icon_key'   => 'upgrade',
        'cta'        => 'Discuss upgrade',
    ],
    [
        'title'      => 'Maintenance & Service',
        'short_desc' => 'Scheduled servicing, battery health checks, panel cleaning, and firmware updates.',
        'icon_key'   => 'maintain',
        'cta'        => 'Book maintenance',
    ],
    [
        'title'      => 'Fault & Repair',
        'short_desc' => 'Inverter not charging? Battery draining fast? We diagnose and fix — any brand.',
        'icon_key'   => 'repair',
        'cta'        => 'Report a fault',
    ],
];

// ── Trust / Proof Points ──────────────────────────────────────
$PROOF_POINTS = [
    ['value' => '5-Year',    'label' => 'Panel Warranty'],
    ['value' => '2-Year',    'label' => 'Workmanship Warranty'],
    ['value' => '48-Hr',     'label' => 'Quote Turnaround'],
    ['value' => '100%',      'label' => 'Load-Assessed Systems'],
];

// ── Trust bullets (hero section) ─────────────────────────────
$TRUST_BULLETS = [
    'Every system is sized from an actual load assessment — not a standard package.',
    '5-year panel warranty. 2-year workmanship warranty. Written before we start.',
    'After-sales support: we pick up when you call after installation.',
];

// ── Warranty & after-sales ────────────────────────────────────
define('WARRANTY_TEXT',
    '5-year warranty on solar panels. 2-year workmanship warranty on all installations. ' .
    'Batteries covered under manufacturer warranty (typically 3–5 years depending on brand).'
);
define('AFTER_SALES_TEXT',
    'We provide 6–18 months of after-sales support depending on package. ' .
    'This includes remote troubleshooting, one scheduled check-in visit, and priority response within 24 hours.'
);

// ── Experience ───────────────────────────────────────────────
define('YEARS_EXPERIENCE', 8);

// ── Equipment brands (plain text — no logos required) ─────────
$EQUIPMENT_BRANDS = [
    'Inverters'  => ['Victron Energy', 'Growatt', 'Luminous', 'Felicity Solar', 'Phocos'],
    'Batteries'  => ['Felicity Lithium', 'Ritar', 'Trojan', 'BMZ (German)'],
    'Panels'     => ['Jinko Solar', 'Canadian Solar', 'Renesola', 'Seraphim'],
];

// ── Gallery images ────────────────────────────────────────────
$GALLERY_IMAGES = [
    ['path' => 'assets/img/install-1.png', 'caption' => 'Rooftop install — Lekki duplex'],
    ['path' => 'assets/img/install-2.png', 'caption' => 'Inverter room — Gbagada office'],
    ['path' => 'assets/img/install-3.png', 'caption' => 'Panel array — Ajah home'],
    ['path' => 'assets/img/install-4.png', 'caption' => 'Battery bank — Ikeja clinic'],
    ['path' => 'assets/img/install-5.png', 'caption' => 'Panel wiring — VI apartment'],
    ['path' => 'assets/img/install-6.png', 'caption' => 'Completed install — Surulere'],
];

// ── Reviews ───────────────────────────────────────────────────
$REVIEWS = [
    [
        'name'     => 'Adewale B.',
        'location' => 'Lekki Phase 1',
        'text'     => 'The team did a full load check before quoting anything. I\'d been told I needed a 5kVA system by two other companies — SunPower correctly sized me to a 3.5kVA and saved me significant money.',
        'rating'   => 5,
    ],
    [
        'name'     => 'Dr. Ngozi A.',
        'location' => 'Gbagada',
        'text'     => 'Running our clinic on solar since they installed. The after-sales support is real — they responded to a query three weeks post-install within two hours. That\'s rare.',
        'rating'   => 5,
    ],
    [
        'name'     => 'Emmanuel T.',
        'location' => 'Ikeja GRA',
        'text'     => 'They installed in one day. Neat cabling, zero mess. My generator hasn\'t started in six weeks.',
        'rating'   => 5,
    ],
    [
        'name'     => 'Mrs. Funmilayo O.',
        'location' => 'Ajah',
        'text'     => 'Got four quotes. SunPower was mid-range. What sold me was the written scope they sent before anything else. Clear parts list, labour included, warranty in writing.',
        'rating'   => 4,
    ],
];

// ── Working Hours ─────────────────────────────────────────────
define('WORKING_HOURS',       'Mon – Sat, 8am – 6pm');
define('WORKING_HOURS_SHORT', 'Mon–Sat 8am–6pm');

// ── Logo ─────────────────────────────────────────────────────
define('LOGO_PATH', '');    // e.g. 'assets/img/logo.svg' — leave empty for text logo
define('LOGO_ALT',  BIZ_NAME . ' logo');

// ── Map ───────────────────────────────────────────────────────
define('ENABLE_MAP',  false);
define('MAP_IFRAME',  '');  // paste full <iframe ...> string if ENABLE_MAP = true

// ── Feature flags ────────────────────────────────────────────
define('ENABLE_FLOATING_CTA',  true);
define('ENABLE_SCROLL_REVEAL', true);
define('ENABLE_CHECKLIST',     true);

// ── Checklist (lead magnet) ───────────────────────────────────
define('CHECKLIST_TITLE', 'Solar System Planning Checklist');
define('CHECKLIST_FOOTER_NOTE',
    'This checklist helps you prepare for your site survey. ' .
    'Bring these answers and your installer will size your system accurately the first time.'
);

$CHECKLIST_SECTIONS = [
    [
        'title' => 'Your Load — What you want to power',
        'items' => [
            'List every electrical device you want the solar system to run',
            'Note the wattage of each device (usually on the label or in the manual)',
            'Mark which devices are critical (must run) vs. nice-to-have',
            'Count how many of each device you have',
            'Note if any devices have a high startup (surge) current — e.g., fridges, ACs, pumps',
        ],
    ],
    [
        'title' => 'Hours of Use',
        'items' => [
            'Estimate how many hours per day each device runs',
            'Identify peak usage periods (morning, evening, or all day)',
            'Note if your usage changes significantly on weekends',
            'Consider whether you want the system to cover 24-hour loads (e.g., freezers)',
        ],
    ],
    [
        'title' => 'Your Current Setup',
        'items' => [
            'What\'s your current power source? (PHCN only / generator / existing inverter / existing solar)',
            'If you have a generator, note its kVA rating',
            'If you have an existing inverter or solar, note the brand and capacity',
            'Are you looking to replace or complement what you have?',
        ],
    ],
    [
        'title' => 'Installation Site',
        'items' => [
            'Is your roof flat, pitched, or accessible for panel mounting?',
            'What is the approximate usable roof area? (Even a rough estimate helps)',
            'Is there shade on the roof between 9am and 3pm? (Shade severely reduces output)',
            'Where would the inverter and battery be located? (Must be ventilated, not in direct sun)',
            'Is there space for a dedicated battery/inverter room or enclosure?',
        ],
    ],
    [
        'title' => 'Budget & Timeline',
        'items' => [
            'What is your approximate budget range?',
            'Are you comfortable with a phased installation (e.g., panels now, more battery later)?',
            'When do you need the system ready?',
            'Do you require financing options? (Ask your installer)',
        ],
    ],
];

// ── Storage ───────────────────────────────────────────────────
define('LEAD_STORAGE_PATH', __DIR__ . '/../storage/leads.json');

// ── Demo mode ────────────────────────────────────────────────
define('ADMIN_DEMO_MODE',  false);
define('DEMO_BANNER_TEXT',
    'Demo Template — Your branding replaces this within 48 hours. ' .
    '<a href="https://wa.me/2348000000000?text=Hi+IdleForged+%E2%80%94+I+want+the+solar+template" ' .
    'target="_blank" rel="noopener" style="color:#fff;font-weight:700;text-decoration:underline;">Get yours →</a>'
);

// ── Utility helpers ───────────────────────────────────────────
function wa_link(string $msg = ''): string {
    $m = $msg ?: 'Hi SunPower Energy — I\'d like to discuss a solar installation.';
    return 'https://wa.me/' . WA_NUMBER . '?text=' . rawurlencode($m);
}

function wa_link_from_form(array $d): string {
    $tpl = WA_PREFILL_TEMPLATE;
    $map = [
        '{name}'        => $d['name']        ?? '',
        '{phone}'       => $d['phone']       ?? '',
        '{location}'    => $d['location']    ?? '',
        '{cust_type}'   => $d['cust_type']   ?? '',
        '{power_setup}' => $d['power_setup'] ?? '',
        '{timeline}'    => $d['timeline']    ?? '',
        '{budget}'      => $d['budget']      ?? '',
        '{survey_date}' => $d['survey_date'] ?? 'Not specified',
        '{notes}'       => $d['notes']       ?? 'None',
    ];
    return 'https://wa.me/' . WA_NUMBER . '?text=' . rawurlencode(str_replace(array_keys($map), $map, $tpl));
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
        'install' => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
        'upgrade' => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="17 11 12 6 7 11"/><line x1="12" y1="6" x2="12" y2="18"/><path d="M5 20h14"/></svg>',
        'maintain'=> '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>',
        'repair'  => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
    ];
    return $icons[$key] ?? $icons['install'];
}
