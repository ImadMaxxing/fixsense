<?php
// Copy this file to mail.php and fill in your real credentials.
return [
    // Use 'smtp' to enable PHPMailer SMTP; set to 'disabled' to force fallback to mail()
    'driver' => 'smtp',

    // Gmail SMTP
    'host' => 'smtp.gmail.com',
    'port' => 465,           // 465 for SSL, 587 for TLS
    'encryption' => 'ssl',   // 'ssl' or 'tls'

    // The Gmail you will send from (must have 2FA enabled with an App Password)
    'username' => 'fixsense25@gmail.com',
    'password' => 'YOUR_GMAIL_APP_PASSWORD',

    // From details
    'from_email' => 'fixsense25@gmail.com',
    'from_name'  => 'FixSense Support',

    // Admin inbox that receives tickets
    'admin_email' => 'fixsense25@gmail.com',
    'admin_name'  => 'FixSense Support Team',
];
