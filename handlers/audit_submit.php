<?php
require_once __DIR__ . '/../includes/config.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

// Honeypot check
$honeypot = $_POST['website_url_verify'] ?? '';
if (trim($honeypot) !== '') {
    // Silently redirect as if success, don't give bots feedback
    header('Location: ' . BASE_URL . '/audit.php?submitted=1');
    exit;
}

// Rate limit: 5 requests per 5 minutes per IP
$ip      = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$rl_file = sys_get_temp_dir() . '/audit_rl_' . md5($ip) . '.json';
$now     = time();
$window  = 300;
$max_req = 5;
$rl      = ['count' => 0, 'since' => $now];

if (file_exists($rl_file)) {
    $raw = json_decode(file_get_contents($rl_file), true);
    if ($raw && ($now - $raw['since']) < $window) $rl = $raw;
}
if ($rl['count'] >= $max_req) {
    http_response_code(429);
    exit('Too many requests. Please wait a few minutes before submitting again.');
}
$rl['count']++;
file_put_contents($rl_file, json_encode($rl), LOCK_EX);

// Sanitize inputs
function sanitize(string $val): string {
    return htmlspecialchars(trim(strip_tags($val)), ENT_QUOTES, 'UTF-8');
}

$name            = sanitize($_POST['name'] ?? '');
$business_type   = sanitize($_POST['business_type'] ?? '');
$city            = sanitize($_POST['city'] ?? '');
$website_url     = filter_var(trim($_POST['website_url'] ?? ''), FILTER_SANITIZE_URL);
$whatsapp_number = sanitize($_POST['whatsapp_number'] ?? '');
$lead_source     = sanitize($_POST['lead_source'] ?? '');

// Validate required fields
$errors = [];
if (strlen($name) < 2)              $errors[] = 'Name is required.';
if (strlen($business_type) < 2)    $errors[] = 'Business type is required.';
if (strlen($city) < 2)             $errors[] = 'City is required.';
if (strlen($whatsapp_number) < 7)  $errors[] = 'WhatsApp number is required.';

if (!empty($errors)) {
    http_response_code(422);
    exit('Validation error: ' . implode(' ', $errors));
}

// Build record
$record = [
    'ts'              => date('c'),
    'name'            => $name,
    'business_type'   => $business_type,
    'city'            => $city,
    'website_url'     => $website_url ?: null,
    'whatsapp_number' => $whatsapp_number,
    'lead_source'     => $lead_source ?: null,
];

// Storage path, prevent traversal
$storage_dir  = realpath(__DIR__ . '/../storage');
if ($storage_dir === false) {
    // Try to create it
    mkdir(__DIR__ . '/../storage', 0755, true);
    $storage_dir = realpath(__DIR__ . '/../storage');
}

$storage_file = $storage_dir . '/audit_submissions.json';

// Read existing data
$all = [];
if (file_exists($storage_file)) {
    $raw = file_get_contents($storage_file);
    if ($raw) {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) $all = $decoded;
    }
}

// Append and write
$all[] = $record;

$written = file_put_contents(
    $storage_file,
    json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
    LOCK_EX
);

if ($written === false) {
    http_response_code(500);
    exit('Storage error. Please try again or contact us directly on WhatsApp.');
}

// Redirect to success
header('Location: ' . BASE_URL . '/audit.php?submitted=1');
exit;
