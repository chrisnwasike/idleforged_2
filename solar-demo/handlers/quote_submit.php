<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

// Load config from two levels up (handlers/ → root → config/)
$cfg = __DIR__ . '/../config/config.php';
if (!file_exists($cfg)) {
    echo json_encode(['ok' => false, 'error' => 'Config not found']);
    exit;
}
require_once $cfg;

// ── Honeypot ─────────────────────────────────────────────
if (trim($_POST['website_verify'] ?? '') !== '') {
    echo json_encode(['ok' => true, 'wa_link' => wa_link()]);
    exit;
}

// ── Rate limit (IP-based, file-based) ────────────────────
$ip        = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$rl_file   = sys_get_temp_dir() . '/solar_rl_' . md5($ip) . '.json';
$now       = time();
$window    = 300; // 5 minutes
$max_req   = 5;
$rl        = ['count' => 0, 'since' => $now];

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
function clean_safe(string $v, int $max = 200): string {
    return htmlspecialchars(clean($v, $max), ENT_QUOTES, 'UTF-8');
}

// ── Required field validation ─────────────────────────────
$required = ['q_name', 'q_phone', 'q_location', 'q_cust_type', 'q_power_setup', 'q_timeline'];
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

// ── Collect checkboxes ────────────────────────────────────
$to_power = [];
if (!empty($_POST['q_to_power']) && is_array($_POST['q_to_power'])) {
    foreach ($_POST['q_to_power'] as $item) {
        $to_power[] = clean_safe($item, 40);
    }
}

// ── Build record ──────────────────────────────────────────
$record = [
    'ts'          => date('c'),
    'ip'          => $ip,
    'ua'          => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 200),
    'name'        => clean_safe($_POST['q_name']         ?? ''),
    'phone'       => $phone,
    'location'    => clean_safe($_POST['q_location']     ?? ''),
    'cust_type'   => clean_safe($_POST['q_cust_type']    ?? ''),
    'power_setup' => clean_safe($_POST['q_power_setup']  ?? ''),
    'to_power'    => $to_power,
    'ac_count'    => clean_safe($_POST['q_ac_count']     ?? ''),
    'budget'      => clean_safe($_POST['q_budget']       ?? ''),
    'timeline'    => clean_safe($_POST['q_timeline']     ?? ''),
    'survey_date' => clean_safe($_POST['q_survey_date']  ?? ''),
    'notes'       => clean_safe($_POST['q_notes']        ?? '', 600),
];

// ── Write to JSON storage ─────────────────────────────────
$storage = LEAD_STORAGE_PATH;
$dir     = dirname($storage);

if (!is_dir($dir)) mkdir($dir, 0755, true);

$real_dir  = realpath($dir);
$real_root = realpath(__DIR__ . '/..');
if ($real_dir === false || ($real_root !== false && strpos($real_dir, $real_root) !== 0)) {
    error_log('Solar demo: suspicious storage path: ' . $storage);
    // Still proceed — don't break UX
}

$all = [];
if (file_exists($storage)) {
    $raw = file_get_contents($storage);
    if ($raw) { $d = json_decode($raw, true); if (is_array($d)) $all = $d; }
}
$all[] = $record;
file_put_contents($storage, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);

// ── Build WA link ─────────────────────────────────────────
$wa_link = wa_link_from_form([
    'name'        => $record['name'],
    'phone'       => $record['phone'],
    'location'    => $record['location'],
    'cust_type'   => $record['cust_type'],
    'power_setup' => $record['power_setup'],
    'timeline'    => $record['timeline'],
    'budget'      => $record['budget'],
    'survey_date' => $record['survey_date'] ?: 'Not specified',
    'notes'       => $record['notes'] ?: 'None',
]);

echo json_encode(['ok' => true, 'wa_link' => $wa_link]);
exit;
