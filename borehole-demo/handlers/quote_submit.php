<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$cfg = __DIR__ . '/../config/config.php';
if (!file_exists($cfg)) {
    echo json_encode(['ok' => false, 'error' => 'Config not found']);
    exit;
}
require_once $cfg;

// ── Honeypot ──────────────────────────────────────────────
if (trim($_POST['website_verify'] ?? '') !== '') {
    echo json_encode(['ok' => true, 'wa_link' => wa_link()]);
    exit;
}

// ── Rate limit ────────────────────────────────────────────
$ip      = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$rl_file = sys_get_temp_dir() . '/bh_rl_' . md5($ip) . '.json';
$now     = time();
$window  = 300;
$max_req = 5;
$rl      = ['count' => 0, 'since' => $now];

if (file_exists($rl_file)) {
    $raw = json_decode(file_get_contents($rl_file), true);
    if ($raw && ($now - $raw['since']) < $window) $rl = $raw;
}
if ($rl['count'] >= $max_req) {
    echo json_encode(['ok' => false, 'error' => 'Too many requests. Try again shortly.']);
    exit;
}
$rl['count']++;
file_put_contents($rl_file, json_encode($rl), LOCK_EX);

// ── Helpers ───────────────────────────────────────────────
function clean(string $v, int $max = 200): string {
    return substr(trim(strip_tags($v)), 0, $max);
}
function cln(string $v, int $max = 200): string {
    return htmlspecialchars(clean($v, $max), ENT_QUOTES, 'UTF-8');
}

// ── Required fields ───────────────────────────────────────
$required = ['q_name', 'q_phone', 'q_location', 'q_prop_type', 'q_purpose', 'q_water_status', 'q_timeline'];
foreach ($required as $f) {
    if (empty(trim($_POST[$f] ?? ''))) {
        echo json_encode(['ok' => false, 'error' => "Missing: $f"]);
        exit;
    }
}

$phone = clean($_POST['q_phone'] ?? '');
if (!preg_match('/^[\d\s+\-()\+]{7,20}$/', $phone)) {
    echo json_encode(['ok' => false, 'error' => 'Invalid phone number.']);
    exit;
}

// ── Checkboxes ────────────────────────────────────────────
$extras = [];
if (!empty($_POST['q_extras']) && is_array($_POST['q_extras'])) {
    foreach ($_POST['q_extras'] as $item) {
        $extras[] = cln($item, 40);
    }
}

// ── Build record ──────────────────────────────────────────
$record = [
    'ts'          => date('c'),
    'ip'          => $ip,
    'ua'          => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 200),
    'name'        => cln($_POST['q_name']         ?? ''),
    'phone'       => $phone,
    'location'    => cln($_POST['q_location']     ?? ''),
    'prop_type'   => cln($_POST['q_prop_type']    ?? ''),
    'purpose'     => cln($_POST['q_purpose']      ?? ''),
    'water_status'=> cln($_POST['q_water_status'] ?? ''),
    'access'      => cln($_POST['q_access']       ?? ''),
    'plot_size'   => cln($_POST['q_plot_size']    ?? ''),
    'extras'      => $extras,
    'timeline'    => cln($_POST['q_timeline']     ?? ''),
    'survey_date' => cln($_POST['q_survey_date']  ?? ''),
    'notes'       => cln($_POST['q_notes']        ?? '', 600),
];

// ── Write to JSON ─────────────────────────────────────────
$storage = LEAD_STORAGE_PATH;
$dir     = dirname($storage);
if (!is_dir($dir)) mkdir($dir, 0755, true);

$all = [];
if (file_exists($storage)) {
    $raw = file_get_contents($storage);
    if ($raw) { $d = json_decode($raw, true); if (is_array($d)) $all = $d; }
}
$all[] = $record;
file_put_contents($storage, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);

// ── WA deep link ──────────────────────────────────────────
$wa_link = wa_link_from_form([
    'name'        => $record['name'],
    'phone'       => $record['phone'],
    'location'    => $record['location'],
    'prop_type'   => $record['prop_type'],
    'purpose'     => $record['purpose'],
    'water_status'=> $record['water_status'],
    'access'      => $record['access'],
    'timeline'    => $record['timeline'],
    'survey_date' => $record['survey_date'] ?: 'Not specified',
    'notes'       => $record['notes'] ?: 'None',
]);

echo json_encode(['ok' => true, 'wa_link' => $wa_link]);
exit;
