<?php
header('Content-Type: application/json');

require_once __DIR__ . '/otp-helper.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed.']);
    exit;
}

// Load env variables
$env = litsLoadEnv(__DIR__ . '/../.env');
$mailgunApiKey = $env['MAILGUN_API_KEY'] ?? null;
$mailgunDomain = $env['MAILGUN_DOMAIN'] ?? null;
$toEmail = $env['TO_EMAIL'] ?? null;

if (!$mailgunApiKey || !$mailgunDomain || !$toEmail) {
    echo json_encode(['success' => false, 'error' => 'Server configuration error: missing Mailgun credentials.']);
    exit;
}

// Get POST data (JSON)
$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid request payload.']);
    exit;
}

// Honeypot anti-spam check: silently pretend success if bots fill hidden "website" field
$honeypot = isset($input['website']) ? trim((string) $input['website']) : '';
if ($honeypot !== '') {
    echo json_encode(['success' => true]);
    exit;
}

// Lightweight IP rate-limiting (max 5 submissions per 15 minutes per IP)
$clientIp = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateFile = sys_get_temp_dir() . '/lits_contact_rate_' . md5($clientIp) . '.json';
$now = time();
$windowSeconds = 900; // 15 minutes
$maxRequests = 5;
$timestamps = [];

if (file_exists($rateFile)) {
    $decoded = json_decode((string) @file_get_contents($rateFile), true);
    if (is_array($decoded)) {
        $timestamps = array_values(array_filter($decoded, function ($ts) use ($now, $windowSeconds) {
            return is_int($ts) && ($now - $ts) < $windowSeconds;
        }));
    }
}

if (count($timestamps) >= $maxRequests) {
    http_response_code(429);
    echo json_encode(['success' => false, 'error' => 'Too many enquiries submitted recently. Please try again in a few minutes or message us on WhatsApp.']);
    exit;
}

$name = isset($input['name']) ? trim((string) $input['name']) : '';
$email = isset($input['email']) ? trim((string) $input['email']) : '';
$phone = isset($input['phone']) ? trim((string) $input['phone']) : '';
$service = isset($input['service']) ? trim((string) $input['service']) : '';
$message = isset($input['message']) ? trim((string) $input['message']) : '';
$verificationToken = isset($input['verification_token']) ? trim((string) $input['verification_token']) : '';

// Prevent header injection in name/subject
$cleanName = str_replace(["\r", "\n"], ' ', $name);

// Validation
if (empty($cleanName) || empty($email) || empty($phone) || empty($message)) {
    echo json_encode(['success' => false, 'error' => 'Please fill in all required fields including your WhatsApp phone number.']);
    exit;
}

if (mb_strlen($cleanName) > 120 || mb_strlen($message) > 5000) {
    echo json_encode(['success' => false, 'error' => 'Input exceeds maximum allowed length.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'error' => 'Invalid email address.']);
    exit;
}

// Enforce WhatsApp OTP verification token (and prevent single-token replay)
$normalizedPhone = litsNormalizePhone($phone);
$secret = litsGetOtpSecret($env);
$usedTokenFile = sys_get_temp_dir() . '/lits_used_tok_' . md5($verificationToken) . '.lock';
if ($normalizedPhone === '' || file_exists($usedTokenFile) || !litsVerifyPhoneToken($normalizedPhone, $verificationToken, $secret)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Please verify your phone number via WhatsApp OTP before submitting.']);
    exit;
}

// Construct Email HTML (aligned with LITS Executive Slate + Crimson brand theme)
$escapedName = htmlspecialchars($cleanName, ENT_QUOTES, 'UTF-8');
$escapedEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$formattedDisplayPhone = '+' . htmlspecialchars($normalizedPhone, ENT_QUOTES, 'UTF-8');
$escapedService = htmlspecialchars($service ?: '—', ENT_QUOTES, 'UTF-8');
$escapedMessage = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));

$htmlContent = "
<div style=\"font-family:Arial,sans-serif;max-width:600px;margin:0 auto;\">
  <div style=\"background:#0F172A;border-bottom:3px solid #DC2626;padding:24px;border-radius:12px 12px 0 0;\">
    <h2 style=\"color:#fff;margin:0;\">New Contact Form Submission</h2>
    <p style=\"color:#94A3B8;margin:4px 0 0;\">Leena IT Solutions — leenaitsolutions.in</p>
  </div>
  <div style=\"padding:24px;background:#fff;border:1px solid #e5e7eb;border-radius:0 0 12px 12px;\">
    <table style=\"width:100%;border-collapse:collapse;\">
      <tr><td style=\"padding:8px 12px;font-weight:700;color:#374151;width:150px;\">Name</td>
          <td style=\"padding:8px 12px;color:#111827;\">{$escapedName}</td></tr>
      <tr style=\"background:#f9fafb;\"><td style=\"padding:8px 12px;font-weight:700;color:#374151;\">Email</td>
          <td style=\"padding:8px 12px;color:#111827;\"><a href=\"mailto:{$escapedEmail}\" style=\"color:#DC2626;font-weight:600;\">{$escapedEmail}</a></td></tr>
      <tr><td style=\"padding:8px 12px;font-weight:700;color:#374151;\">WhatsApp Phone</td>
          <td style=\"padding:8px 12px;color:#111827;\">{$formattedDisplayPhone} <span style=\"display:inline-block;margin-left:6px;padding:2px 8px;border-radius:999px;background:#ECFDF5;color:#047857;font-size:11px;font-weight:700;\">&#10003; OTP Verified</span></td></tr>
      <tr style=\"background:#f9fafb;\"><td style=\"padding:8px 12px;font-weight:700;color:#374151;\">Service Interested</td>
          <td style=\"padding:8px 12px;color:#111827;\">{$escapedService}</td></tr>
    </table>
    <hr style=\"margin:16px 0;border-color:#e5e7eb;\">
    <p style=\"font-weight:700;color:#374151;margin:0 0 8px;\">Message:</p>
    <p style=\"color:#374151;line-height:1.7;margin:0;\">{$escapedMessage}</p>
  </div>
</div>
";

// Mailgun API Call using cURL (with h:Reply-To set to visitor email)
$url = "https://api.mailgun.net/v3/{$mailgunDomain}/messages";
$subjectSuffix = $service ? " ({$service})" : "";
$postData = [
    'from' => "LITS Website <noreply@{$mailgunDomain}>",
    'to' => $toEmail,
    'h:Reply-To' => "{$cleanName} <{$email}>",
    'subject' => "New Verified Enquiry from {$cleanName}{$subjectSuffix} — LITS Website",
    'html' => $htmlContent
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
curl_setopt($ch, CURLOPT_USERPWD, "api:{$mailgunApiKey}");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    $timestamps[] = $now;
    @file_put_contents($rateFile, json_encode($timestamps));
    @file_put_contents($usedTokenFile, (string) $now);
    echo json_encode(['success' => true]);
} else {
    $errorMsg = "Mailgun API returned code {$httpCode}";
    if ($response) {
        $resDecoded = json_decode($response, true);
        if (isset($resDecoded['message'])) {
            $errorMsg .= ": " . $resDecoded['message'];
        }
    }
    echo json_encode(['success' => false, 'error' => $errorMsg]);
}
