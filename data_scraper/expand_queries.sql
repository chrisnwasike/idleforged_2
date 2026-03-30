-- ============================================================
--  expand_queries.sql
--  Step 1: Add per-query lat/lng to the queries table
--  Step 2: Insert 50+ targeted queries across all Lagos areas
--
--  Run: mysql -u root -p salon_prospecting < expand_queries.sql
-- ============================================================

USE `salon_prospecting`;

-- ─── MIGRATION: Add coordinate columns to queries ────────────────────────────
-- Safe to run even if columns already exist
ALTER TABLE `queries`
    ADD COLUMN IF NOT EXISTS `lat`    DECIMAL(10, 7) NULL DEFAULT NULL
        COMMENT 'Search anchor latitude (overrides global config default)',
    ADD COLUMN IF NOT EXISTS `lng`    DECIMAL(10, 7) NULL DEFAULT NULL
        COMMENT 'Search anchor longitude (overrides global config default)',
    ADD COLUMN IF NOT EXISTS `radius` INT UNSIGNED   NULL DEFAULT NULL
        COMMENT 'Search radius in metres (NULL = use config default)';

-- Update the 8 original queries with proper per-area coordinates
-- (they were using the global Lagos Island anchor before)
UPDATE `queries` SET lat = 6.4309, lng = 3.4733 WHERE query LIKE '%Lekki%';
UPDATE `queries` SET lat = 6.4281, lng = 3.4219 WHERE query LIKE '%Victoria Island%';
UPDATE `queries` SET lat = 6.4490, lng = 3.4360 WHERE query LIKE '%Ikoyi%';
UPDATE `queries` SET lat = 6.4984, lng = 3.3538 WHERE query LIKE '%Surulere%';
UPDATE `queries` SET lat = 6.5965, lng = 3.3462 WHERE query LIKE '%Ikeja%' AND area = 'Ikeja';
UPDATE `queries` SET lat = 6.5020, lng = 3.3769 WHERE query LIKE '%Yaba%';
UPDATE `queries` SET lat = 6.5550, lng = 3.3803 WHERE query LIKE '%Gbagada%';
UPDATE `queries` SET lat = 6.4650, lng = 3.5800 WHERE query LIKE '%Ajah%';

-- ─── NEW QUERIES ─────────────────────────────────────────────────────────────
-- Strategy:
--   • Every major Lagos area gets its own coordinate anchor (3km radius)
--   • High-value areas (VI, Lekki, Ikoyi) get multiple keyword types
--   • Mix of: hair salon, beauty salon, nail salon, spa, braiding,
--             barber, makeup studio, lash studio, skincare clinic
--   • Deduplication in the DB means overlap between queries is free

INSERT INTO `queries` (`query`, `area`, `lat`, `lng`, `radius`) VALUES

-- ══════════════════════════════════════════════════════════════════════════════
-- LEKKI (multiple keywords — premium area, high lead value)
-- ══════════════════════════════════════════════════════════════════════════════
('nail salon Lekki Phase 1 Lagos',          'Lekki', 6.4309, 3.4733, 3000),
('spa Lekki Lagos',                         'Lekki', 6.4309, 3.4733, 3000),
('makeup studio Lekki Lagos',               'Lekki', 6.4309, 3.4733, 3000),
('lash studio Lekki Lagos',                 'Lekki', 6.4309, 3.4733, 3000),
('braiding salon Lekki Lagos',              'Lekki', 6.4309, 3.4733, 3000),
('skincare clinic Lekki Lagos',             'Lekki', 6.4309, 3.4733, 3000),

-- Lekki Phase 2 / Chevron / Jakande (further east)
('hair salon Lekki Phase 2 Lagos',          'Lekki', 6.4350, 3.5100, 3000),
('beauty salon Chevron Drive Lagos',        'Lekki', 6.4350, 3.5100, 3000),
('nail salon Chevron Lagos',                'Lekki', 6.4350, 3.5100, 3000),
('spa Jakande Lagos',                       'Lekki', 6.4350, 3.5100, 3000),

-- ══════════════════════════════════════════════════════════════════════════════
-- VICTORIA ISLAND (premium, dense commercial area)
-- ══════════════════════════════════════════════════════════════════════════════
('nail salon Victoria Island Lagos',        'Victoria Island', 6.4281, 3.4219, 2500),
('spa Victoria Island Lagos',               'Victoria Island', 6.4281, 3.4219, 2500),
('makeup artist Victoria Island Lagos',     'Victoria Island', 6.4281, 3.4219, 2500),
('lash extension Victoria Island Lagos',    'Victoria Island', 6.4281, 3.4219, 2500),
('braiding salon Victoria Island Lagos',    'Victoria Island', 6.4281, 3.4219, 2500),
('skincare clinic Victoria Island Lagos',   'Victoria Island', 6.4281, 3.4219, 2500),
('beauty salon Adeola Odeku Lagos',         'Victoria Island', 6.4273, 3.4170, 2000),
('hair salon Akin Adesola Lagos',           'Victoria Island', 6.4295, 3.4253, 2000),

