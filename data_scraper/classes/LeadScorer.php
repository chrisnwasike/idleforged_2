<?php
/**
 * LeadScorer.php — Lead Scoring & Tier Classification
 *
 * Scores each place on a 0–100 point scale and assigns a tier.
 *
 * Scoring table:
 *  +40  No website detected
 *  +20  Has a phone number
 *  +15  Rating >= 4.0
 *  +15  Reviews >= 30
 *  +10  Located in a premium Lagos area (Lekki, Victoria Island, Ikoyi)
 *
 * Tiers:
 *  high  → score >= 70
 *  mid   → score >= 50
 *  low   → everything else
 */

class LeadScorer
{
    /**
     * Score a raw place record and return enrichment data.
     *
     * @param array  $place  Row from places_raw (or equivalent array)
     * @param string $area   Detected area label (passed in from the query context)
     * @return array         Enrichment array ready for places_enriched INSERT
     */
    public function score(array $place, string $area = ''): array
    {
        $score = 0;

        // ── No website: highest signal — they need digital help ──────────────
        $hasWebsite = $this->hasWebsite($place['website'] ?? '');
        if (!$hasWebsite) {
            $score += SCORE_NO_WEBSITE; // +40
        }

        // ── Has phone: reachable for outreach ────────────────────────────────
        $hasPhone = $this->hasPhone($place['phone'] ?? '');
        if ($hasPhone) {
            $score += SCORE_HAS_PHONE; // +20
        }

        // ── Good rating: social proof, worth approaching ──────────────────────
        $rating = (float)($place['rating'] ?? 0);
        if ($rating >= 4.0) {
            $score += SCORE_GOOD_RATING; // +15
        }

        // ── Enough reviews: proven customer base ─────────────────────────────
        $reviews = (int)($place['user_ratings_total'] ?? 0);
        if ($reviews >= 30) {
            $score += SCORE_MANY_REVIEWS; // +15
        }

        // ── Premium area: higher value prospect ──────────────────────────────
        if ($this->isPremiumArea($area)) {
            $score += SCORE_PREMIUM_AREA; // +10
        }

        return [
            'has_website' => (int)$hasWebsite,
            'has_phone'   => (int)$hasPhone,
            'lead_score'  => $score,
            'tier'        => $this->classifyTier($score),
            'area'        => $area,
        ];
    }

    // ─── Individual Scoring Rules ─────────────────────────────────────────────

    /**
     * Determine if a website URL is present and not a placeholder.
     */
    public function hasWebsite(string $website): bool
    {
        $website = trim($website);
        if ($website === '') {
            return false;
        }
        // Exclude common non-website placeholders
        $invalid = ['#', 'http://', 'https://', 'http://www.', 'https://www.'];
        return !in_array(strtolower($website), $invalid, true);
    }

    /**
     * Determine if a phone number is present and looks valid.
     */
    public function hasPhone(string $phone): bool
    {
        $phone = preg_replace('/\D/', '', $phone); // strip non-digits
        return strlen($phone) >= 7;
    }

    /**
     * Determine if the area string contains a premium Lagos area name.
     */
    public function isPremiumArea(string $area): bool
    {
        if ($area === '') {
            return false;
        }
        $areaLower = strtolower($area);
        foreach (PREMIUM_AREAS as $premium) {
            if (str_contains($areaLower, strtolower($premium))) {
                return true;
            }
        }
        return false;
    }

    /**
     * Classify a numeric score into a tier label.
     */
    public function classifyTier(int $score): string
    {
        if ($score >= TIER_HIGH_MIN) {
            return 'high';
        }
        if ($score >= TIER_MID_MIN) {
            return 'mid';
        }
        return 'low';
    }

    /**
     * Detect the most likely area from an address string.
     * Matches against known Lagos areas.
     *
     * @param string $address Full address string
     * @return string         Matched area, or empty string
     */
    public function detectArea(string $address): string
    {
        $knownAreas = [
            'Lekki', 'Victoria Island', 'Ikoyi', 'Surulere', 'Ikeja',
            'Yaba', 'Lagos Island', 'Ajah', 'Magodo', 'Gbagada',
            'Ojodu', 'Ojuelegba', 'Isale Eko', 'Mushin', 'Oshodi',
            'Agege', 'Festac', 'Maryland', 'Somolu', 'Bariga', 'Ketu',
        ];

        foreach ($knownAreas as $area) {
            if (stripos($address, $area) !== false) {
                return $area;
            }
        }

        return '';
    }

    /**
     * Score breakdown for display/debugging purposes.
     *
     * @param array  $place
     * @param string $area
     * @return array  ['total' => int, 'breakdown' => [label => points]]
     */
    public function explainScore(array $place, string $area = ''): array
    {
        $breakdown = [];
        $total = 0;

        if (!$this->hasWebsite($place['website'] ?? '')) {
            $breakdown['No website'] = SCORE_NO_WEBSITE;
            $total += SCORE_NO_WEBSITE;
        }
        if ($this->hasPhone($place['phone'] ?? '')) {
            $breakdown['Has phone'] = SCORE_HAS_PHONE;
            $total += SCORE_HAS_PHONE;
        }
        if ((float)($place['rating'] ?? 0) >= 4.0) {
            $breakdown['Rating ≥ 4.0'] = SCORE_GOOD_RATING;
            $total += SCORE_GOOD_RATING;
        }
        if ((int)($place['user_ratings_total'] ?? 0) >= 30) {
            $breakdown['Reviews ≥ 30'] = SCORE_MANY_REVIEWS;
            $total += SCORE_MANY_REVIEWS;
        }
        if ($this->isPremiumArea($area)) {
            $breakdown['Premium area'] = SCORE_PREMIUM_AREA;
            $total += SCORE_PREMIUM_AREA;
        }

        return ['total' => $total, 'breakdown' => $breakdown];
    }
}
