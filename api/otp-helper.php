<?php
/**
 * Shared environment & WhatsApp OTP helper functions for LITS API endpoints
 */

function litsLoadEnv(string $path): array {
    if (!file_exists($path)) {
        return [];
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $env = [];
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || strpos($trimmed, '#') === 0 || strpos($trimmed, '=') === false) {
            continue;
        }
        list($name, $value) = explode('=', $trimmed, 2);
        $val = trim($value);
        if ((str_starts_with($val, '"') && str_ends_with($val, '"')) || (str_starts_with($val, "'") && str_ends_with($val, "'"))) {
            $val = substr($val, 1, -1);
        }
        $env[trim($name)] = $val;
    }
    return $env;
}

/**
 * Normalize phone number to E.164 digits (without '+'), defaulting 10-digit numbers to India (91).
 * Returns empty string if invalid.
 */
function litsNormalizePhone(string $raw): string {
    $digits = preg_replace('/\D/', '', $raw);
    if ($digits === null || $digits === '') {
        return '';
    }

    // 10-digit Indian mobile starting with 6-9
    if (strlen($digits) === 10 && preg_match('/^[6-9]\d{9}$/', $digits)) {
        return '91' . $digits;
    }

    // 11-digit starting with 0 (e.g. 09664588677)
    if (strlen($digits) === 11 && str_starts_with($digits, '0') && preg_match('/^0[6-9]\d{9}$/', $digits)) {
        return '91' . substr($digits, 1);
    }

    // 12-digit starting with 91
    if (strlen($digits) === 12 && str_starts_with($digits, '91') && preg_match('/^91[6-9]\d{9}$/', $digits)) {
        return $digits;
    }

    // General international E.164 (11 to 15 digits, not starting with 0)
    if (strlen($digits) >= 11 && strlen($digits) <= 15 && !str_starts_with($digits, '0')) {
        return $digits;
    }

    return '';
}

/**
 * Derive an HMAC signing secret from .env (OTP_SECRET or fallback derived from MAILGUN_API_KEY).
 */
function litsGetOtpSecret(array $env): string {
    if (!empty($env['OTP_SECRET'])) {
        return $env['OTP_SECRET'];
    }
    $fallback = ($env['MAILGUN_API_KEY'] ?? '') . '|' . ($env['WHATSAPP_ACCESS_TOKEN'] ?? 'lits_otp_key');
    return hash('sha256', $fallback);
}

/**
 * Create a time-bound HMAC verification token for a verified phone number (valid 20 minutes).
 */
function litsCreateVerificationToken(string $normalizedPhone, string $secret, int $ttlSeconds = 1200): string {
    $expires = time() + $ttlSeconds;
    $payload = $normalizedPhone . '|' . $expires;
    $sig = hash_hmac('sha256', $payload, $secret);
    return $expires . '.' . $sig;
}

/**
 * Validate a time-bound HMAC verification token for a phone number.
 */
function litsVerifyPhoneToken(string $normalizedPhone, string $token, string $secret): bool {
    if ($normalizedPhone === '' || $token === '' || strpos($token, '.') === false) {
        return false;
    }
    list($expiresStr, $sig) = explode('.', $token, 2);
    if (!ctype_digit($expiresStr)) {
        return false;
    }
    $expires = (int) $expiresStr;
    if ($expires < time()) {
        return false;
    }
    $expected = hash_hmac('sha256', $normalizedPhone . '|' . $expires, $secret);
    return hash_equals($expected, $sig);
}