-- ══════════════════════════════════════════════════════════════════════════════
-- IKOYI
-- ══════════════════════════════════════════════════════════════════════════════
('hair salon Ikoyi Lagos',                  'Ikoyi', 6.4490, 3.4360, 3000),
('nail salon Ikoyi Lagos',                  'Ikoyi', 6.4490, 3.4360, 3000),
('makeup studio Ikoyi Lagos',               'Ikoyi', 6.4490, 3.4360, 3000),
('skincare clinic Ikoyi Lagos',             'Ikoyi', 6.4490, 3.4360, 3000),

-- ══════════════════════════════════════════════════════════════════════════════
-- AJAH / SANGOTEDO / ABIJO (fast-growing eastern corridor)
-- ══════════════════════════════════════════════════════════════════════════════
('hair salon Ajah Lagos',                   'Ajah', 6.4650, 3.5800, 3000),
('beauty salon Ajah Lagos',                 'Ajah', 6.4650, 3.5800, 3000),
('nail salon Ajah Lagos',                   'Ajah', 6.4650, 3.5800, 3000),
('spa Ajah Lagos',                          'Ajah', 6.4650, 3.5800, 3000),
('hair salon Sangotedo Lagos',              'Ajah', 6.4700, 3.6200, 3000),
('beauty salon Abraham Adesanya Lagos',     'Ajah', 6.4580, 3.5900, 3000),

-- ══════════════════════════════════════════════════════════════════════════════
-- IKEJA (commercial capital, lots of walk-in salons)
-- ══════════════════════════════════════════════════════════════════════════════
('beauty salon Ikeja Lagos',                'Ikeja', 6.5965, 3.3462, 3000),
('nail salon Ikeja Lagos',                  'Ikeja', 6.5965, 3.3462, 3000),
('spa Ikeja Lagos',                         'Ikeja', 6.5965, 3.3462, 3000),
('braiding salon Allen Avenue Lagos',       'Ikeja', 6.5986, 3.3488, 2000),
('hair salon Alausa Lagos',                 'Ikeja', 6.6054, 3.3499, 2000),
('beauty salon Computer Village Lagos',     'Ikeja', 6.6019, 3.3515, 2000),
('hair salon Opebi Lagos',                  'Ikeja', 6.5922, 3.3587, 2000),

-- ══════════════════════════════════════════════════════════════════════════════
-- MARYLAND / ANTHONY
-- ══════════════════════════════════════════════════════════════════════════════
('hair salon Maryland Lagos',               'Maryland', 6.5618, 3.3590, 3000),
('beauty salon Maryland Lagos',             'Maryland', 6.5618, 3.3590, 3000),
('nail salon Anthony Village Lagos',        'Maryland', 6.5618, 3.3590, 3000),

-- ══════════════════════════════════════════════════════════════════════════════
-- YABA / EBUTE METTA
-- ══════════════════════════════════════════════════════════════════════════════
('beauty salon Yaba Lagos',                 'Yaba', 6.5020, 3.3769, 3000),
('nail salon Yaba Lagos',                   'Yaba', 6.5020, 3.3769, 3000),
('spa Yaba Lagos',                          'Yaba', 6.5020, 3.3769, 3000),
('hair salon Ebute Metta Lagos',            'Yaba', 6.4827, 3.3744, 3000),
('braiding salon Sabo Lagos',               'Yaba', 6.5057, 3.3804, 2000),

-- ══════════════════════════════════════════════════════════════════════════════
-- SURULERE
-- ══════════════════════════════════════════════════════════════════════════════
('beauty salon Surulere Lagos',             'Surulere', 6.4984, 3.3538, 3000),
('nail salon Surulere Lagos',               'Surulere', 6.4984, 3.3538, 3000),
('spa Surulere Lagos',                      'Surulere', 6.4984, 3.3538, 3000),
('hair salon Adeniran Ogunsanya Lagos',     'Surulere', 6.4984, 3.3538, 2000),

-- ══════════════════════════════════════════════════════════════════════════════
-- GBAGADA / PEDRO / SHOMOLU
-- ══════════════════════════════════════════════════════════════════════════════
('beauty salon Gbagada Lagos',              'Gbagada', 6.5550, 3.3803, 3000),
('nail salon Gbagada Lagos',                'Gbagada', 6.5550, 3.3803, 3000),
('hair salon Shomolu Lagos',                'Gbagada', 6.5337, 3.3831, 3000),
('braiding salon Bariga Lagos',             'Gbagada', 6.5394, 3.3893, 3000),

