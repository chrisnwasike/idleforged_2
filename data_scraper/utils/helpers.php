<?php
/**
 * helpers.php — Utility Functions
 *
 * Phone normalisation and WhatsApp link generation for Nigerian numbers.
 * Loaded via require_once from any file that needs them.
 */

// ─── Phone Normalisation ──────────────────────────────────────────────────────

/**
 * Normalise a raw phone string into international E.164 format for Nigeria.
 *
 * Handles:
 *  - Removes all spaces, dashes, brackets, dots
 *  - Strips leading +
 *  - Converts leading 0 (local) → 234 (Nigeria country code)
 *  - Strips leading 234 if present and re-prepends (canonical)
 *  - Returns empty string if the result looks invalid
 *
 * @param string $phone Raw phone string, e.g. "+234 080 1234 5678"
 * @return string       E.164-ish number without +, e.g. "2348012345678"
 */
function normalizePhone(string $phone): string
{
    if (trim($phone) === '') {
        return '';
    }

    // Strip everything except digits and leading +
    $digits = preg_replace('/[^\d+]/', '', $phone);

    // Remove leading +
    $digits = ltrim($digits, '+');

    // Handle Nigerian local format: 080... → 23480...
    if (strlen($digits) === 11 && str_starts_with($digits, '0')) {
        $digits = '234' . substr($digits, 1);
    }

    // If already has 234 prefix but it's 12 digits (234 + 9-digit number)
    // some sources give 234XXXXXXXXX (12 digits) — keep as-is
    // For 13-digit with 234 prefix that's already correct

    // Sanity check: Nigerian numbers should be 13 digits (234 + 10) or 12 (234 + 9)
    if (strlen($digits) < 10 || strlen($digits) > 15) {
        return ''; // Looks invalid
    }

    return $digits;
}

/**
 * Format a normalised phone number for human display.
 * e.g. "2348012345678" → "+234 801 234 5678"
 *
 * @param string $normalized Already normalised by normalizePhone()
 * @return string
 */
function formatPhoneDisplay(string $normalized): string
{
    if ($normalized === '') {
        return '—';
    }
    if (str_starts_with($normalized, '234') && strlen($normalized) === 13) {
        // +234 XXX XXX XXXX
        return '+234 ' . substr($normalized, 3, 3) . ' ' .
               substr($normalized, 6, 3) . ' ' . substr($normalized, 9);
    }
    // Fallback: just add +
    return '+' . $normalized;
}

// ─── WhatsApp Link ────────────────────────────────────────────────────────────

/**
 * Generate a WhatsApp click-to-chat link.
 *
 * @param string $rawPhone Raw phone number (will be normalised internally)
 * @param string $message  Optional custom message (defaults to WA_DEFAULT_MSG)
 * @return string|null     Full wa.me URL, or null if phone is invalid
 */
function waLink(string $rawPhone, string $message = ''): ?string
{
    $phone = normalizePhone($rawPhone);
    if ($phone === '') {
        return null;
    }

    $text = $message !== '' ? $message : WA_DEFAULT_MSG;
    return 'https://wa.me/' . $phone . '?text=' . rawurlencode($text);
}

// ─── Output Helpers ───────────────────────────────────────────────────────────

/**
 * Sanitise a string for safe HTML output.
 *
 * @param string|null $value
 * @return string
 */
function h(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Return a Bootstrap badge HTML string for a tier label.
 *
 * @param string $tier high|mid|low
 * @return string
 */
function tierBadge(string $tier): string
{
    $map = [
        'high' => 'success',
        'mid'  => 'warning text-dark',
        'low'  => 'secondary',
    ];
    $color = $map[$tier] ?? 'secondary';
    $label = ucfirst(h($tier));
    return "<span class=\"badge bg-{$color}\">{$label}</span>";
}

/**
 * Return a Bootstrap badge HTML string for a status label.
 *
 * @param string $status new|contacted|closed|dead
 * @return string
 */
function statusBadge(string $status): string
{
    $map = [
        'new'       => 'primary',
        'contacted' => 'info text-dark',
        'closed'    => 'success',
        'dead'      => 'danger',
    ];
    $color = $map[$status] ?? 'secondary';
    $label = ucfirst(h($status));
    return "<span class=\"badge bg-{$color}\">{$label}</span>";
}

/**
 * Truncate a string to a max length, appending ellipsis.
 *
 * @param string $str
 * @param int    $max
 * @return string
 */
function truncate(string $str, int $max = 40): string
{
    return mb_strlen($str) > $max ? mb_substr($str, 0, $max - 1) . '…' : $str;
}

/**
 * Build a query string from the current GET params, overriding specific keys.
 * Useful for building filter links that preserve other filters.
 *
 * @param array $override Key=>value pairs to override
 * @return string         URL-encoded query string (without leading ?)
 */
function buildQueryString(array $override = []): string
{
    $current = $_GET ?? [];
    $merged  = array_merge($current, $override);
    // Remove empty values
    $merged  = array_filter($merged, fn($v) => $v !== '' && $v !== null);
    return http_build_query($merged);
}
