<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
  exit;
}

require_once __DIR__ . '/../config/config.php';

// ── Honeypot check ────────────────────────────────────────
$hp = trim($_POST['website_verify'] ?? '');
if ($hp !== '') {
  // silently OK to bots
  echo json_encode(['ok' => true, 'wa_link' => wa_link()]);
  exit;
}

// ── Rate limit (simple IP + file based) ──────────────────
$ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$rate_file = sys_get_temp_dir() . '/roofdemo_rl_' . md5($ip) . '.json';
$now = time();
$window = 300; // 5 minutes
$max_reqs = 5;

$rate_data = ['count' => 0, 'since' => $now];
if (file_exists($rate_file)) {
  $rd = json_decode(file_get_contents($rate_file), true);
  if ($rd && ($now - $rd['since']) < $window) {
    $rate_data = $rd;
  }
}
if ($rate_data['count'] >= $max_reqs) {
  echo json_encode(['ok' => false, 'error' => 'Too many requests. Please try again shortly.']);
  exit;
}
$rate_data['count']++;
file_put_contents($rate_file, json_encode($rate_data), LOCK_EX);

// ── Sanitize helpers ──────────────────────────────────────
function clean(string $val, int $max = 200): string {
  return substr(trim(strip_tags($val)), 0, $max);
}
function clean_safe(string $val, int $max = 200): string {
  return htmlspecialchars(clean($val, $max), ENT_QUOTES, 'UTF-8');
}

// ── Validate & collect ────────────────────────────────────
$required = ['q_name', 'q_phone', 'q_location', 'q_job', 'q_rooftype', 'q_urgency'];
$errors = [];
foreach ($required as $field) {
  if (empty(trim($_POST[$field] ?? ''))) {
    $errors[] = $field;
  }
}
if ($errors) {
  echo json_encode(['ok' => false, 'error' => 'Missing required fields: ' . implode(', ', $errors)]);
  exit;
}

// Phone basic validation
$phone = clean($_POST['q_phone'] ?? '');
if (!preg_match('/^[\d\s+\-()\+]{7,20}$/', $phone)) {
  echo json_encode(['ok' => false, 'error' => 'Invalid phone number.']);
  exit;
}

$data = [
  'ts'         => date('c'),
  'ip'         => $ip,
  'ua'         => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 200),
  'name'       => clean_safe($_POST['q_name']     ?? ''),
  'phone'      => clean($_POST['q_phone']         ?? ''),
  'location'   => clean_safe($_POST['q_location'] ?? ''),
  'job_type'   => clean_safe($_POST['q_job']      ?? ''),
  'roof_type'  => clean_safe($_POST['q_rooftype'] ?? ''),
  'urgency'    => clean_safe($_POST['q_urgency']  ?? ''),
  'notes'      => clean_safe($_POST['q_notes']    ?? '', 500),
];

// ── Write to JSON store ────────────────────────────────────
$storage = LEAD_STORAGE_PATH;
$dir = dirname($storage);

if (!is_dir($dir)) {
  mkdir($dir, 0755, true);
}

// Prevent path traversal
$real_dir = realpath($dir);
if ($real_dir === false || strpos($real_dir, realpath(__DIR__ . '/..')) !== 0) {
  echo json_encode(['ok' => false, 'error' => 'Storage configuration error.']);
  exit;
}

$all_leads = [];
if (file_exists($storage)) {
  $raw = file_get_contents($storage);
  if ($raw) {
    $decoded = json_decode($raw, true);
    if (is_array($decoded)) $all_leads = $decoded;
  }
}
$all_leads[] = $data;

$written = file_put_contents(
  $storage,
  json_encode($all_leads, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
  LOCK_EX
);

if ($written === false) {
  // Still return OK to user; don't break UX over storage issue
  error_log('ProRoof lead storage failed: ' . $storage);
}

// ── Build WA link ─────────────────────────────────────────
$wa_link = wa_link_from_form($data);

echo json_encode(['ok' => true, 'wa_link' => $wa_link]);
exit;
