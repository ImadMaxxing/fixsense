<?php
// Gmail SMTP configuration for FixSense
// IMPORTANT: Replace YOUR_GMAIL_APP_PASSWORD with your real Gmail App Password
// How to get it: Google Account > Security > 2-Step Verification > App Passwords
return [
    'driver' => 'smtp',

    // Gmail SMTP
    'host' => 'smtp.gmail.com',
    'port' => 465,           // 465 for SSL, 587 for TLS
    'encryption' => 'ssl',   // 'ssl' or 'tls'

    // Gmail credentials (use an App Password, not your main password)
    'username' => 'fixsense25@gmail.com',
    'password' => 'FixSense25',

    // Sender details
    'from_email' => 'fixsense25@gmail.com',
    'from_name'  => 'FixSense Support',

    // Admin inbox (receives support tickets)
    'admin_email' => 'fixsense25@gmail.com',
    'admin_name'  => 'FixSense Support Team',
];
