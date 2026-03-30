<?php
/**
 * PlacesAPI.php — Google Places API Client
 *
 * Handles:
 *  - Text Search (with next_page_token pagination, max 60 results)
 *  - Place Details (name, address, phone, website, rating, reviews, geometry, url)
 *  - Rate limiting: sleep(2) between page requests
 *  - Retry logic: up to 3 attempts per failed request
 */

class PlacesAPI
{
    private const BASE_URL      = 'https://maps.googleapis.com/maps/api/place/';
    private const MAX_RETRIES   = 3;
    private const PAGE_DELAY    = 2;   // seconds between paginated requests
    private const RETRY_DELAY   = 1;   // seconds between retries

    /**
     * Fields to request from the Place Details API.
     * Minimised to reduce billing costs.
     */
    private const DETAIL_FIELDS = [
        'name',
        'formatted_address',
        'formatted_phone_number',
        'website',
        'rating',
        'user_ratings_total',
        'geometry',
        'url',
    ];

    private string $apiKey;

    public function __construct(string $apiKey = GOOGLE_API_KEY)
    {
        $this->apiKey = $apiKey;
    }

    // ─── Text Search ──────────────────────────────────────────────────────────

    /**
     * Run a Text Search query and collect up to 60 results across 3 pages.
     *
     * @param string $query    Human-readable search term, e.g. "hair salon Lekki Lagos"
     * @param string $location "lat,lng" string
     * @param int    $radius   Search radius in metres
     * @return array           Flat array of place stubs [{place_id, name, ...}]
     */
    public function textSearch(string $query, string $location, int $radius = SEARCH_RADIUS): array
    {
        $results   = [];
        $pageToken = null;
        $pages     = 0;

        do {
            $params = [
                'query'   => $query,
                'location'=> $location,
                'radius'  => $radius,
                'key'     => $this->apiKey,
            ];

            if ($pageToken !== null) {
                // Google requires a short delay before using a next_page_token
                sleep(self::PAGE_DELAY);
                $params['pagetoken'] = $pageToken;
            }

            $url      = self::BASE_URL . 'textsearch/json?' . http_build_query($params);
            $response = $this->requestWithRetry($url);

            if ($response === null || ($response['status'] ?? '') !== 'OK') {
                // Log and stop pagination on failure
                $status = $response['status'] ?? 'NULL_RESPONSE';
                error_log("[PlacesAPI] Text search failed — status: {$status}, query: {$query}");
                break;
            }

            $results   = array_merge($results, $response['results'] ?? []);
            $pageToken = $response['next_page_token'] ?? null;
            $pages++;

        } while ($pageToken !== null && $pages < 3); // Google max = 3 pages × 20 results

        return $results;
    }

    // ─── Place Details ────────────────────────────────────────────────────────

    /**
     * Fetch detailed information for a single place.
     *
     * @param string $placeId Google place_id
     * @return array|null     Detail data, or null on failure
     */
    public function getDetails(string $placeId): ?array
    {
        $params = [
            'place_id' => $placeId,
            'fields'   => implode(',', self::DETAIL_FIELDS),
            'key'      => $this->apiKey,
        ];

        $url      = self::BASE_URL . 'details/json?' . http_build_query($params);
        $response = $this->requestWithRetry($url);

        if ($response === null || ($response['status'] ?? '') !== 'OK') {
            $status = $response['status'] ?? 'NULL_RESPONSE';
            error_log("[PlacesAPI] Place details failed — status: {$status}, place_id: {$placeId}");
            return null;
        }

        return $response['result'] ?? null;
    }

    // ─── HTTP Layer ───────────────────────────────────────────────────────────

    /**
     * Make an HTTP GET request, retrying up to MAX_RETRIES times on failure.
     *
     * @param string $url
     * @return array|null Decoded JSON, or null if all retries failed
     */
    private function requestWithRetry(string $url): ?array
    {
        $attempt = 0;

        while ($attempt < self::MAX_RETRIES) {
            $attempt++;
            $raw = $this->httpGet($url);

            if ($raw === false) {
                error_log("[PlacesAPI] HTTP error on attempt {$attempt}: {$url}");
                if ($attempt < self::MAX_RETRIES) {
                    sleep(self::RETRY_DELAY * $attempt); // Back off: 1s, 2s
                }
                continue;
            }

            $data = json_decode($raw, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                error_log("[PlacesAPI] JSON decode error on attempt {$attempt}: " . json_last_error_msg());
                continue;
            }

            return $data;
        }

        return null;
    }

    /**
     * Perform an HTTP GET request using cURL.
     *
     * @param string $url
     * @return string|false Raw response body, or false on cURL error
     */
    private function httpGet(string $url): string|false
    {
        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 3,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_USERAGENT      => 'SalonProspectingEngine/1.0',
            CURLOPT_HTTPHEADER     => ['Accept: application/json'],
        ]);

        $response = curl_exec($ch);
        $errno    = curl_errno($ch);

        if ($errno !== 0) {
            error_log('[PlacesAPI] cURL error #' . $errno . ': ' . curl_error($ch));
            curl_close($ch);
            return false;
        }

        curl_close($ch);
        return $response;
    }

    // ─── Data Normalisation Helpers ───────────────────────────────────────────

    /**
     * Flatten a raw Text Search result stub into a clean array.
     * Used before calling getDetails() to get the full record.
     *
     * @param array $result Single result from textsearch
     * @return array
     */
    public function flattenSearchResult(array $result): array
    {
        return [
            'place_id' => $result['place_id'] ?? '',
            'name'     => $result['name']     ?? '',
            'address'  => $result['formatted_address'] ?? $result['vicinity'] ?? '',
            'lat'      => $result['geometry']['location']['lat'] ?? null,
            'lng'      => $result['geometry']['location']['lng'] ?? null,
            'rating'   => isset($result['rating']) ? (float)$result['rating'] : null,
            'reviews'  => $result['user_ratings_total'] ?? 0,
        ];
    }

    /**
     * Flatten a Place Details result into the canonical fields used by the app.
     *
     * @param string $placeId
     * @param array  $detail  Result from getDetails()
     * @return array
     */
    public function flattenDetail(string $placeId, array $detail): array
    {
        return [
            'place_id'           => $placeId,
            'name'               => $detail['name']                  ?? '',
            'address'            => $detail['formatted_address']     ?? '',
            'lat'                => $detail['geometry']['location']['lat'] ?? null,
            'lng'                => $detail['geometry']['location']['lng'] ?? null,
            'rating'             => isset($detail['rating']) ? (float)$detail['rating'] : null,
            'user_ratings_total' => $detail['user_ratings_total']    ?? 0,
            'phone'              => $detail['formatted_phone_number'] ?? '',
            'website'            => $detail['website']               ?? '',
            'google_url'         => $detail['url']                   ?? '',
        ];
    }
}
