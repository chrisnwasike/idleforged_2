<?php
/**
 * ============================================================
 * BOREHOLE DEMO TEMPLATE — MASTER CONFIG
 * ============================================================
 * Edit ONLY this file to customize for any client.
 * No markup changes required for standard customization.
 * ============================================================
 */

// ── Business Identity ─────────────────────────────────────
define('BIZ_NAME',          'DeepWell Drillers');
define('BIZ_TAGLINE',       'Borehole drilling with proper site survey, full casing, and written scope. Serving Lagos since 2011.');
define('BIZ_EMAIL',         'info@deepwelldrillers.ng');
define('BIZ_PHONE',         '+234 901 800 4458');
define('BIZ_PHONE_DISPLAY', '0901 800 4458');

// ── WhatsApp ──────────────────────────────────────────────
// Digits only, international format, no + or spaces
define('WA_NUMBER', '2349018004458');

// Template variables: {name} {phone} {location} {prop_type}
// {purpose} {water_status} {access} {timeline} {survey_date} {notes}
define('WA_PREFILL_TEMPLATE',
    "Hi DeepWell Drillers, I'd like a borehole quote.\n" .
    "Name: {name}\nPhone: {phone}\nLocation: {location}\n" .
    "Property type: {prop_type}\nPurpose: {purpose}\n" .
    "Current water setup: {water_status}\nRig access: {access}\n" .
    "Timeline: {timeline}\nSurvey date: {survey_date}\n" .
    "Notes: {notes}"
);

// ── Location ──────────────────────────────────────────────
define('PRIMARY_CITY', 'Lagos');

$SERVICE_AREAS = [
    'Lekki', 'Victoria Island', 'Ikoyi', 'Ajah', 'Sangotedo',
    'Ikeja', 'Surulere', 'Yaba', 'Gbagada', 'Maryland',
    'Magodo', 'Ojota', 'Agege', 'Alimosho',
    'Badagry', 'Ikorodu', 'Epe', 'Ibeju-Lekki',
];

// ── Services ──────────────────────────────────────────────
$SERVICES = [
    [
        'title'      => 'New Borehole Drilling',
        'short_desc' => 'Site survey, drilling to required depth, steel or PVC casing, gravel pack, and development. Scope confirmed in writing before we start.',
        'icon_key'   => 'drill',
        'cta'        => 'Get drilling quote',
    ],
    [
        'title'      => 'Borehole Rehabilitation',
        'short_desc' => 'Old or low-yield borehole? We diagnose, flush, develop, and restore. Camera inspection available. Pump replacement included if needed.',
        'icon_key'   => 'rehab',
        'cta'        => 'Discuss rehabilitation',
    ],
    [
        'title'      => 'Pump Supply & Installation',
        'short_desc' => 'Submersible or surface pump, correctly sized for your borehole depth and demand. Wiring, panel, and pressure testing included.',
        'icon_key'   => 'pump',
        'cta'        => 'Get pump quote',
    ],
    [
        'title'      => 'Storage Tank Setup',
        'short_desc' => 'Overhead tank, ground-level reservoir, or both — with piping, valve fittings, and overflow protection. Connected to your pump system.',
        'icon_key'   => 'tank',
        'cta'        => 'Discuss tank setup',
    ],
    [
        'title'      => 'Water Treatment & Filtration',
        'short_desc' => 'Iron removal filters, sediment filters, UV treatment, and water quality testing. Recommended where water test shows elevated parameters.',
        'icon_key'   => 'filter',
        'cta'        => 'Ask about filtration',
    ],
];

// ── Process steps ─────────────────────────────────────────
$PROCESS_STEPS = [
    [
        'title' => 'Site Survey',
        'desc'  => 'We visit the site to assess geology, access constraints, proximity to septic systems, and expected depth range. This determines your quote.',
        'icon'  => 'survey',
    ],
    [
        'title' => 'Drilling',
        'desc'  => 'We mobilise the rig and drill to the agreed scope depth. Formation samples are observed throughout. Depth may be adjusted if geology requires.',
        'icon'  => 'drill',
    ],
    [
        'title' => 'Casing & Gravel Pack',
        'desc'  => 'Steel or high-grade PVC casing is installed and grouted at surface. A gravel pack around the screen section prevents sand ingress.',
        'icon'  => 'casing',
    ],
    [
        'title' => 'Borehole Flushing',
        'desc'  => 'The borehole is flushed thoroughly to remove drilling fluid and fine particles before any pump installation begins.',
        'icon'  => 'flush',
    ],
    [
        'title' => 'Test Pumping',
        'desc'  => 'A test pump is run to measure yield and observe water recovery. Results inform pump selection and confirm whether water treatment is needed.',
        'icon'  => 'test',
    ],
    [
        'title' => 'Pump Installation',
        'desc'  => 'Permanent pump installed, wired, and pressure-tested. We walk you through operation and provide a written handover document.',
        'icon'  => 'pump',
    ],
];

