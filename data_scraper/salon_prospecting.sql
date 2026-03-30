-- ============================================================
--  Salon Prospecting Engine — Database Schema & Seed Data
--  MySQL 8.0+  |  Engine: InnoDB  |  Charset: utf8mb4
--
--  Run order:
--    1. Create the database (or use an existing one)
--    2. Run this file:  mysql -u root -p salon_prospecting < salon_prospecting.sql
-- ============================================================

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `salon_prospecting`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `salon_prospecting`;

-- ──────────────────────────────────────────────────────────────
--  TABLE: queries
--  Stores the search terms the cron job iterates over.
-- ──────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `queries` (
    `id`        INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `query`     VARCHAR(255)    NOT NULL                    COMMENT 'Full Google Places text query',
    `area`      VARCHAR(100)    NOT NULL DEFAULT ''         COMMENT 'Human-readable area label for scoring',
    `last_run`  DATETIME        NULL     DEFAULT NULL       COMMENT 'Last time the cron ran this query',
    PRIMARY KEY (`id`),
    INDEX `idx_last_run` (`last_run`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Search queries the cron job loops through';


-- ──────────────────────────────────────────────────────────────
--  TABLE: places_raw
--  Raw data from the Google Places API.
--  place_id is UNIQUE to enforce deduplication.
-- ──────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `places_raw` (
    `id`                 INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `place_id`           VARCHAR(300)    NOT NULL                    COMMENT 'Google Places unique ID',
    `name`               VARCHAR(255)    NOT NULL DEFAULT '',
    `address`            VARCHAR(500)    NOT NULL DEFAULT '',
    `lat`                DECIMAL(10, 7)  NULL     DEFAULT NULL,
    `lng`                DECIMAL(10, 7)  NULL     DEFAULT NULL,
    `rating`             DECIMAL(3, 1)   NULL     DEFAULT NULL       COMMENT '0.0 – 5.0',
    `user_ratings_total` INT UNSIGNED    NOT NULL DEFAULT 0,
    `phone`              VARCHAR(30)     NOT NULL DEFAULT ''         COMMENT 'Normalised E.164 (no + prefix)',
    `website`            VARCHAR(1000)   NOT NULL DEFAULT '',
    `google_url`         VARCHAR(1000)   NOT NULL DEFAULT ''         COMMENT 'Google Maps URL for this place',
    `created_at`         DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_place_id` (`place_id`),
    INDEX `idx_rating`   (`rating`),
    INDEX `idx_created`  (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Raw place data returned by the Google Places API';


-- ──────────────────────────────────────────────────────────────
--  TABLE: places_enriched
--  Derived scoring data linked to places_raw via place_id.
--  Also stores status and notes for CRM-style tracking.
-- ──────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `places_enriched` (
    `id`          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `place_id`    VARCHAR(300)    NOT NULL                    COMMENT 'FK → places_raw.place_id',
    `has_website` TINYINT(1)      NOT NULL DEFAULT 0,
    `has_phone`   TINYINT(1)      NOT NULL DEFAULT 0,
    `lead_score`  TINYINT UNSIGNED NOT NULL DEFAULT 0         COMMENT '0–100 composite score',
    `tier`        ENUM('high','mid','low') NOT NULL DEFAULT 'low',
    `area`        VARCHAR(100)    NOT NULL DEFAULT ''         COMMENT 'Detected or query-specified area',
    `status`      ENUM('new','contacted','closed','dead') NOT NULL DEFAULT 'new',
    `notes`       TEXT            NULL     DEFAULT NULL,
    `created_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME        NULL     DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_place_id` (`place_id`),
    INDEX `idx_tier`       (`tier`),
    INDEX `idx_status`     (`status`),
    INDEX `idx_lead_score` (`lead_score` DESC),
    INDEX `idx_area`       (`area`),
    CONSTRAINT `fk_enriched_place_id`
        FOREIGN KEY (`place_id`)
        REFERENCES `places_raw` (`place_id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Scored and enriched lead data with CRM status tracking';


-- ──────────────────────────────────────────────────────────────
--  SEED DATA: queries
--  Four starter searches covering key Lagos areas.
--  Add more rows as needed to broaden coverage.
-- ──────────────────────────────────────────────────────────────
INSERT INTO `queries` (`query`, `area`) VALUES
    ('hair salon Lekki Lagos',                  'Lekki'),
    ('beauty salon Victoria Island Lagos',      'Victoria Island'),
    ('spa Ikoyi Lagos',                         'Ikoyi'),
    ('nail salon Surulere Lagos',               'Surulere'),
    ('hair salon Ikeja Lagos',                  'Ikeja'),
    ('beauty salon Yaba Lagos',                 'Yaba'),
    ('barbing salon Gbagada Lagos',             'Gbagada'),
    ('nail art studio Ajah Lagos',              'Ajah');


-- ──────────────────────────────────────────────────────────────
--  SAMPLE DATA: places_raw + places_enriched
--  A handful of demo rows so the dashboard renders on first run
--  without needing to hit the Google API.
--  Remove these in production after running the cron.
-- ──────────────────────────────────────────────────────────────

INSERT INTO `places_raw`
    (`place_id`, `name`, `address`, `lat`, `lng`, `rating`, `user_ratings_total`, `phone`, `website`, `google_url`)
VALUES
    ('ChIJDemo001', 'Glam Beauty Lounge',       '14 Admiralty Way, Lekki Phase 1, Lagos',   6.4309, 3.4733, 4.5, 120, '2348012345001', '',                         'https://goo.gl/maps/demo001'),
    ('ChIJDemo002', 'Crown & Glory Salon',      '5 Akin Adesola St, Victoria Island, Lagos',6.4281, 3.4219, 4.2,  45, '2348023456002', 'https://crownglory.ng',    'https://goo.gl/maps/demo002'),
    ('ChIJDemo003', 'Serene Spa & Nails',       '22 Awolowo Road, Ikoyi, Lagos',            6.4490, 3.4360, 4.8,  88, '2348034567003', 'https://serenespa.com',    'https://goo.gl/maps/demo003'),
    ('ChIJDemo004', 'Flawless Touch Beauty',    '8 Adeniran Ogunsanya, Surulere, Lagos',    6.4984, 3.3538, 3.9,  12, '2348045678004', '',                         'https://goo.gl/maps/demo004'),
    ('ChIJDemo005', 'Radiance Hair Studio',     '44 Allen Avenue, Ikeja, Lagos',            6.5965, 3.3462, 4.3,  67, '',              '',                         'https://goo.gl/maps/demo005'),
    ('ChIJDemo006', 'The Nail Bar VI',          '11 Adeola Odeku, Victoria Island, Lagos',  6.4273, 3.4170, 4.6, 200, '2348056789006', 'https://nailbarvi.com',    'https://goo.gl/maps/demo006'),
    ('ChIJDemo007', 'Queens Curl & Color',      '3 Toyin Street, Ikeja GRA, Lagos',         6.5912, 3.3521, 4.0,  34, '2348067890007', '',                         'https://goo.gl/maps/demo007'),
    ('ChIJDemo008', 'Lux Beauty Collective',    '9 Fola Agoro, Yaba, Lagos',                6.5020, 3.3769, 3.5,   8, '2348078901008', '',                         'https://goo.gl/maps/demo008');


INSERT INTO `places_enriched`
    (`place_id`, `has_website`, `has_phone`, `lead_score`, `tier`, `area`, `status`)
VALUES
    ('ChIJDemo001', 0, 1, 85, 'high', 'Lekki',           'new'),
    ('ChIJDemo002', 1, 1, 45, 'low',  'Victoria Island',  'contacted'),
    ('ChIJDemo003', 1, 1, 40, 'low',  'Ikoyi',            'new'),
    ('ChIJDemo004', 0, 1, 75, 'high', 'Surulere',         'new'),
    ('ChIJDemo005', 0, 0, 40, 'low',  'Ikeja',            'new'),
    ('ChIJDemo006', 1, 1, 45, 'low',  'Victoria Island',  'closed'),
    ('ChIJDemo007', 0, 1, 75, 'high', 'Ikeja',            'new'),
    ('ChIJDemo008', 0, 1, 60, 'mid',  'Yaba',             'new');
