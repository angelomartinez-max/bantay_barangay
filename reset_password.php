<?php
/**
 * reset_password.php
 * Step 3: saves the new password, but only if this session already
 * passed verify_otp.php for the same email.
 */

declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db_config.php'; // gives us $conn (mysqli)

function respond(bool $ok, string $message, int $code = 200): void
{
    http_response_code($code);
    echo json_encode(['success' => $ok, 'message' => $message]);
    exit;
}

$email      = $_SESSION['reset_email'] ?? null;
$verified   = $_SESSION['otp_verified'] ?? false;
$verifiedAt = $_SESSION['otp_verified_at'] ?? 0;

if (!$email || !$verified) {
    respond(false, 'Please verify your code before setting a new password.', 400);
}
// Require this step to happen reasonably soon after verification.
if ((time() - (int)$verifiedAt) > 600) {
    respond(false, 'Your session expired. Please start over.', 400);
}

$input    = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$password = (string)($input['password'] ?? '');
$confirm  = (string)($input['confirm_password'] ?? '');

if (strlen($password) < 8) {
    respond(false, 'Password must be at least 8 characters long.', 422);
}
if ($password !== $confirm) {
    respond(false, 'Passwords do not match.', 422);
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare('UPDATE users SET password = ? WHERE email = ?');
$stmt->bind_param('ss', $hash, $email);
$stmt->execute();
$stmt->close();

// Clear the reset session so it can't be reused.
unset($_SESSION['reset_email'], $_SESSION['otp_verified'], $_SESSION['otp_verified_at']);

respond(true, 'Your password has been updated. You can now log in.');
