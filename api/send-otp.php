<?php
header('Content-Type: application/json');

require_once __DIR__ . '/otp-helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed.']);
    exit;
}

$env = litsLoadEnv(__DIR__ . '/../.env');
$waToken = $env['WHATSAPP_ACCESS_TOKEN'] ?? '';
$waPhoneId = $env['WHATSAPP_PHONE_NUMBER_ID'] ?? '';
$waTemplate = $env['WHATSAPP_OTP_TEMPLATE'] ?? 'otp_turf_booking';
$waLang = $env['WHATSAPP_OTP_LANG'] ?? 'en';

if ($waToken === '' || $waPhoneId === '') {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'WhatsApp OTP service is not configured on the server.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid request payload.']);
    exit;
}

// Honeypot check
$honeypot = isset($input['website']) ? trim((string) $input['website']) : '';
if ($honeypot !== '') {
    echo json_encode(['success' => true, 'cooldown' => 45]);
    exit;
}

$rawPhone = isset($input['phone']) ? trim((string) $input['phone']) : '';
$normalizedPhone = litsNormalizePhone($rawPhone);

if ($normalizedPhone === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Please enter a valid 10-digit WhatsApp mobile number.']);
    exit;
}

$now = time();
$clientIp = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

// 1. Per-IP rate limiting (max 6 OTP sends per 15 minutes)
$ipRateFile = sys_get_temp_dir() . '/lits_wa_ip_' . md5($clientIp) . '.json';
$ipTimestamps = [];
if (file_exists($ipRateFile)) {
    $decoded = json_decode((string) @file_get_contents($ipRateFile), true);
    if (is_array($decoded)) {
        $ipTimestamps = array_values(array_filter($decoded, fn($ts) => is_int($ts) && ($now - $ts) < 900));
    }
}
if (count($ipTimestamps) >= 6) {
    http_response_code(429);
    echo json_encode(['success' => false, 'error' => 'Too many OTP requests. Please wait a few minutes and try again.']);
    exit;
}

// 2. Per-phone cooldown (45 seconds between resends)
$otpFile = sys_get_temp_dir() . '/lits_wa_otp_' . md5($normalizedPhone) . '.json';
if (file_exists($otpFile)) {
    $existing = json_decode((string) @file_get_contents($otpFile), true);
    if (is_array($existing) && isset($existing['sent_at'])) {
        $elapsed = $now - (int) $existing['sent_at'];
        if ($elapsed < 45) {
            $wait = 45 - $elapsed;
            http_response_code(429);
            echo json_encode([
                'success' => false,
                'error' => "Please wait {$wait}s before requesting another OTP.",
                'cooldown' => $wait
            ]);
            exit;
        }
    }
}

// Generate 6-digit OTP
$otp = (string) random_int(100000, 999999);
$secret = litsGetOtpSecret($env);
$otpHash = hash_hmac('sha256', $normalizedPhone . '|' . $otp, $secret);

// Build Meta WhatsApp Cloud API payload (Authentication Template with Copy Code URL button)
$endpoint = "https://graph.facebook.com/v21.0/{$waPhoneId}/messages";
$payload = [
    'messaging_product' => 'whatsapp',
    'recipient_type' => 'individual',
    'to' => $normalizedPhone,
    'type' => 'template',
    'template' => [
        'name' => $waTemplate,
        'language' => [
            'code' => $waLang,
        ],
        'components' => [
            [
                'type' => 'body',
                'parameters' => [
                    [
                        'type' => 'text',
                        'text' => $otp,
                    ],
                ],
            ],
            [
                'type' => 'button',
                'sub_type' => 'url',
                'index' => '0',
                'parameters' => [
                    [
                        'type' => 'text',
                        'text' => $otp,
                    ],
                ],
            ],
        ],
    ],
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $endpoint);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $waToken,
    'Content-Type: application/json',
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode >= 200 && $httpCode < 300) {
    // Save OTP hash (valid for 5 minutes)
    $otpRecord = [
        'hash' => $otpHash,
        'sent_at' => $now,
        'expires_at' => $now + 300,
        'attempts' => 0,
    ];
    @file_put_contents($otpFile, json_encode($otpRecord));

    $ipTimestamps[] = $now;
    @file_put_contents($ipRateFile, json_encode($ipTimestamps));

    $masked = '+' . substr($normalizedPhone, 0, 2) . ' ••••• •' . substr($normalizedPhone, -4);
    echo json_encode([
        'success' => true,
        'masked_phone' => $masked,
        'cooldown' => 45,
    ]);
} else {
    $apiErr = 'Could not send WhatsApp OTP. Please check your WhatsApp number.';
    if ($response) {
        $decoded = json_decode($response, true);
        if (isset($decoded['error']['message'])) {
            error_log('LITS WhatsApp OTP API error (' . $httpCode . '): ' . $decoded['error']['message']);
        }
    }
    http_response_code(502);
    echo json_encode(['success' => false, 'error' => $apiErr]);
}
