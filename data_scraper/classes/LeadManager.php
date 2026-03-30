<?php
/**
 * LeadManager.php — CRUD Operations for Leads
 *
 * Handles all database interactions for the places_raw and places_enriched tables,
 * as well as query management and dashboard data retrieval.
 * Every query uses PDO prepared statements — no raw interpolation.
 */

class LeadManager
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    // ══════════════════════════════════════════════════════════════════════════
    // RAW PLACES
    // ══════════════════════════════════════════════════════════════════════════

    /**
     * Insert a raw place record. Silently skips duplicates (place_id is UNIQUE).
     *
     * @param array $place Flat array with keys matching places_raw columns
     * @return bool        True if a new row was inserted, false if duplicate
     */
    public function insertRawPlace(array $place): bool
    {
        $sql = "
            INSERT IGNORE INTO places_raw
                (place_id, name, address, lat, lng, rating, user_ratings_total,
                 phone, website, google_url)
            VALUES
                (:place_id, :name, :address, :lat, :lng, :rating, :user_ratings_total,
                 :phone, :website, :google_url)
        ";

        $params = [
            ':place_id'           => $place['place_id']           ?? '',
            ':name'               => $place['name']               ?? '',
            ':address'            => $place['address']            ?? '',
            ':lat'                => $place['lat']                ?? null,
            ':lng'                => $place['lng']                ?? null,
            ':rating'             => $place['rating']             ?? null,
            ':user_ratings_total' => (int)($place['user_ratings_total'] ?? 0),
            ':phone'              => $place['phone']              ?? '',
            ':website'            => $place['website']            ?? '',
            ':google_url'         => $place['google_url']         ?? '',
        ];

        return $this->db->execute($sql, $params) > 0;
    }

    /**
     * Check whether a place_id already exists in places_raw.
     */
    public function rawPlaceExists(string $placeId): bool
    {
        $row = $this->db->fetchOne(
            'SELECT id FROM places_raw WHERE place_id = ?',
            [$placeId]
        );
        return $row !== false;
    }

    /**
     * Fetch a single raw place by place_id.
     */
    public function getRawPlace(string $placeId): array|false
    {
        return $this->db->fetchOne(
            'SELECT * FROM places_raw WHERE place_id = ?',
            [$placeId]
        );
    }

    // ══════════════════════════════════════════════════════════════════════════
    // ENRICHED PLACES
    // ══════════════════════════════════════════════════════════════════════════

    /**
     * Insert an enriched record. Skips if place_id already enriched.
     *
     * @param string $placeId
     * @param array  $enrichment Output from LeadScorer::score()
     * @return bool
     */
    public function insertEnrichedPlace(string $placeId, array $enrichment): bool
    {
        $sql = "
            INSERT IGNORE INTO places_enriched
                (place_id, has_website, has_phone, lead_score, tier, area, status)
            VALUES
                (:place_id, :has_website, :has_phone, :lead_score, :tier, :area, 'new')
        ";

        $params = [
            ':place_id'   => $placeId,
            ':has_website'=> (int)$enrichment['has_website'],
            ':has_phone'  => (int)$enrichment['has_phone'],
            ':lead_score' => (int)$enrichment['lead_score'],
            ':tier'       => $enrichment['tier'],
            ':area'       => $enrichment['area'] ?? '',
        ];

        return $this->db->execute($sql, $params) > 0;
    }

    /**
     * Update the status of a lead.
     *
     * @param int    $id     ID from places_enriched
     * @param string $status new|contacted|closed|dead
     */
    public function updateStatus(int $id, string $status): bool
    {
        $allowed = ['new', 'contacted', 'closed', 'dead'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        return $this->db->execute(
            'UPDATE places_enriched SET status = ?, updated_at = NOW() WHERE id = ?',
            [$status, $id]
        ) > 0;
    }

    /**
     * Save freeform notes for a lead.
     *
     * @param int    $id
     * @param string $notes
     */
    public function updateNotes(int $id, string $notes): bool
    {
        return $this->db->execute(
            'UPDATE places_enriched SET notes = ?, updated_at = NOW() WHERE id = ?',
            [strip_tags($notes), $id]
        ) > 0;
    }

    // ══════════════════════════════════════════════════════════════════════════
    // DASHBOARD QUERIES
    // ══════════════════════════════════════════════════════════════════════════

    /**
     * Fetch leads for the dashboard with optional filters.
     *
     * Supported filters (all optional, passed as array):
     *  no_website   bool   — only leads with has_website = 0
     *  has_phone    bool   — only leads with has_phone   = 1
     *  min_rating   float  — minimum rating
     *  min_reviews  int    — minimum review count
     *  area         string — area name match
     *  tier         string — high|mid|low
     *  status       string — new|contacted|closed|dead
     *
     * @param array $filters
     * @param int   $limit
     * @param int   $offset
     * @return array
     */
    public function getLeads(array $filters = [], int $limit = 100, int $offset = 0): array
    {
        $where  = ['1=1'];
        $params = [];

        if (!empty($filters['no_website'])) {
            $where[] = 'e.has_website = 0';
        }
        if (!empty($filters['has_phone'])) {
            $where[] = 'e.has_phone = 1';
        }
        if (isset($filters['min_rating']) && $filters['min_rating'] !== '') {
            $where[]  = 'r.rating >= :min_rating';
            $params[':min_rating'] = (float)$filters['min_rating'];
        }
        if (isset($filters['min_reviews']) && $filters['min_reviews'] !== '') {
            $where[]  = 'r.user_ratings_total >= :min_reviews';
            $params[':min_reviews'] = (int)$filters['min_reviews'];
        }
        if (!empty($filters['area'])) {
            $where[]  = 'e.area = :area';
            $params[':area'] = $filters['area'];
        }
        if (!empty($filters['tier'])) {
            $where[]  = 'e.tier = :tier';
            $params[':tier'] = $filters['tier'];
        }
        if (!empty($filters['status'])) {
            $where[]  = 'e.status = :status';
            $params[':status'] = $filters['status'];
        }

        $whereClause = implode(' AND ', $where);

        $sql = "
            SELECT
                e.id          AS enriched_id,
                r.place_id,
                r.name,
                r.address,
                r.rating,
                r.user_ratings_total AS reviews,
                r.phone,
                r.website,
                r.google_url,
                e.has_website,
                e.has_phone,
                e.lead_score,
                e.tier,
                e.area,
                e.status,
                e.notes,
                e.created_at,
                e.updated_at
            FROM places_enriched e
            JOIN places_raw r ON r.place_id = e.place_id
            WHERE {$whereClause}
            ORDER BY e.lead_score DESC, r.rating DESC
            LIMIT :limit OFFSET :offset
        ";

        $params[':limit']  = $limit;
        $params[':offset'] = $offset;

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Count total leads matching filters (for pagination).
     */
    public function countLeads(array $filters = []): int
    {
        $where  = ['1=1'];
        $params = [];

        if (!empty($filters['no_website'])) {
            $where[] = 'e.has_website = 0';
        }
        if (!empty($filters['has_phone'])) {
            $where[] = 'e.has_phone = 1';
        }
        if (isset($filters['min_rating']) && $filters['min_rating'] !== '') {
            $where[]  = 'r.rating >= :min_rating';
            $params[':min_rating'] = (float)$filters['min_rating'];
        }
        if (isset($filters['min_reviews']) && $filters['min_reviews'] !== '') {
            $where[]  = 'r.user_ratings_total >= :min_reviews';
            $params[':min_reviews'] = (int)$filters['min_reviews'];
        }
        if (!empty($filters['area'])) {
            $where[]  = 'e.area = :area';
            $params[':area'] = $filters['area'];
        }
        if (!empty($filters['tier'])) {
            $where[]  = 'e.tier = :tier';
            $params[':tier'] = $filters['tier'];
        }
        if (!empty($filters['status'])) {
            $where[]  = 'e.status = :status';
            $params[':status'] = $filters['status'];
        }

        $whereClause = implode(' AND ', $where);

        $sql = "
            SELECT COUNT(*) AS total
            FROM places_enriched e
            JOIN places_raw r ON r.place_id = e.place_id
            WHERE {$whereClause}
        ";

        $row = $this->db->fetchOne($sql, $params);
        return (int)($row['total'] ?? 0);
    }

    /**
     * Get summary stats for the dashboard KPI cards.
     */
    public function getStats(): array
    {
        $sql = "
            SELECT
                COUNT(*)                                    AS total,
                SUM(e.tier = 'high')                        AS high_tier,
                SUM(e.tier = 'mid')                         AS mid_tier,
                SUM(e.tier = 'low')                         AS low_tier,
                SUM(e.status = 'contacted')                 AS contacted,
                SUM(e.has_website = 0)                      AS no_website,
                SUM(e.has_phone  = 1)                       AS has_phone
            FROM places_enriched e
        ";
        $row = $this->db->fetchOne($sql);
        return $row ?: [];
    }

    /**
     * Get distinct areas for the filter dropdown.
     */
    public function getDistinctAreas(): array
    {
        return $this->db->fetchAll(
            "SELECT DISTINCT area FROM places_enriched WHERE area != '' ORDER BY area"
        );
    }

    // ══════════════════════════════════════════════════════════════════════════
    // QUERY MANAGEMENT
    // ══════════════════════════════════════════════════════════════════════════

    /**
     * Return all search queries (for the cron to iterate over).
     * Selects explicit columns so it works whether or not the
     * lat/lng/radius columns exist yet (old schema vs migrated).
     */
    public function getQueries(): array
    {
        // Detect whether the lat column exists (supports both schema versions)
        try {
            return $this->db->fetchAll(
                'SELECT id, query, area, last_run,
                        lat, lng, radius
                 FROM queries ORDER BY id'
            );
        } catch (\PDOException $e) {
            // Column doesn't exist yet — return without coordinate columns
            return $this->db->fetchAll('SELECT id, query, area, last_run FROM queries ORDER BY id');
        }
    }

    /**
     * Mark a query as just run (update last_run timestamp).
     */
    public function markQueryRun(int $queryId): void
    {
        $this->db->execute(
            'UPDATE queries SET last_run = NOW() WHERE id = ?',
            [$queryId]
        );
    }

    /**
     * Insert a new search query.
     */
    public function addQuery(string $query, string $area): int
    {
        $this->db->execute(
            'INSERT INTO queries (query, area) VALUES (?, ?)',
            [trim($query), trim($area)]
        );
        return (int)$this->db->lastInsertId();
    }
}
