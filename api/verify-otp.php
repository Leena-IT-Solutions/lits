<?php
header('Content-Type: application/json');

require_once __DIR__ . '/otp-helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed.']);
    exit;
}

$env = litsLoadEnv(__DIR__ . '/../.env');
$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid request payload.']);
    exit;
}

$rawPhone = isset($input['phone']) ? trim((string) $input['phone']) : '';
$otp = isset($input['otp']) ? preg_replace('/\D/', '', (string) $input['otp']) : '';
$normalizedPhone = litsNormalizePhone($rawPhone);

if ($normalizedPhone === '' || strlen($otp) !== 6) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Please enter a valid 6-digit OTP.']);
    exit;
}

$otpFile = sys_get_temp_dir() . '/lits_wa_otp_' . md5($normalizedPhone) . '.json';
if (!file_exists($otpFile)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'OTP expired or not requested. Please request a new OTP.']);
    exit;
}

$record = json_decode((string) @file_get_contents($otpFile), true);
if (!is_array($record) || empty($record['hash']) || empty($record['expires_at'])) {
    @unlink($otpFile);
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid OTP session. Please request a new OTP.']);
    exit;
}

if (time() > (int) $record['expires_at']) {
    @unlink($otpFile);
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'OTP has expired. Please click Resend OTP.']);
    exit;
}

$attempts = (int) ($record['attempts'] ?? 0);
if ($attempts >= 5) {
    @unlink($otpFile);
    http_response_code(429);
    echo json_encode(['success' => false, 'error' => 'Too many incorrect attempts. Please request a new OTP.']);
    exit;
}

$secret = litsGetOtpSecret($env);
$expectedHash = hash_hmac('sha256', $normalizedPhone . '|' . $otp, $secret);

if (!hash_equals($record['hash'], $expectedHash)) {
    $record['attempts'] = $attempts + 1;
    @file_put_contents($otpFile, json_encode($record));
    $remaining = max(0, 5 - $record['attempts']);
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'error' => $remaining > 0
            ? "Incorrect OTP. {$remaining} attempt(s) remaining."
            : 'Too many incorrect attempts. Please request a new OTP.'
    ]);
    exit;
}

// OTP verified — delete one-time code and issue signed verification token
@unlink($otpFile);
$verificationToken = litsCreateVerificationToken($normalizedPhone, $secret, 1200);

echo json_encode([
    'success' => true,
    'verified_phone' => '+' . $normalizedPhone,
    'verification_token' => $verificationToken,
]);
