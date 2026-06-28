<?php
header('Content-Type: application/json');

// Helper function to load and parse .env file
function loadEnv($path) {
    if (!file_exists($path)) {
        return [];
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $env = [];
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        list($name, $value) = explode('=', $line, 2);
        $env[trim($name)] = trim($value);
    }
    return $env;
}

// Load env variables
$env = loadEnv(__DIR__ . '/../.env');
$mailgunApiKey = $env['MAILGUN_API_KEY'] ?? null;
$mailgunDomain = $env['MAILGUN_DOMAIN'] ?? null;
$toEmail = $env['TO_EMAIL'] ?? null;

if (!$mailgunApiKey || !$mailgunDomain || !$toEmail) {
    echo json_encode(['success' => false, 'error' => 'Server configuration error: missing Mailgun credentials.']);
    exit;
}

// Get POST data (JSON)
$input = json_decode(file_get_contents('php://input'), true);

$name = isset($input['name']) ? trim($input['name']) : '';
$email = isset($input['email']) ? trim($input['email']) : '';
$phone = isset($input['phone']) ? trim($input['phone']) : '';
$service = isset($input['service']) ? trim($input['service']) : '';
$message = isset($input['message']) ? trim($input['message']) : '';

// Validation
if (empty($name) || empty($email) || empty($message)) {
    echo json_encode(['success' => false, 'error' => 'Please fill in all required fields.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'error' => 'Invalid email address.']);
    exit;
}

// Construct Email HTML
$escapedName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$escapedEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$escapedPhone = htmlspecialchars($phone ?: '—', ENT_QUOTES, 'UTF-8');
$escapedService = htmlspecialchars($service ?: '—', ENT_QUOTES, 'UTF-8');
$escapedMessage = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));

$htmlContent = "
<div style=\"font-family:Arial,sans-serif;max-width:600px;margin:0 auto;\">
  <div style=\"background:#DC2626;padding:24px;border-radius:12px 12px 0 0;\">
    <h2 style=\"color:#fff;margin:0;\">New Contact Form Submission</h2>
    <p style=\"color:#fecaca;margin:4px 0 0;\">Leena IT Solutions — Website</p>
  </div>
  <div style=\"padding:24px;background:#fff;border:1px solid #e5e7eb;border-radius:0 0 12px 12px;\">
    <table style=\"width:100%;border-collapse:collapse;\">
      <tr><td style=\"padding:8px 12px;font-weight:700;color:#374151;width:150px;\">Name</td>
          <td style=\"padding:8px 12px;color:#111827;\">{$escapedName}</td></tr>
      <tr style=\"background:#f9fafb;\"><td style=\"padding:8px 12px;font-weight:700;color:#374151;\">Email</td>
          <td style=\"padding:8px 12px;color:#111827;\">{$escapedEmail}</td></tr>
      <tr><td style=\"padding:8px 12px;font-weight:700;color:#374151;\">Phone</td>
          <td style=\"padding:8px 12px;color:#111827;\">{$escapedPhone}</td></tr>
      <tr style=\"background:#f9fafb;\"><td style=\"padding:8px 12px;font-weight:700;color:#374151;\">Service Interested</td>
          <td style=\"padding:8px 12px;color:#111827;\">{$escapedService}</td></tr>
    </table>
    <hr style=\"margin:16px 0;border-color:#e5e7eb;\">
    <p style=\"font-weight:700;color:#374151;margin:0 0 8px;\">Message:</p>
    <p style=\"color:#374151;line-height:1.7;margin:0;\">{$escapedMessage}</p>
  </div>
</div>
";

// Mailgun API Call using cURL
$url = "https://api.mailgun.net/v3/{$mailgunDomain}/messages";
$postData = [
    'from' => "LITS Website <noreply@{$mailgunDomain}>",
    'to' => $toEmail,
    'subject' => "New Enquiry from {$name} — LITS Website",
    'html' => $htmlContent
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
curl_setopt($ch, CURLOPT_USERPWD, "api:{$mailgunApiKey}");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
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
?>
