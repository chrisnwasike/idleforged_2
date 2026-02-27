<?php
require_once __DIR__ . '/../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

// Honeypot
$honeypot = $_POST['website_url_verify'] ?? '';
if (trim($honeypot) !== '') {
    header('Location: ' . BASE_URL . '/contact.php?submitted=1');
    exit;
}

function sanitize(string $val): string {
    return htmlspecialchars(trim(strip_tags($val)), ENT_QUOTES, 'UTF-8');
}

$name            = sanitize($_POST['name'] ?? '');
$business_type   = sanitize($_POST['business_type'] ?? '');
$city            = sanitize($_POST['city'] ?? '');
$whatsapp_number = sanitize($_POST['whatsapp_number'] ?? '');
$monthly_ad_spend = sanitize($_POST['monthly_ad_spend'] ?? '');

$errors = [];
if (strlen($name) < 2)             $errors[] = 'Name is required.';
if (strlen($business_type) < 2)    $errors[] = 'Business type is required.';
if (strlen($city) < 2)             $errors[] = 'City is required.';
if (strlen($whatsapp_number) < 7)  $errors[] = 'WhatsApp number is required.';

if (!empty($errors)) {
    http_response_code(422);
    exit('Validation error: ' . implode(' ', $errors));
}

$record = [
    'ts'               => date('c'),
    'name'             => $name,
    'business_type'    => $business_type,
    'city'             => $city,
    'whatsapp_number'  => $whatsapp_number,
    'monthly_ad_spend' => $monthly_ad_spend ?: null,
];

$storage_dir = realpath(__DIR__ . '/../storage');
if ($storage_dir === false) {
    mkdir(__DIR__ . '/../storage', 0755, true);
    $storage_dir = realpath(__DIR__ . '/../storage');
}

$storage_file = $storage_dir . '/contact_submissions.json';

$all = [];
if (file_exists($storage_file)) {
    $raw = file_get_contents($storage_file);
    if ($raw) {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) $all = $decoded;
    }
}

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

header('Location: ' . BASE_URL . '/contact.php?submitted=1');
exit;
