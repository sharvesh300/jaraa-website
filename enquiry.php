<?php
declare(strict_types=1);
require __DIR__ . '/partials/site.php';

const ENQUIRY_DIR = JARAA_STORAGE . '/enquiries';
const ENQUIRY_MAX_FILE = 10 * 1024 * 1024;
const ENQUIRY_EXTENSIONS = ['pdf', 'dwg', 'dxf', 'step', 'stp', 'igs', 'iges', 'jpg', 'jpeg', 'png', 'zip'];

function enquiry_reply(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function enquiry_field(string $key, int $max, bool $required, string $label): string
{
    $value = trim(str_replace(["\r\n", "\r"], "\n", (string)($_POST[$key] ?? '')));
    $length = function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
    if ($required && $value === '') {
        enquiry_reply(['error' => 'Enter your ' . $label . '.'], 422);
    }
    if ($length > $max) {
        enquiry_reply(['error' => ucfirst($label) . ' must be ' . $max . ' characters or fewer.'], 422);
    }
    return $value;
}

function one_line(string $value): string
{
    return trim(preg_replace('/[\r\n\t]+/', ' ', $value));
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: ./#contact', true, 303);
    exit;
}

// Bots fill the hidden field; give them a normal-looking answer and keep nothing.
if (trim((string)($_POST['website'] ?? '')) !== '') {
    enquiry_reply(['message' => 'Thanks, your enquiry has been sent.']);
}

if (!is_dir(ENQUIRY_DIR . '/files') && !mkdir(ENQUIRY_DIR . '/files', 0750, true) && !is_dir(ENQUIRY_DIR . '/files')) {
    error_log('Unable to create enquiry storage.');
    enquiry_reply(['error' => 'We couldn’t save your enquiry right now. Please email or call us.'], 500);
}

// Simple rate limit: 5 enquiries per address every 10 minutes.
$ipKey = hash('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
$ratePath = ENQUIRY_DIR . '/rate.json';
$rates = is_file($ratePath) ? (json_decode((string)file_get_contents($ratePath), true) ?: []) : [];
$now = time();
$rates = array_filter(array_map(static fn($times) => array_values(array_filter((array)$times, static fn($t) => $t > $now - 600)), $rates));
if (count($rates[$ipKey] ?? []) >= 5) {
    enquiry_reply(['error' => 'You’ve sent several enquiries in a short time. Please wait a few minutes or email us directly.'], 429);
}
$rates[$ipKey][] = $now;
file_put_contents($ratePath, json_encode($rates), LOCK_EX);

$name = one_line(enquiry_field('name', 120, true, 'name'));
$company = one_line(enquiry_field('company', 160, false, 'company'));
$email = one_line(enquiry_field('email', 160, true, 'email'));
$phone = one_line(enquiry_field('phone', 40, true, 'phone number'));
$service = one_line(enquiry_field('service', 80, false, 'service'));
$quantity = one_line(enquiry_field('quantity', 120, false, 'quantity'));
$material = one_line(enquiry_field('material', 160, false, 'material'));
$details = enquiry_field('details', 4000, true, 'project details');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    enquiry_reply(['error' => 'Enter a valid email address.'], 422);
}
if (strlen(preg_replace('/\D/', '', $phone)) < 8) {
    enquiry_reply(['error' => 'Enter a phone number with at least 8 digits.'], 422);
}

$attachment = null;
if (isset($_FILES['drawing']) && $_FILES['drawing']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['drawing'];
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        enquiry_reply(['error' => 'Your drawing didn’t upload. Try again, or send it by email.'], 422);
    }
    if ((int)$file['size'] > ENQUIRY_MAX_FILE) {
        enquiry_reply(['error' => 'Drawings must be 10 MB or smaller.'], 422);
    }
    $extension = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ENQUIRY_EXTENSIONS, true)) {
        enquiry_reply(['error' => 'Upload a PDF, DWG, DXF, STEP, IGES, image or ZIP file.'], 422);
    }
    $stored = bin2hex(random_bytes(16)) . '.' . $extension;
    if (!move_uploaded_file($file['tmp_name'], ENQUIRY_DIR . '/files/' . $stored)) {
        enquiry_reply(['error' => 'We couldn’t save your drawing. Please send it by email.'], 500);
    }
    $original = preg_replace('/[^A-Za-z0-9._ -]/', '_', basename((string)$file['name']));
    $attachment = ['stored' => $stored, 'name' => $original, 'size' => (int)$file['size']];
}

$record = [
    'id' => bin2hex(random_bytes(8)),
    'received' => date('c'),
    'name' => $name, 'company' => $company, 'email' => $email, 'phone' => $phone,
    'service' => $service, 'quantity' => $quantity, 'material' => $material, 'details' => $details,
    'attachment' => $attachment,
];
if (file_put_contents(ENQUIRY_DIR . '/enquiries.jsonl', json_encode($record, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND | LOCK_EX) === false) {
    error_log('Unable to store enquiry ' . $record['id']);
    enquiry_reply(['error' => 'We couldn’t save your enquiry right now. Please email or call us.'], 500);
}

// Email the enquiry to the address set in the admin panel.
$settings = site_settings();
$to = $settings['email'];
$subject = 'Website RFQ: ' . $service . ' from ' . ($company !== '' ? $company : $name);
$text = "New request for quote from the website\n\n"
    . "Name: $name\nCompany: $company\nEmail: $email\nPhone: $phone\n"
    . "Service: $service\nQuantity: $quantity\nMaterial: $material\n\n"
    . "Project details:\n$details\n\n"
    . 'Drawing: ' . ($attachment ? $attachment['name'] : 'none') . "\nReference: " . $record['id'] . "\n";
$host = parse_url(SITE_URL, PHP_URL_HOST) ?: 'jaraaglobal.com';
$headers = [
    'From: JARAA website <no-reply@' . preg_replace('/^www\./', '', $host) . '>',
    'Reply-To: ' . $email,
    'MIME-Version: 1.0',
];
if ($attachment) {
    $boundary = 'jaraa-' . bin2hex(random_bytes(8));
    $headers[] = 'Content-Type: multipart/mixed; boundary="' . $boundary . '"';
    $body = "--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit\r\n\r\n$text\r\n"
        . "--$boundary\r\nContent-Type: application/octet-stream; name=\"{$attachment['name']}\"\r\n"
        . "Content-Transfer-Encoding: base64\r\nContent-Disposition: attachment; filename=\"{$attachment['name']}\"\r\n\r\n"
        . chunk_split(base64_encode((string)file_get_contents(ENQUIRY_DIR . '/files/' . $attachment['stored']))) . "--$boundary--";
} else {
    $headers[] = 'Content-Type: text/plain; charset=UTF-8';
    $body = $text;
}
if (!@mail($to, $subject, $body, implode("\r\n", $headers))) {
    // The enquiry is already saved in storage/enquiries, so it isn't lost.
    error_log('Enquiry ' . $record['id'] . ' saved but the notification email could not be sent.');
}

enquiry_reply(['message' => 'Thanks, ' . $name . '. Your request has been sent. Our team will contact you shortly.']);
