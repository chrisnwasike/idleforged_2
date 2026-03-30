<?php
/**
 * fetch_places.php — Cron Job: Fetch, Enrich, Score & Store Leads
 *
 * Run via cron (recommended: once daily or weekly):
 *   php /path/to/salon-prospecting-engine/cron/fetch_places.php
 *
 * Or manually from CLI:
 *   cd /var/www/salon-prospecting-engine && php cron/fetch_places.php
 *
 * What it does:
 *  1. Loads all rows from the `queries` table
 *  2. For each query: runs a Google Places Text Search (up to 60 results)
 *  3. For each result: fetches full Place Details
 *  4. Inserts raw data into places_raw (deduplication via UNIQUE place_id)
 *  5. Scores each place and inserts into places_enriched
 *  6. Updates last_run timestamp on the query row
 */

// ─── Bootstrap ────────────────────────────────────────────────────────────────

// Resolve absolute paths regardless of working directory
$root = dirname(__DIR__);
require_once $root . '/config/config.php';
require_once $root . '/classes/Database.php';
require_once $root . '/classes/PlacesAPI.php';
require_once $root . '/classes/LeadScorer.php';
require_once $root . '/classes/LeadManager.php';
require_once $root . '/utils/helpers.php';

// Only allow CLI execution (prevents accidental browser exposure)
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    echo json_encode(['error' => 'This script must run from the command line.']);
    exit(1);
}

// ─── Initialise ───────────────────────────────────────────────────────────────

$db      = Database::getInstance();
$api     = new PlacesAPI();
$scorer  = new LeadScorer();
$manager = new LeadManager($db);

$startTime = microtime(true);
$log       = [];

function logLine(string $msg): void
{
    global $log;
    $ts    = date('Y-m-d H:i:s');
    $line  = "[{$ts}] {$msg}";
    $log[] = $line;
    echo $line . PHP_EOL;
}

logLine('=== Salon Prospecting Engine — Fetch Run Started ===');

// ─── Load Queries ─────────────────────────────────────────────────────────────

$queries = $manager->getQueries();

if (empty($queries)) {
    logLine('No queries found in the database. Exiting.');
    exit(0);
}

logLine(sprintf('Found %d search quer%s to process.', count($queries), count($queries) === 1 ? 'y' : 'ies'));

// ─── Counters ─────────────────────────────────────────────────────────────────

$totalFetched  = 0;
$totalInserted = 0;
$totalSkipped  = 0;
$totalScored   = 0;
$totalErrors   = 0;

// ─── Main Loop ────────────────────────────────────────────────────────────────

foreach ($queries as $queryRow) {
    $queryId  = (int)$queryRow['id'];
    $queryStr = $queryRow['query'];
    $area     = $queryRow['area'];

    // Use per-query coordinates if set, otherwise fall back to global config anchor
    $lat      = !empty($queryRow['lat']) ? (float)$queryRow['lat'] : (float)SEARCH_LAT;
    $lng      = !empty($queryRow['lng']) ? (float)$queryRow['lng'] : (float)SEARCH_LNG;
    $radius   = !empty($queryRow['radius']) ? (int)$queryRow['radius'] : SEARCH_RADIUS;
    $location = "{$lat},{$lng}";

    logLine("--- Query #{$queryId}: \"{$queryStr}\" [{$lat},{$lng} r={$radius}m] ---");

    // Step 1: Text Search — returns up to 60 place stubs across 3 pages
    $searchResults = $api->textSearch($queryStr, $location, $radius);

    if (empty($searchResults)) {
        logLine("  ! No results returned for query #{$queryId}.");
        $totalErrors++;
        $manager->markQueryRun($queryId);
        continue;
    }

    logLine(sprintf('  ✓ Text Search returned %d result(s).', count($searchResults)));
    $totalFetched += count($searchResults);

    // Step 2: Process each place
    foreach ($searchResults as $stub) {
        $placeId = $stub['place_id'] ?? '';

        if (empty($placeId)) {
            logLine('  ! Skipping result with no place_id.');
            $totalErrors++;
            continue;
        }

        // Deduplication check: skip if already in database
        if ($manager->rawPlaceExists($placeId)) {
            logLine("  ~ Skipping duplicate: {$placeId}");
            $totalSkipped++;
            continue;
        }

        // Step 3: Fetch full Place Details
        logLine("  → Fetching details for: " . ($stub['name'] ?? $placeId));
        $detail = $api->getDetails($placeId);

        if ($detail === null) {
            logLine("  ! Failed to get details for place_id: {$placeId}");
            $totalErrors++;
            continue;
        }

        // Flatten into our canonical array
        $placeData = $api->flattenDetail($placeId, $detail);

        // Normalise phone before storage
        $placeData['phone'] = normalizePhone($placeData['phone']);

        // Step 4: Insert raw place
        $inserted = $manager->insertRawPlace($placeData);
        if ($inserted) {
            $totalInserted++;
            logLine("  ✓ Inserted: {$placeData['name']}");
        } else {
            // Race condition — already inserted between check and insert
            $totalSkipped++;
            logLine("  ~ Already exists (race): {$placeData['phone']}");
            continue;
        }

        // Step 5: Score and insert enriched record
        // Detect area from address if not provided by query
        $detectedArea = $area !== '' ? $area : $scorer->detectArea($placeData['address']);
        $enrichment   = $scorer->score($placeData, $detectedArea);

        $scored = $manager->insertEnrichedPlace($placeId, $enrichment);
        if ($scored) {
            $totalScored++;
            logLine(sprintf(
                '  ✓ Scored: %s — %d pts (%s tier)',
                $placeData['name'],
                $enrichment['lead_score'],
                strtoupper($enrichment['tier'])
            ));
        }

        // Small delay to be polite to the API between detail requests
        usleep(300_000); // 300ms
    }

    // Mark query as run
    $manager->markQueryRun($queryId);
    logLine("  ✓ Query #{$queryId} complete.");
}

// ─── Summary ──────────────────────────────────────────────────────────────────

$elapsed = round(microtime(true) - $startTime, 2);

logLine('');
logLine('=== Run Complete ===');
logLine("  Total API results fetched : {$totalFetched}");
logLine("  New places inserted       : {$totalInserted}");
logLine("  Duplicates skipped        : {$totalSkipped}");
logLine("  Places scored             : {$totalScored}");
logLine("  Errors encountered        : {$totalErrors}");
logLine("  Elapsed time              : {$elapsed}s");
logLine('');
