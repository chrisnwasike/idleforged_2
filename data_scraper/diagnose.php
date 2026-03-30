<?php
/**
 * diagnose.php — API Key Diagnostic Tool
 *
 * Run from CLI:
 *   php cron/diagnose.php
 *
 * Tests each possible cause of REQUEST_DENIED in order.
 */

$root = dirname(__DIR__);
require_once $root . '/config/config.php';

if (PHP_SAPI !== 'cli') {
    echo "Run from CLI only: php cron/diagnose.php\n";
    exit(1);
}

$key = GOOGLE_API_KEY;

echo "\n";
echo "══════════════════════════════════════════════════════\n";
echo "  Salon Prospecting Engine — API Key Diagnostics\n";
echo "══════════════════════════════════════════════════════\n\n";

// ── CHECK 1: Key is not placeholder ─────────────────────────────────────────
echo "CHECK 1: API key is configured\n";
if ($key === 'YOUR_GOOGLE_PLACES_API_KEY_HERE' || trim($key) === '') {
    echo "  ✗ FAIL — Key is still the placeholder value.\n";
    echo "  → Open config/config.php and set your real Google API key.\n\n";
    exit(1);
}
echo "  ✓ Key is set (" . substr($key, 0, 8) . "...)\n\n";

// ── CHECK 2: cURL is available ───────────────────────────────────────────────
echo "CHECK 2: cURL extension\n";
if (!function_exists('curl_init')) {
    echo "  ✗ FAIL — cURL is not available in this PHP install.\n";
    echo "  → Install: sudo apt install php-curl  (or enable extension=curl in php.ini)\n\n";
    exit(1);
}
echo "  ✓ cURL is available\n\n";

// ── CHECK 3: Can reach Google at all ─────────────────────────────────────────
echo "CHECK 3: Network connectivity to Google\n";
$ch = curl_init('https://maps.googleapis.com/');
curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8, CURLOPT_NOBODY => true]);
curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr  = curl_errno($ch);
curl_close($ch);

if ($curlErr !== 0 || $httpCode === 0) {
    echo "  ✗ FAIL — Cannot reach maps.googleapis.com (cURL error #{$curlErr})\n";
    echo "  → Check your server's outbound firewall / DNS settings.\n\n";
    exit(1);
}
echo "  ✓ Reached maps.googleapis.com (HTTP {$httpCode})\n\n";

// ── CHECK 4: Geocoding API test (simplest key check) ─────────────────────────
echo "CHECK 4: Key validity — Geocoding API test\n";
$geoUrl = 'https://maps.googleapis.com/maps/api/geocode/json?address=Lagos&key=' . urlencode($key);
$raw    = file_get_contents($geoUrl);
$geo    = json_decode($raw, true);
$geoStatus = $geo['status'] ?? 'NULL';

echo "  Status: {$geoStatus}\n";
if (isset($geo['error_message'])) {
    echo "  Error message: " . $geo['error_message'] . "\n";
}

if ($geoStatus === 'REQUEST_DENIED') {
    echo "\n  ✗ FAIL — Geocoding API is also denied. Likely causes:\n";
    echo "  → (a) Places API is not enabled in Google Cloud Console\n";
    echo "  → (b) API key has HTTP referrer restrictions (blocks server-side requests)\n";
    echo "  → (c) Billing is not enabled on the project\n\n";
    diagnoseKeyRestriction($key);
    exit(1);
}
if ($geoStatus === 'OK' || $geoStatus === 'ZERO_RESULTS') {
    echo "  ✓ Key is accepted by Google (Geocoding works)\n\n";
}

// ── CHECK 5: Places Text Search directly ─────────────────────────────────────
echo "CHECK 5: Places Text Search API\n";
$placesUrl = 'https://maps.googleapis.com/maps/api/place/textsearch/json?'
           . http_build_query([
               'query'    => 'salon Lagos',
               'location' => '6.5244,3.3792',
               'radius'   => 5000,
               'key'      => $key,
           ]);

