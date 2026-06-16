<?php
/**
 * verify_otp.php
 * Step 2: checks the submitted code against the stored hash for the
 * email being reset (tracked server-side via session, not the client).
 */

declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db_config.php';   // gives us $conn (mysqli)
require_once __DIR__ . '/config.php';      // OTP settings

function respond(bool $ok, string $message, int $code = 200): void
{
    http_response_code($code);
    echo json_encode(['success' => $ok, 'message' => $message]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$otp   = trim((string)($input['otp'] ?? ''));
$email = $_SESSION['reset_email'] ?? null;

if (!$email) {
    respond(false, 'Your session expired. Please start over.', 400);
}
if ($otp === '' || !ctype_digit($otp)) {
    respond(false, 'Please enter the code we sent you.', 422);
}

$stmt = $conn->prepare(
    'SELECT id, otp_hash, expires_at, attempts, is_used
     FROM otp_codes WHERE email = ? ORDER BY id DESC LIMIT 1'
);
$stmt->bind_param('s', $email);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row || (int)$row['is_used'] === 1) {
    respond(false, 'Invalid or expired code. Please request a new one.', 400);
}
if ((int)$row['attempts'] >= OTP_MAX_ATTEMPTS) {
    respond(false, 'Too many attempts. Please request a new code.', 429);
}
if (strtotime($row['expires_at']) < time()) {
    respond(false, 'This code has expired. Please request a new one.', 400);
}

if (!hash_equals($row['otp_hash'], hash('sha256', $otp))) {
    $stmt = $conn->prepare('UPDATE otp_codes SET attempts = attempts + 1 WHERE id = ?');
    $stmt->bind_param('i', $row['id']);
    $stmt->execute();
    $stmt->close();
    respond(false, 'Incorrect code. Please try again.', 400);
}

// Correct: consume the code and flag the session as verified.
$stmt = $conn->prepare('UPDATE otp_codes SET is_used = 1 WHERE id = ?');
$stmt->bind_param('i', $row['id']);
$stmt->execute();
$stmt->close();

$_SESSION['otp_verified']    = true;
$_SESSION['otp_verified_at'] = time();

respond(true, 'Code verified.');