// ── Scope clarity ─────────────────────────────────────────
$SCOPE_INCLUDED = [
    'Site survey and written quote before mobilisation',
    'Drilling to quoted scope depth',
    'Steel or PVC casing (type specified in quote)',
    'Gravel pack and surface grouting',
    'Borehole flushing and development',
    'Test pumping with basic yield observation',
    'Final site clean-up and soil reinstatement',
    'Written handover document',
];

$SCOPE_EXCLUDED = [
    'Permanent pump supply and installation (unless quoted)',
    'Overhead tank or storage (unless quoted)',
    'Electrical wiring and switchgear beyond pump panel',
    'Water treatment / filtration systems',
    'Permits or government approvals (we advise; client arranges)',
    'Repairs to existing plumbing',
];

$SCOPE_VARIABLES = [
    'Geology varies — harder rock or unexpected formations may increase drilling time',
    'Required depth may increase if water-bearing zone is deeper than expected',
    'If site access requires special rig configuration, mobilisation cost may differ',
    'Water quality test results may indicate need for filtration (quoted separately)',
];

// ── Responsible drilling notes ────────────────────────────
define('DRILLING_NOTES',
    'Depth and water yield depend on local geology, which varies across Lagos. ' .
    'We cannot guarantee a specific yield before drilling. ' .
    'Our site survey helps estimate likely depth and reduces risk — but drilling always carries some uncertainty. ' .
    'We explain this clearly before you commit.'
);

// ── Equipment list ────────────────────────────────────────
$EQUIPMENT_LIST = [
    'Rotary or DTH (down-the-hole hammer) drilling rig',
    'Steel and UPVC casing materials (BS/ISO rated)',
    'Bridge-slot or wire-wound screens',
    'Gravel pack aggregate (washed and graded)',
    'Air compressor for air-flush development',
    'Submersible test pump + flow measurement equipment',
    'Water quality test kit (basic field test)',
    'GPS and depth measurement tools',
];

define('EQUIPMENT_NOTE',
    'Our rig requires clear access of approximately 3–4 metres width. ' .
    'We assess access during site survey and advise accordingly. ' .
    'Safety barriers are set up around the drill site during operation.'
);

// ── Trust / Proof Points ──────────────────────────────────
$PROOF_POINTS = [
    ['value' => '13+ Yrs',  'label' => 'Drilling Experience'],
    ['value' => 'Written',  'label' => 'Scope Before Mobilisation'],
    ['value' => '100%',     'label' => 'Sites Test-Pumped'],
    ['value' => '6-Mo.',    'label' => 'Workmanship Cover'],
];

// ── Trust bullets (hero) ─────────────────────────────────
$TRUST_BULLETS = [
    'Written scope and quote before any mobilisation — no surprises on the bill.',
    'Every borehole is flushed, developed, and test-pumped before handover.',
    'After-sales support: pump faults, servicing, and water quality follow-ups.',
];

// ── Warranty & after-sales ────────────────────────────────
define('WARRANTY_TEXT',
    '6-month workmanship warranty on all drilling and installation work. ' .
    'Pump manufacturer warranty passed through to you. ' .
    'Casing integrity guaranteed for life of the installation if properly maintained.'
);
define('AFTER_SALES_TEXT',
    'We are reachable after installation for pump faults, servicing, water quality concerns, and borehole rehabilitation advice. ' .
    'We do not disappear after handover.'
);

// ── Years experience ──────────────────────────────────────
define('YEARS_EXPERIENCE', 13);

// ── Gallery images ────────────────────────────────────────
$GALLERY_IMAGES = [
    ['path' => 'assets/img/rig-1.png',    'caption' => 'Rig mobilisation — Lekki'],
    ['path' => 'assets/img/rig-2.png',    'caption' => 'Drilling in progress — Gbagada'],
    ['path' => 'assets/img/rig-3.png',    'caption' => 'Casing installation — Ajah'],
    ['path' => 'assets/img/pump-1.png',   'caption' => 'Submersible pump install — VI'],
    ['path' => 'assets/img/tank-1.png',   'caption' => 'Tank & piping — Ikeja'],
    ['path' => 'assets/img/test-1.png',   'caption' => 'Test pumping — Surulere'],
    ['path' => 'assets/img/casting-1.png', 'caption' => 'Casing detail — Ikoyi'],
    ['path' => 'assets/img/complete-1.png','caption' => 'Completed borehole — Maryland'],
];

