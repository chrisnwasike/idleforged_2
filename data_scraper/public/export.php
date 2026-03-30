<?php
/**
 * export.php — CSV Export for Filtered Leads
 *
 * Exports the current filtered lead list as a downloadable CSV.
 * Accepts the same GET parameters as the dashboard filters.
 * All data is sanitised before output.
 */

$root = dirname(__DIR__);
require_once $root . '/config/config.php';
require_once $root . '/classes/Database.php';
require_once $root . '/classes/LeadManager.php';
require_once $root . '/utils/helpers.php';

// ─── Read Filters from GET (same as dashboard) ────────────────────────────────

$filters = [
    'no_website'  => !empty($_GET['no_website']),
    'has_phone'   => !empty($_GET['has_phone']),
    'min_rating'  => isset($_GET['min_rating'])  ? trim($_GET['min_rating'])  : '',
    'min_reviews' => isset($_GET['min_reviews']) ? trim($_GET['min_reviews']) : '',
    'area'        => isset($_GET['area'])        ? trim($_GET['area'])        : '',
    'tier'        => isset($_GET['tier'])        ? trim($_GET['tier'])        : '',
    'status'      => isset($_GET['status'])      ? trim($_GET['status'])      : '',
];

// Validate tier and status against whitelists
$validTiers    = ['', 'high', 'mid', 'low'];
$validStatuses = ['', 'new', 'contacted', 'closed', 'dead'];

if (!in_array($filters['tier'],   $validTiers,    true)) $filters['tier']   = '';
if (!in_array($filters['status'], $validStatuses, true)) $filters['status'] = '';

// ─── Fetch Data ───────────────────────────────────────────────────────────────

$db      = Database::getInstance();
$manager = new LeadManager($db);

// Export all matching rows (no pagination limit)
$leads = $manager->getLeads($filters, limit: 5000, offset: 0);

// ─── Output CSV ───────────────────────────────────────────────────────────────

$filename = 'salon_leads_' . date('Ymd_His') . '.csv';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// UTF-8 BOM so Excel opens it correctly
echo "\xEF\xBB\xBF";

$out = fopen('php://output', 'w');

// ─── Header Row ───────────────────────────────────────────────────────────────
fputcsv($out, [
    'Name',
    'Area',
    'Address',
    'Rating',
    'Reviews',
    'Phone (Display)',
    'Phone (E.164)',
    'WhatsApp Link',
    'Website',
    'Google Maps',
    'Has Website',
    'Has Phone',
    'Lead Score',
    'Tier',
    'Status',
    'Notes',
    'Date Added',
]);

// ─── Data Rows ────────────────────────────────────────────────────────────────
foreach ($leads as $lead) {
    $phoneE164   = $lead['phone'] ?? '';
    $waUrl       = $phoneE164 !== '' ? waLink($phoneE164) ?? '' : '';
    $displayPhone = formatPhoneDisplay($phoneE164);

    fputcsv($out, [
        $lead['name']       ?? '',
        $lead['area']       ?? '',
        $lead['address']    ?? '',
        $lead['rating']     ?? '',
        $lead['reviews']    ?? 0,
        $displayPhone,
        $phoneE164,
        $waUrl,
        $lead['website']    ?? '',
        $lead['google_url'] ?? '',
        $lead['has_website'] ? 'Yes' : 'No',
        $lead['has_phone']   ? 'Yes' : 'No',
        $lead['lead_score'] ?? 0,
        ucfirst($lead['tier']   ?? ''),
        ucfirst($lead['status'] ?? ''),
        $lead['notes']      ?? '',
        $lead['created_at'] ?? '',
    ]);
}

fclose($out);
exit;