$ch = curl_init($placesUrl);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 15,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_USERAGENT      => 'SalonProspectingEngine/1.0',
]);
$placesRaw = curl_exec($ch);
curl_close($ch);

$places       = json_decode($placesRaw, true);
$placesStatus = $places['status'] ?? 'NULL';

echo "  Status: {$placesStatus}\n";
if (isset($places['error_message'])) {
    echo "  Error: " . $places['error_message'] . "\n";
}

if ($placesStatus === 'REQUEST_DENIED') {
    echo "\n  ✗ FAIL — Places API is returning REQUEST_DENIED.\n";
    echo "\n  Full response:\n";
    echo "  " . json_encode($places, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n\n";
    showFixInstructions($places['error_message'] ?? '');
    exit(1);
}

if ($placesStatus === 'OK' || $placesStatus === 'ZERO_RESULTS') {
    $count = count($places['results'] ?? []);
    echo "  ✓ Places API works! Got {$count} results.\n\n";
    echo "══════════════════════════════════════════════════════\n";
    echo "  ALL CHECKS PASSED — Your API key is working.\n";
    echo "  The earlier REQUEST_DENIED may have been transient.\n";
    echo "  Try running the cron again: php cron/fetch_places.php\n";
    echo "══════════════════════════════════════════════════════\n\n";
    exit(0);
}

echo "  Unexpected status: {$placesStatus}\n\n";

// ─── Helpers ──────────────────────────────────────────────────────────────────

function diagnoseKeyRestriction(string $key): void
{
    echo "  Checking for HTTP referrer restriction vs IP restriction...\n";

    // Try with a Referer header (simulates browser request)
    $ch = curl_init('https://maps.googleapis.com/maps/api/place/textsearch/json?'
        . http_build_query(['query' => 'salon Lagos', 'key' => $key]));
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_HTTPHEADER     => ['Referer: http://localhost/'],
    ]);
    $r1  = json_decode(curl_exec($ch), true);
    curl_close($ch);

    if (($r1['status'] ?? '') === 'OK') {
        echo "\n  ⚠ Key works WITH an HTTP Referer header but not without.\n";
        echo "  → Your key has an HTTP referrer restriction set.\n";
        echo "  → Server-side PHP cannot send a Referer — this is why it's denied.\n\n";
        echo "  FIX: Go to Google Cloud Console → Credentials → your API key\n";
        echo "       Change 'HTTP referrers' to 'IP addresses' and add your server IP,\n";
        echo "       OR set it to 'None' for unrestricted access (less secure).\n\n";
    } else {
        echo "  Neither restricted nor unrestricted request worked.\n";
        echo "  → Most likely: billing is not enabled, or Places API is not enabled.\n";
        showFixInstructions($r1['error_message'] ?? '');
    }
}

function showFixInstructions(string $errorMessage): void
{
    echo "══════════════════════════════════════════════════════\n";
    echo "  HOW TO FIX REQUEST_DENIED\n";
    echo "══════════════════════════════════════════════════════\n\n";

    echo "  Step 1 — Verify Places API is enabled:\n";
    echo "    https://console.cloud.google.com/apis/library/places-backend.googleapis.com\n";
    echo "    Click 'Enable' if it shows 'Enable API'\n\n";

    echo "  Step 2 — Verify billing is active:\n";
    echo "    https://console.cloud.google.com/billing\n";
    echo "    Google requires a billing account even for free-tier usage\n\n";

    echo "  Step 3 — Check API key restrictions:\n";
    echo "    https://console.cloud.google.com/apis/credentials\n";
    echo "    Click your API key → Application restrictions:\n";
    echo "      • If set to 'HTTP referrers' → change to 'IP addresses'\n";
    echo "        and add your server's IP, OR set to 'None' for testing\n";
    echo "      • API restrictions: ensure 'Places API' is in the allowed list\n\n";

    echo "  Step 4 — Wait up to 5 minutes after any changes, then re-run:\n";
    echo "    php cron/fetch_places.php\n\n";

    if ($errorMessage !== '') {
        echo "  Google's error message: \"{$errorMessage}\"\n\n";
    }
}
