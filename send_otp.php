<?php
/**
 * send_otp.php
 * Step 1: receives an email, generates a one-time code, stores its hash,
 * and emails it through Gmail SMTP using PHPMailer.
 *
 * Requires: composer require phpmailer/phpmailer
 */

declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db_config.php';   // gives us $conn (mysqli)
require_once __DIR__ . '/config.php';      // SMTP + OTP settings
require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

function respond(bool $ok, string $message, int $code = 200): void
{
    http_response_code($code);
    echo json_encode(['success' => $ok, 'message' => $message]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$email = trim((string)($input['email'] ?? ''));

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(false, 'Please enter a valid email address.', 422);
}

// Look up the account, but never reveal to the client whether it exists.
$stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$userExists = $stmt->get_result()->num_rows > 0;
$stmt->close();

// Basic resend cooldown to discourage spamming the inbox.
$stmt = $conn->prepare('SELECT created_at FROM otp_codes WHERE email = ? ORDER BY id DESC LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$last = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($last && (time() - strtotime($last['created_at'])) < OTP_RESEND_COOLDOWN_SECONDS) {
    respond(false, 'Please wait a bit before requesting another code.', 429);
}

if ($userExists) {
    $otp = (string)random_int((int)(10 ** (OTP_LENGTH - 1)), (int)((10 ** OTP_LENGTH) - 1));
    $otpHash = hash('sha256', $otp);
    $expiresAt = (new DateTime())->modify('+' . OTP_EXPIRY_MINUTES . ' minutes')->format('Y-m-d H:i:s');

    // Invalidate any earlier unused codes for this email.
    $stmt = $conn->prepare('UPDATE otp_codes SET is_used = 1 WHERE email = ? AND is_used = 0');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare('INSERT INTO otp_codes (email, otp_hash, expires_at) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $email, $otpHash, $expiresAt);
    $stmt->execute();
    $stmt->close();

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;

        $mail->setFrom(SMTP_USERNAME, SMTP_FROM_NAME);
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Your password reset code';
        $mail->Body =
            '<p>Use the code below to reset your password:</p>'
            . '<h2 style="letter-spacing:6px;font-family:monospace">' . htmlspecialchars($otp) . '</h2>'
            . '<p>This code expires in ' . OTP_EXPIRY_MINUTES . ' minutes. '
            . 'If you did not request this, you can safely ignore this email.</p>';
        $mail->AltBody = "Your verification code is: $otp (expires in " . OTP_EXPIRY_MINUTES . " minutes)";

        $mail->send();
    } catch (MailException $e) {
        error_log('Mailer error: ' . $mail->ErrorInfo);
        respond(false, 'We could not send the code right now. Please try again shortly.', 500);
    }
}

// Track the in-progress reset without exposing whether the account exists.
$_SESSION['reset_email'] = $email;
$_SESSION['otp_verified'] = false;

respond(true, 'If an account exists for that email, a verification code has been sent.');