// ── Reviews ───────────────────────────────────────────────
$REVIEWS = [
    [
        'name'     => 'Engr. Olawale T.',
        'location' => 'Lekki Phase 1',
        'text'     => 'They came to survey before quoting anything. The quote was detailed — every line item explained. Drilling took two days, test pumping done properly, and I got a written handover. That\'s how it should be done.',
        'rating'   => 5,
    ],
    [
        'name'     => 'Mrs. Adaobi N.',
        'location' => 'Gbagada',
        'text'     => 'My old borehole had almost stopped yielding. DeepWell came, diagnosed a silted screen, rehabilitated it, and installed a new pump. Water is strong again. Honest people.',
        'rating'   => 5,
    ],
    [
        'name'     => 'Mr. Segun F.',
        'location' => 'Ajah',
        'text'     => 'Three drillers quoted me. Two gave me prices without seeing my site. DeepWell did the survey, explained that my area had harder rock, and gave a fair range. No surprises during drilling.',
        'rating'   => 5,
    ],
    [
        'name'     => 'Clinic Manager, Ikeja',
        'location' => 'Ikeja GRA',
        'text'     => 'We needed reliable water for our clinic. The team worked on a weekend to minimise disruption. Pump has been running cleanly for eight months.',
        'rating'   => 4,
    ],
];

// ── Working Hours ─────────────────────────────────────────
define('WORKING_HOURS',       'Mon – Sat, 7am – 6pm');
define('WORKING_HOURS_SHORT', 'Mon–Sat 7am–6pm');

// ── Logo ─────────────────────────────────────────────────
define('LOGO_PATH', '');   // e.g. 'assets/img/logo.svg' — leave empty for text logo
define('LOGO_ALT',  BIZ_NAME . ' logo');

// ── Map ───────────────────────────────────────────────────
define('ENABLE_MAP',  false);
define('MAP_IFRAME',  '');  // paste full <iframe ...> string if ENABLE_MAP = true

// ── Feature flags ─────────────────────────────────────────
define('ENABLE_FLOATING_CTA',  true);
define('ENABLE_SCROLL_REVEAL', true);
define('ENABLE_CHECKLIST',     true);

// ── Checklist ─────────────────────────────────────────────
define('CHECKLIST_TITLE', 'Borehole Site Readiness Checklist');
define('CHECKLIST_FOOTER_NOTE',
    'Bringing clear answers to these questions will help your driller give a more accurate quote ' .
    'and reduce the chance of delays or additional costs on site.'
);

$CHECKLIST_SECTIONS = [
    [
        'title' => 'Site Access',
        'items' => [
            'Is there a clear, direct route into the compound for a truck or rig?',
            'Estimate the width of the narrowest entry point (gate, passage, or gap)',
            'Is the ground stable enough for heavy equipment? (mud, soft sand, slopes)',
            'Are there overhead obstructions — cables, trees, low structures?',
            'Where is the nearest point the rig can park if it cannot enter fully?',
        ],
    ],
    [
        'title' => 'Proposed Drilling Location',
        'items' => [
            'Where on the plot do you want the borehole? (front, back, side)',
            'Is there space of at least 3–4 metres width around the proposed spot?',
            'How far is the proposed location from your septic tank or soakaway? (aim for 15m+ distance as a general guide — confirm with your driller)',
            'How far from the nearest building foundation?',
            'Is the ground surface compacted, tiled, or bare earth?',
        ],
    ],
    [
        'title' => 'Power & Existing Infrastructure',
        'items' => [
            'Is there an existing mains power supply on the property?',
            'What is the power source (single phase / three phase)?',
            'Do you have a generator? What is its kVA rating?',
            'Is there an existing overhead tank or ground-level storage tank?',
            'Is there an existing borehole (even if not working)?',
            'Where will the pump control panel be mounted?',
        ],
    ],
    [
        'title' => 'Water Use & Expectations',
        'items' => [
            'How many people live or work at the property?',
            'What will the water be used for? (Domestic only / cooking + drinking / irrigation / industrial)',
            'Do you need the water to reach overhead tanks? (affects pump selection)',
            'What is your average daily water usage estimate, if known?',
            'Have you had a water quality test done before? Any known issues (iron, smell, colour)?',
        ],
    ],
    [
        'title' => 'Budget & Timeline',
        'items' => [
            'Do you have a budget range in mind?',
            'Are you looking for drilling only, or pump and tank included?',
            'When do you need the borehole operational by?',
            'Can the site be accessed on weekdays, weekends, or both?',
            'Is there someone on-site who can liaise with the drilling team during work?',
        ],
    ],
];

