<?php
/**
 * Salon Prospecting Engine — Central Configuration
 * Copy this file to config.php and fill in your credentials.
 * NEVER commit real credentials to version control.
 */

// ─── Database ────────────────────────────────────────────────────────────────
define('DB_HOST',     'localhost');
define('DB_PORT',     '3306');
define('DB_NAME',     'salon_prospecting');
define('DB_USER',     'root');          // Change in production
define('DB_PASS',     '');              // Change in production
define('DB_CHARSET',  'utf8mb4');

// ─── Google Places API ───────────────────────────────────────────────────────
define('GOOGLE_API_KEY', 'AIzaSyCc70-YI3M5d593559YxQOkTM6eGVvj3Xc');

// ─── Search Defaults ─────────────────────────────────────────────────────────
// Lagos city center coordinates (default anchor for radius searches)
define('SEARCH_LAT',    '6.5244');
define('SEARCH_LNG',    '3.3792');
define('SEARCH_RADIUS', 5000);          // metres (max 5000 for Places API)

// ─── Lead Scoring Weights ────────────────────────────────────────────────────
define('SCORE_NO_WEBSITE',    40);
define('SCORE_HAS_PHONE',     20);
define('SCORE_GOOD_RATING',   15);      // rating >= 4.0
define('SCORE_MANY_REVIEWS',  15);      // user_ratings_total >= 30
define('SCORE_PREMIUM_AREA',  10);      // Lekki / Victoria Island / Ikoyi

// ─── Tier Thresholds ─────────────────────────────────────────────────────────
define('TIER_HIGH_MIN', 70);
define('TIER_MID_MIN',  50);

// ─── Premium Areas (used in scoring) ─────────────────────────────────────────
define('PREMIUM_AREAS', ['Lekki', 'Victoria Island', 'Ikoyi']);

// ─── App Settings ─────────────────────────────────────────────────────────────
define('APP_NAME',    'Salon Prospecting Engine');
define('APP_VERSION', '1.0.0');
define('TIMEZONE',    'Africa/Lagos');
define('DEBUG_MODE',   false);           // Set true only on local dev

// ─── WhatsApp Default Message ─────────────────────────────────────────────────
define('WA_DEFAULT_MSG',
"Hi, I checked out your salon on Google and noticed you don't have a proper booking setup. 
Most salons lose clients when people can't book instantly.

I can set up a simple system that sends customers straight to your WhatsApp with ready-to-book messages.

Want me to show you how it would work for your salon?"
);

// ─── Environment Bootstrap ───────────────────────────────────────────────────
date_default_timezone_set(TIMEZONE);
ini_set('display_errors', DEBUG_MODE ? '1' : '0');
error_reporting(DEBUG_MODE ? E_ALL : 0);