-- ══════════════════════════════════════════════════════════════════════════════
-- MAGODO / KETU / OJOTA
-- ══════════════════════════════════════════════════════════════════════════════
('hair salon Magodo Lagos',                 'Magodo', 6.6076, 3.3741, 3000),
('beauty salon Magodo Lagos',               'Magodo', 6.6076, 3.3741, 3000),
('nail salon Ketu Lagos',                   'Ketu',   6.5874, 3.3983, 3000),
('hair salon Ketu Lagos',                   'Ketu',   6.5874, 3.3983, 3000),
('beauty salon Ojota Lagos',                'Ketu',   6.5884, 3.3742, 3000),

-- ══════════════════════════════════════════════════════════════════════════════
-- OGBA / AGEGE / OJODU / BERGER
-- ══════════════════════════════════════════════════════════════════════════════
('hair salon Ogba Lagos',                   'Ogba',  6.6119, 3.3216, 3000),
('beauty salon Ogba Lagos',                 'Ogba',  6.6119, 3.3216, 3000),
('nail salon Ojodu Berger Lagos',           'Ogba',  6.6312, 3.3572, 3000),
('hair salon Agege Lagos',                  'Agege', 6.6219, 3.3193, 3000),
('beauty salon Agege Lagos',                'Agege', 6.6219, 3.3193, 3000),

-- ══════════════════════════════════════════════════════════════════════════════
-- MUSHIN / OSHODI / ISOLO
-- ══════════════════════════════════════════════════════════════════════════════
('hair salon Mushin Lagos',                 'Mushin', 6.5249, 3.3541, 3000),
('beauty salon Mushin Lagos',               'Mushin', 6.5249, 3.3541, 3000),
('hair salon Oshodi Lagos',                 'Oshodi', 6.5533, 3.3407, 3000),
('nail salon Isolo Lagos',                  'Oshodi', 6.5300, 3.3069, 3000),

-- ══════════════════════════════════════════════════════════════════════════════
-- FESTAC / AMUWO-ODOFIN / SATELLITE TOWN
-- ══════════════════════════════════════════════════════════════════════════════
('hair salon Festac Town Lagos',            'Festac', 6.4651, 3.2719, 3000),
('beauty salon Festac Lagos',               'Festac', 6.4651, 3.2719, 3000),
('nail salon Amuwo Odofin Lagos',           'Festac', 6.4677, 3.3004, 3000),

-- ══════════════════════════════════════════════════════════════════════════════
-- LAGOS ISLAND / ISALE EKO / APAPA
-- ══════════════════════════════════════════════════════════════════════════════
('hair salon Lagos Island',                 'Lagos Island', 6.4541, 3.3947, 3000),
('beauty salon Lagos Island',               'Lagos Island', 6.4541, 3.3947, 3000),
('nail salon Lagos Island',                 'Lagos Island', 6.4541, 3.3947, 3000),
('hair salon Apapa Lagos',                  'Apapa',        6.4474, 3.3609, 3000),
('beauty salon Apapa Lagos',                'Apapa',        6.4474, 3.3609, 3000),

-- ══════════════════════════════════════════════════════════════════════════════
-- EGBEDA / IDIMU / ALIMOSHO
-- ══════════════════════════════════════════════════════════════════════════════
('hair salon Egbeda Lagos',                 'Egbeda', 6.5689, 3.2900, 3000),
('beauty salon Egbeda Lagos',               'Egbeda', 6.5689, 3.2900, 3000),
('nail salon Idimu Lagos',                  'Egbeda', 6.5500, 3.2700, 3000),

-- ══════════════════════════════════════════════════════════════════════════════
-- BROADER KEYWORD SWEEPS (catch anything missed by area queries)
-- ══════════════════════════════════════════════════════════════════════════════
-- Using type:beauty_salon for stricter category match
('beauty salon Lagos',                      'Lagos', 6.5244, 3.3792, 5000),
('hair braiding Lagos',                     'Lagos', 6.5244, 3.3792, 5000),
('lash studio Lagos',                       'Lagos', 6.5244, 3.3792, 5000),
('waxing salon Lagos',                      'Lagos', 6.5244, 3.3792, 5000),
('eyebrow threading Lagos',                 'Lagos', 6.5244, 3.3792, 5000),
('barbing salon Lagos',                     'Lagos', 6.5244, 3.3792, 5000),
('natural hair salon Lagos',                'Lagos', 6.5244, 3.3792, 5000),
('wig installation Lagos',                  'Lagos', 6.5244, 3.3792, 5000),
('pedicure manicure salon Lagos',           'Lagos', 6.5244, 3.3792, 5000);


-- ─── Summary ────────────────────────────────────────────────────────────────
-- Verify counts
SELECT
    COUNT(*)                      AS total_queries,
    SUM(lat IS NOT NULL)          AS queries_with_coordinates,
    COUNT(DISTINCT area)          AS distinct_areas,
    SUM(last_run IS NULL)         AS not_yet_run
FROM queries;
