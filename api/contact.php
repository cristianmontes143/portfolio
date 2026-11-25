<?php
declare(strict_types=1);

/**
 * Contact Form Backend Endpoint
 * Handles CSRF verification, honeypot filtering, rate limiting, validation,
 * input sanitization, optional MySQL/PostgreSQL PDO storage, and JSONL file storage.
 */

require_once dirname(__DIR__) . '/includes/helpers.php';

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

function json_response(int $statusCode, array $payload): never
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    json_response(405, [
        'success' => false,
        'message' => 'Method not allowed. Please submit the form via POST.',
    ]);
}

// 1. CSRF verification
$submittedToken = isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : '';
if (!verify_csrf_token($submittedToken)) {
    json_response(403, [
        'success' => false,
        'message' => 'Security token expired or invalid. Please refresh the page and try again.',
    ]);
}

// 2. Honeypot anti-spam check
$honeypot = trim((string) ($_POST['website'] ?? ''));
if ($honeypot !== '') {
    // Pretend success to avoid tipping off automated bots
    json_response(200, [
        'success' => true,
        'message' => 'Thank you! Your message has been received.',
    ]);
}

// 3. Session rate limiting (max 5 messages per 10 minutes)
$now = time();
$windowSeconds = 600;
$maxRequests = 5;
$_SESSION['contact_rate_log'] = array_values(array_filter(
    $_SESSION['contact_rate_log'] ?? [],
    static fn ($ts): bool => is_int($ts) && ($now - $ts) < $windowSeconds
));

if (count($_SESSION['contact_rate_log']) >= $maxRequests) {
    json_response(429, [
        'success' => false,
        'message' => 'Too many messages sent recently. Please wait a few minutes before trying again.',
    ]);
}

// 4. Sanitize and validate input
$cleanSingleLine = static function (string $value): string {
    $value = strip_tags($value);
    $value = preg_replace('/[\r\n\t]+/', ' ', $value) ?? '';
    return trim(preg_replace('/\s{2,}/', ' ', $value) ?? '');
};

$cleanMultiline = static function (string $value): string {
    $value = strip_tags($value);
    $value = str_replace(["\r\n", "\r"], "\n", $value);
    return trim($value);
};

$name = $cleanSingleLine((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$subject = $cleanSingleLine((string) ($_POST['subject'] ?? ''));
$message = $cleanMultiline((string) ($_POST['message'] ?? ''));

$errors = [];

if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
    $errors['name'] = 'Please enter a valid name between 2 and 100 characters.';
}

if ($email === '' || mb_strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $email)) {
    $errors['email'] = 'Please enter a valid email address.';
}

if (mb_strlen($subject) < 3 || mb_strlen($subject) > 150) {
    $errors['subject'] = 'Subject must be between 3 and 150 characters.';
}

if (mb_strlen($message) < 10 || mb_strlen($message) > 2000) {
    $errors['message'] = 'Message must be between 10 and 2,000 characters.';
}

if (!empty($errors)) {
    json_response(422, [
        'success' => false,
        'message' => 'Please correct the highlighted errors and try again.',
        'errors' => $errors,
    ]);
}

// 5. Prepare record
$record = [
    'id' => bin2hex(random_bytes(8)),
    'name' => $name,
    'email' => $email,
    'subject' => $subject,
    'message' => $message,
    'ip_address' => (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown'),
    'user_agent' => mb_substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
    'created_at' => gmdate('Y-m-d\TH:i:s\Z'),
];

$savedToDb = false;
$savedToFile = false;

// 6a. Attempt optional PDO persistence (MySQL / PostgreSQL)
$pdo = get_db_connection();
if ($pdo instanceof PDO) {
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO contact_messages (name, email, subject, message, ip_address, user_agent, created_at)
             VALUES (:name, :email, :subject, :message, :ip_address, :user_agent, :created_at)'
        );
        $stmt->execute([
            ':name' => $record['name'],
            ':email' => $record['email'],
            ':subject' => $record['subject'],
            ':message' => $record['message'],
            ':ip_address' => $record['ip_address'],
            ':user_agent' => $record['user_agent'],
            ':created_at' => date('Y-m-d H:i:s'),
        ]);
        $savedToDb = true;
    } catch (Throwable $e) {
        $savedToDb = false;
    }
}

// 6b. Always persist reliably to local JSONL storage (fallback / backup)
$storageDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'messages';
if (!is_dir($storageDir)) {
    @mkdir($storageDir, 0755, true);
}

$logFile = $storageDir . DIRECTORY_SEPARATOR . 'submissions.jsonl';
$line = json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;

if (@file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX) !== false) {
    $savedToFile = true;
}

if (!$savedToDb && !$savedToFile) {
    json_response(500, [
        'success' => false,
        'message' => 'Could not save your message due to a server storage error. Please try again later.',
    ]);
}

$_SESSION['contact_rate_log'][] = $now;

json_response(200, [
    'success' => true,
    'message' => 'Thank you, ' . $name . '! Your message has been sent successfully. I will get back to you soon.',
    'storage' => $savedToDb ? 'database' : 'local',
]);