// ── Storage ───────────────────────────────────────────────
define('LEAD_STORAGE_PATH', __DIR__ . '/../storage/leads.json');

// ── Demo mode ─────────────────────────────────────────────
define('ADMIN_DEMO_MODE',  false);
define('DEMO_BANNER_TEXT',
    'Demo Template — Your branding replaces this within 48 hours. ' .
    '<a href="https://wa.me/2348000000000?text=Hi+IdeaForge+%E2%80%94+I+want+the+borehole+template" ' .
    'target="_blank" rel="noopener" style="color:#fff;font-weight:700;text-decoration:underline;">Get yours →</a>'
);

// ── Utility helpers ───────────────────────────────────────
function wa_link(string $msg = ''): string {
    $m = $msg ?: 'Hi DeepWell Drillers — I\'d like to discuss a borehole project.';
    return 'https://wa.me/' . WA_NUMBER . '?text=' . rawurlencode($m);
}

function wa_link_from_form(array $d): string {
    $tpl = WA_PREFILL_TEMPLATE;
    $map = [
        '{name}'        => $d['name']        ?? '',
        '{phone}'       => $d['phone']       ?? '',
        '{location}'    => $d['location']    ?? '',
        '{prop_type}'   => $d['prop_type']   ?? '',
        '{purpose}'     => $d['purpose']     ?? '',
        '{water_status}'=> $d['water_status']?? '',
        '{access}'      => $d['access']      ?? '',
        '{timeline}'    => $d['timeline']    ?? '',
        '{survey_date}' => $d['survey_date'] ?? 'Not specified',
        '{notes}'       => $d['notes']       ?? 'None',
    ];
    return 'https://wa.me/' . WA_NUMBER . '?text=' . rawurlencode(str_replace(array_keys($map), $map, $tpl));
}

function stars_svg(int $n): string {
    $o = '<span class="stars" aria-label="' . $n . ' out of 5 stars" role="img">';
    for ($i = 1; $i <= 5; $i++) {
        $f = $i <= $n ? '#FBBF24' : '#D1D5DB';
        $o .= '<svg width="14" height="14" viewBox="0 0 24 24" fill="' . $f . '" aria-hidden="true">'
            . '<path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>'
            . '</svg>';
    }
    return $o . '</span>';
}

function s(string $v): string {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

function _wa_icon(int $sz = 16): string {
    return '<svg width="'.$sz.'" height="'.$sz.'" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>';
}

function _call_icon(int $sz = 16): string {
    return '<svg width="'.$sz.'" height="'.$sz.'" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>';
}

function svc_icon(string $k): string {
    $m = [
        'drill'  => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="2" x2="12" y2="22"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>',
        'rehab'  => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/></svg>',
        'pump'   => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22V12"/><path d="M5 12H2a10 10 0 0020 0h-3"/><circle cx="12" cy="7" r="5"/></svg>',
        'tank'   => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h18M3 17h18"/><rect x="3" y="7" width="18" height="10" rx="2"/><line x1="12" y1="17" x2="12" y2="21"/><line x1="8" y1="21" x2="16" y2="21"/></svg>',
        'filter' => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>',
    ];
    return $m[$k] ?? $m['drill'];
}

function proc_icon(string $k): string {
    $m = [
        'survey' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
        'drill'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="2" x2="12" y2="22"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>',
        'casing' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="2" width="8" height="20" rx="2"/><line x1="12" y1="2" x2="12" y2="22"/></svg>',
        'flush'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.69l5.66 5.66a8 8 0 11-11.31 0z"/></svg>',
        'test'   => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v11a2 2 0 002 2h8a2 2 0 002-2V9m-9 0h10"/></svg>',
        'pump'   => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22V12"/><path d="M5 12H2a10 10 0 0020 0h-3"/><circle cx="12" cy="7" r="5"/></svg>',
    ];
    return $m[$k] ?? $m['survey'];
}
