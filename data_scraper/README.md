# Salon Prospecting Engine
### A Production-Ready PHP/MySQL Lead Generation & CRM Tool for Lagos Salons

---

## Table of Contents

1. [Overview](#overview)
2. [Requirements](#requirements)
3. [Project Structure](#project-structure)
4. [Setup (XAMPP / LAMP)](#setup)
5. [Google Places API Key](#google-places-api)
6. [Running the Cron Job](#running-the-cron-job)
7. [Dashboard Usage](#dashboard-usage)
8. [CSV Export](#csv-export)
9. [Lead Scoring System](#lead-scoring-system)
10. [Adding More Search Queries](#adding-more-search-queries)
11. [Cron Scheduling](#cron-scheduling)
12. [Security Notes](#security-notes)

---

## Overview

The Salon Prospecting Engine automatically:
- Searches Google Places for salons/spas in Lagos using configurable queries
- Fetches full business details (phone, website, rating, reviews, location)
- Scores each lead on a 0–100 scale (higher = more likely to need your services)
- Stores everything in MySQL with full deduplication
- Presents a filterable dashboard with status tracking (New / Contacted / Closed / Dead)
- Exports filtered results to CSV with WhatsApp links pre-generated

---

## Requirements

| Component  | Version        |
|------------|----------------|
| PHP        | 8.0+           |
| MySQL      | 5.7+ / 8.0+    |
| Apache     | 2.4+ (or Nginx)|
| PHP ext    | pdo, pdo_mysql, curl, json |
| Google API | Places API enabled |

---

## Project Structure

```
salon-prospecting-engine/
├── config/
│   └── config.php          ← DB credentials + API key + all constants
├── classes/
│   ├── Database.php        ← PDO singleton with query helpers
│   ├── PlacesAPI.php       ← Google Places Text Search + Details client
│   ├── LeadScorer.php      ← Scoring logic + tier classification
│   └── LeadManager.php     ← All CRUD: leads, stats, queries
├── cron/
│   └── fetch_places.php    ← Run this to pull data from Google
├── public/
│   ├── index.php           ← Main dashboard (set as web root)
│   └── export.php          ← CSV download endpoint
├── utils/
│   └── helpers.php         ← Phone normaliser, WhatsApp links, HTML helpers
├── salon_prospecting.sql   ← Database schema + seed data
└── README.md
```

> **Web root:** Point Apache/Nginx to the `/public` directory only.
> The `config/`, `classes/`, `cron/`, and `utils/` directories must NOT be web-accessible.

---

## Setup

### Step 1 — Clone / Copy Files

Copy the project to your web server root:

```bash
# XAMPP (Windows)
C:\xampp\htdocs\salon-prospecting-engine\

# LAMP (Ubuntu/Debian)
/var/www/html/salon-prospecting-engine/
```

### Step 2 — Create the Database

Open phpMyAdmin or your MySQL CLI:

```bash
mysql -u root -p < /path/to/salon-prospecting-engine/salon_prospecting.sql
```

This creates:
- The `salon_prospecting` database
- All three tables (`queries`, `places_raw`, `places_enriched`)
- 8 seed search queries
- 8 sample demo leads (so the dashboard shows data immediately)

### Step 3 — Configure `config/config.php`

Open `config/config.php` and update:

```php
// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'salon_prospecting');
define('DB_USER', 'root');       // your MySQL username
define('DB_PASS', '');           // your MySQL password

// Google API
define('GOOGLE_API_KEY', 'YOUR_ACTUAL_API_KEY_HERE');
```

### Step 4 — Configure Apache Virtual Host (recommended)

```apache
<VirtualHost *:80>
    ServerName prospecting.local
    DocumentRoot "/path/to/salon-prospecting-engine/public"

    <Directory "/path/to/salon-prospecting-engine/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Or for XAMPP, just browse to:
```
http://localhost/salon-prospecting-engine/public/
```

---

## Google Places API

### Getting an API Key

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project (or select existing)
3. Enable **Places API** (legacy, not Places API New)
4. Go to **Credentials → Create Credentials → API Key**
5. Restrict the key to **Places API** only for security

### API Cost Estimate

| Action           | Calls per query | Cost (approximate)    |
|------------------|-----------------|-----------------------|
| Text Search      | 3 pages × 8 queries = 24 | ~$0.084    |
| Place Details    | Up to 60 per query × 8 = 480 | ~$8.40 |

> **Tip:** The cron skips already-stored `place_id`s, so costs drop to near zero after the first run.

---

## Running the Cron Job

The cron script fetches new data from Google and populates the database.

### Manual Run (CLI)

```bash
# From project root
php cron/fetch_places.php

# With full path
php /var/www/html/salon-prospecting-engine/cron/fetch_places.php
```

Expected output:
```
[2025-01-15 10:00:01] === Salon Prospecting Engine — Fetch Run Started ===
[2025-01-15 10:00:01] Found 8 search queries to process.
[2025-01-15 10:00:01] --- Running query #1: "hair salon Lekki Lagos" (area: Lekki) ---
[2025-01-15 10:00:03] ✓ Text Search returned 20 result(s).
[2025-01-15 10:00:03] → Fetching details for: Glam Hair Studio
[2025-01-15 10:00:04] ✓ Inserted: Glam Hair Studio
[2025-01-15 10:00:04] ✓ Scored: Glam Hair Studio — 85 pts (HIGH tier)
...
[2025-01-15 10:05:30] === Run Complete ===
[2025-01-15 10:05:30]   Total API results fetched : 160
[2025-01-15 10:05:30]   New places inserted       : 143
[2025-01-15 10:05:30]   Duplicates skipped        : 17
[2025-01-15 10:05:30]   Places scored             : 143
[2025-01-15 10:05:30]   Elapsed time              : 328.4s
```

---

## Dashboard Usage

The dashboard at `public/index.php` provides:

### KPI Cards (top row)
| Card        | What it shows                              |
|-------------|--------------------------------------------|
| Total Leads | All leads in the database                  |
| High Tier   | Leads with score ≥ 70                      |
| Mid Tier    | Leads with score 50–69                     |
| Contacted   | Leads marked as "contacted"                |
| No Website  | Leads without a website (best targets)     |
| Has Phone   | Leads with a valid phone number            |

### Filters
- **No Website** — toggle: only show leads with no website
- **Has Phone** — toggle: only show leads with a valid phone
- **Min Rating** — e.g. 4.0 to see only well-rated salons
- **Min Reviews** — e.g. 20 to filter out barely-reviewed places
- **Area** — dropdown of all detected Lagos areas
- **Tier** — High / Mid / Low
- **Status** — New / Contacted / Closed / Dead

### Lead Table Columns
| Column   | Details                                       |
|----------|-----------------------------------------------|
| Name     | Links to Google Maps                          |
| Area     | Detected Lagos area                           |
| Rating   | Google star rating                            |
| Reviews  | Total review count                            |
| Phone    | Formatted Nigerian number                     |
| Website  | Yes (with link) or No                         |
| Score    | 0–100 composite score                         |
| Tier     | Colour-coded badge                            |
| Status   | Editable inline dropdown (saves via AJAX)     |
| Actions  | WhatsApp button + Notes editor                |

---

## CSV Export

Click **Export CSV** (top-right or below filter results).

The export applies **all current filters**, so you can export:
- Only high-tier, no-website leads in Lekki
- All contacted leads
- Everything in a given area

The CSV includes:
- All table columns
- Phone in both display and E.164 format
- Pre-generated WhatsApp link
- Notes

---

## Lead Scoring System

Each lead is scored on 5 criteria:

| Criterion              | Points | Rationale                              |
|------------------------|--------|----------------------------------------|
| No website             | +40    | Biggest opportunity — they need you    |
| Has phone              | +20    | Can actually reach them                |
| Rating ≥ 4.0           | +15    | Established business worth approaching |
| Reviews ≥ 30           | +15    | Active customer base                   |
| Premium area           | +10    | Lekki, Victoria Island, Ikoyi          |

**Maximum score: 100**

| Tier | Score Range | Colour |
|------|-------------|--------|
| High | ≥ 70        | Green  |
| Mid  | 50 – 69     | Orange |
| Low  | < 50        | Grey   |

---

## Adding More Search Queries

Insert directly via MySQL:

```sql
INSERT INTO queries (query, area) VALUES
    ('makeup studio Lekki Lagos',           'Lekki'),
    ('eyelash extension salon Ikeja Lagos',  'Ikeja'),
    ('barbing salon Ajah Lagos',             'Ajah');
```

Or add a simple admin page / phpMyAdmin form — the cron picks up all rows automatically.

---

## Cron Scheduling

### Linux (crontab)

Run weekly on Sunday at 2am:

```bash
crontab -e

# Add:
0 2 * * 0 php /var/www/html/salon-prospecting-engine/cron/fetch_places.php >> /var/log/salon_prospecting.log 2>&1
```

### XAMPP Windows (Task Scheduler)

1. Open **Task Scheduler**
2. Create Basic Task → Name: "Salon Prospecting Cron"
3. Trigger: Weekly
4. Action: Start a Program
   - Program: `C:\xampp\php\php.exe`
   - Arguments: `C:\xampp\htdocs\salon-prospecting-engine\cron\fetch_places.php`

---

## Security Notes

1. **Never expose config.php** — ensure your web root points to `/public/`, not the project root
2. **API Key Restriction** — restrict your Google API key to the Places API only in the Cloud Console
3. **Database Password** — use a strong password in production, never `root` with no password
4. **DEBUG_MODE** — keep `false` in production (set in `config.php`)
5. **cron/fetch_places.php** — protected by CLI-only check (`PHP_SAPI !== 'cli'`)
6. **All SQL uses PDO prepared statements** — no raw string interpolation anywhere
7. **All output is `htmlspecialchars()`-escaped** — no XSS vectors
8. **Status updates are whitelist-validated** — only `new/contacted/closed/dead` accepted

---

## Troubleshooting

| Problem | Solution |
|---------|----------|
| "Database connection failed" | Check `DB_*` constants in config.php; verify MySQL is running |
| "No results" from cron | Check your Google API key is valid and Places API is enabled |
| Cron gives "OVER_DAILY_LIMIT" | You've hit your Google quota — upgrade billing or wait 24h |
| WhatsApp button disabled | Phone wasn't returned by Google for that place |
| Dashboard shows "0 leads" | Run the cron first, or check the demo seed data was inserted |

---

*Built for Lagos-based service business outreach. Modify `PREMIUM_AREAS` and seed queries to adapt to any city.*
