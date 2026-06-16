<?php
/**
 * config.php
 * Mail + OTP behavior settings.
 * Database settings now live in db_config.php instead.
 */

// ---- Gmail SMTP ----
// IMPORTANT: Gmail requires an "App Password", not your normal Gmail password.
// 1. Turn on 2-Step Verification on the Gmail account.
// 2. Go to https://myaccount.google.com/apppasswords and generate a 16-char app password.
// 3. Put that value in SMTP_PASSWORD below.
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'angelomartinez34579@gmail.com');
define('SMTP_PASSWORD', 'ahyk ilpt nuaw ipka');
define('SMTP_FROM_NAME', 'Barangay Watch');

// ---- OTP behavior ----
define('OTP_LENGTH', 6);              // digits
define('OTP_EXPIRY_MINUTES', 10);     // how long a code is valid
define('OTP_MAX_ATTEMPTS', 5);        // wrong tries allowed before requiring a new code
define('OTP_RESEND_COOLDOWN_SECONDS', 60); // min wait between sends
