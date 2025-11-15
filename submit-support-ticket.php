<?php
session_start();

// Set JSON and CORS headers
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Accept");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

// Get form data
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$role = $_POST['role'] ?? '';
$priority = $_POST['priority'] ?? '';
$category = $_POST['category'] ?? '';
$browser = $_POST['browser'] ?? '';
$subject = $_POST['subject'] ?? '';
$message = $_POST['message'] ?? '';

// Validate required fields
if (empty($name) || empty($email) || empty($role) || empty($priority) || empty($category) || empty($subject) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'All required fields must be filled out']);
    exit();
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit();
}

// Generate ticket ID
$ticketId = 'ST-' . date('Ymd') . '-' . sprintf('%04d', rand(1000, 9999));

// Prepare a safe ticket log payload and file path (fallback logging)
$ticketLogDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'support_tickets';
if (!is_dir($ticketLogDir)) {
    @mkdir($ticketLogDir, 0775, true);
}

/**
 * Persist ticket to a JSON file for auditing and fallback visibility
 */
function saveTicketLog($ticketLogDir, $ticketId, $payload) {
    $payload['ticketId'] = $ticketId;
    $payload['receivedAt'] = date('c');
    $logPath = $ticketLogDir . DIRECTORY_SEPARATOR . $ticketId . '.json';
    @file_put_contents($logPath, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// Prepare email content
$to = "fixsense25@gmail.com";
$emailSubject = "[FixSense Support] {$priority} Priority: {$subject} (Ticket: {$ticketId})";

// Priority badges for email
$priorityBadges = [
    'urgent' => '🔴 URGENT',
    'high' => '🟠 HIGH',
    'medium' => '🟡 MEDIUM',
    'low' => '🟢 LOW'
];

$priorityBadge = $priorityBadges[$priority] ?? '⚪ UNKNOWN';

// Try to load mail config (optional)
$mailConfig = null;
$mailConfigPath = __DIR__ . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'mail.php';
if (file_exists($mailConfigPath)) {
    $mailConfig = require $mailConfigPath;
}

// HTML email content
$emailContent = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #2c3e50, #34495e); color: white; padding: 30px; text-align: center; }
        .content { padding: 30px; }
        .ticket-info { background: #f8f9fa; border-left: 4px solid #007bff; padding: 20px; margin: 20px 0; border-radius: 5px; }
        .priority-urgent { border-left-color: #dc3545; background: #fff5f5; }
        .priority-high { border-left-color: #fd7e14; background: #fff8f0; }
        .priority-medium { border-left-color: #ffc107; background: #fffbf0; }
        .priority-low { border-left-color: #28a745; background: #f0fff4; }
        .field-group { margin-bottom: 20px; }
        .field-label { font-weight: bold; color: #2c3e50; margin-bottom: 5px; }
        .field-value { background: #f8f9fa; padding: 10px; border-radius: 5px; border: 1px solid #e9ecef; }
        .message-content { background: #ffffff; border: 2px solid #e9ecef; padding: 20px; border-radius: 8px; margin: 15px 0; white-space: pre-wrap; }
        .footer { background: #2c3e50; color: white; padding: 20px; text-align: center; font-size: 14px; }
        .priority-badge { display: inline-block; padding: 8px 16px; border-radius: 20px; font-weight: bold; margin-bottom: 15px; }
        .urgent-badge { background: #dc3545; color: white; }
        .high-badge { background: #fd7e14; color: white; }
        .medium-badge { background: #ffc107; color: black; }
        .low-badge { background: #28a745; color: white; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h1>🎫 FixSense Support Ticket</h1>
            <p>New support request received</p>
        </div>
        
        <div class='content'>
            <div class='ticket-info priority-{$priority}'>
                <div class='priority-badge {$priority}-badge'>{$priorityBadge}</div>
                <h2>Ticket ID: {$ticketId}</h2>
                <p><strong>Submitted:</strong> " . date('F j, Y \a\t g:i A T') . "</p>
            </div>
            
            <div class='field-group'>
                <div class='field-label'>👤 Contact Information</div>
                <div class='field-value'>
                    <strong>Name:</strong> {$name}<br>
                    <strong>Email:</strong> {$email}<br>
                    <strong>Role:</strong> " . ucfirst($role) . "
                </div>
            </div>
            
            <div class='field-group'>
                <div class='field-label'>📋 Issue Details</div>
                <div class='field-value'>
                    <strong>Category:</strong> {$category}<br>
                    <strong>Priority:</strong> " . ucfirst($priority) . "<br>
                    <strong>Browser/Device:</strong> {$browser}
                </div>
            </div>
            
            <div class='field-group'>
                <div class='field-label'>📝 Subject</div>
                <div class='field-value'>{$subject}</div>
            </div>
            
            <div class='field-group'>
                <div class='field-label'>💬 Detailed Description</div>
                <div class='message-content'>{$message}</div>
            </div>
            
            <div class='ticket-info'>
                <h3>📞 Response Information</h3>
                <p><strong>Expected Response Time:</strong></p>
                <ul>";

// Add response time info based on priority
switch($priority) {
    case 'urgent':
        $emailContent .= "<li>🔴 <strong>Within 2 hours</strong> during business hours</li>";
        break;
    case 'high':
        $emailContent .= "<li>🟠 <strong>Within 8 hours</strong> during business hours</li>";
        break;
    case 'medium':
        $emailContent .= "<li>🟡 <strong>Within 24 hours</strong></li>";
        break;
    case 'low':
        $emailContent .= "<li>🟢 <strong>Within 48 hours</strong></li>";
        break;
}

$emailContent .= "
                </ul>
                <p><strong>Contact Method:</strong> We will respond via email to {$email}</p>
            </div>
        </div>
        
        <div class='footer'>
            <p>&copy; 2025 FixSense Technical Support</p>
            <p>Institut Latihan Perindustrian (ILP) Kuantan</p>
            <p>This is an automated message from the FixSense support system.</p>
        </div>
    </div>
</body>
</html>
";

// Decide how to send email: PHPMailer SMTP if configured, else PHP mail() fallback
$emailSent = false;
$smtpError = null;

if (is_array($mailConfig) && ($mailConfig['driver'] ?? 'smtp') === 'smtp') {
    // Use PHPMailer if available
    require_once __DIR__ . DIRECTORY_SEPARATOR . 'lib' . DIRECTORY_SEPARATOR . 'Mailer.php';
    if (class_exists('FixSense\\Mailer')) {
        $mailer = new FixSense\Mailer($mailConfig);
        if ($mailer->isAvailable()) {
            $adminEmail = $mailConfig['admin_email'] ?? $to;
            $adminName  = $mailConfig['admin_name']  ?? 'FixSense Support';
            $res = $mailer->sendHtml($adminEmail, $adminName, $emailSubject, $emailContent, $email);
            $emailSent = $res['success'] ?? false;
            if (!$emailSent) { $smtpError = $res['message'] ?? 'Unknown SMTP error'; }
        }
    }
}

if (!$emailSent) {
    // Fallback to PHP mail()
    $fromDomain = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $headers = [
        'MIME-Version: 1.0',
        'Content-type: text/html; charset=utf-8',
        // Use domain-based From for better deliverability with mail()
        'From: FixSense Support <noreply@' . $fromDomain . '>',
        'Reply-To: ' . $email,
        'X-Mailer: PHP/' . phpversion(),
        'X-Priority: ' . ($priority === 'urgent' ? '1' : ($priority === 'high' ? '2' : '3'))
    ];
    $emailSent = mail($to, $emailSubject, $emailContent, implode("\r\n", $headers));
    if (!$emailSent) {
        // Log email sending failure
        error_log("Failed to send support ticket email via SMTP/mail: " . ($smtpError ?: 'mail() failed'));
    }
}

// Always log the ticket regardless of email result
saveTicketLog($ticketLogDir, $ticketId, [
    'name' => $name,
    'email' => $email,
    'role' => $role,
    'priority' => $priority,
    'category' => $category,
    'browser' => $browser,
    'subject' => $subject,
    'message' => $message,
    'emailSent' => $emailSent,
]);

if ($emailSent) {
    // Send confirmation email to user
    $userSubject = "FixSense Support - Ticket Received (#{$ticketId})";
    $userContent = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
            .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
            .header { background: linear-gradient(135deg, #28a745, #20c997); color: white; padding: 30px; text-align: center; }
            .content { padding: 30px; }
            .ticket-info { background: #f8f9fa; border-left: 4px solid #28a745; padding: 20px; margin: 20px 0; border-radius: 5px; }
            .footer { background: #2c3e50; color: white; padding: 20px; text-align: center; font-size: 14px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>✅ Support Ticket Received</h1>
                <p>Thank you for contacting FixSense Support</p>
            </div>
            
            <div class='content'>
                <p>Dear {$name},</p>
                
                <p>We have received your support request and a ticket has been created for tracking purposes.</p>
                
                <div class='ticket-info'>
                    <h3>📋 Ticket Information</h3>
                    <p><strong>Ticket ID:</strong> {$ticketId}</p>
                    <p><strong>Subject:</strong> {$subject}</p>
                    <p><strong>Priority:</strong> " . ucfirst($priority) . "</p>
                    <p><strong>Category:</strong> {$category}</p>
                    <p><strong>Submitted:</strong> " . date('F j, Y \a\t g:i A T') . "</p>
                </div>
                
                <p><strong>What happens next?</strong></p>
                <ul>
                    <li>Our technical support team will review your request</li>
                    <li>We'll investigate the issue based on the priority level</li>
                    <li>You'll receive a response via email within our standard timeframe</li>
                    <li>We may ask for additional information if needed</li>
                </ul>
                
                <p><strong>Need to add more information?</strong><br>
                Simply reply to this email with your ticket ID ({$ticketId}) in the subject line.</p>
                
                <p>Thank you for using FixSense!</p>
                
                <p>Best regards,<br>
                FixSense Technical Support Team<br>
                Institut Latihan Perindustrian (ILP) Kuantan</p>
            </div>
            
            <div class='footer'>
                <p>&copy; 2025 FixSense Technical Support</p>
                <p>This is an automated confirmation message.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Send confirmation to user using same channel
    $userSent = false;
    if (isset($mailer) && $mailer instanceof FixSense\Mailer && $mailer->isAvailable()) {
        $res2 = $mailer->sendHtml($email, $name, $userSubject, $userContent, ($mailConfig['from_email'] ?? 'fixsense25@gmail.com'));
        $userSent = $res2['success'] ?? false;
        if (!$userSent) {
            error_log('Failed to send user confirmation via SMTP: ' . ($res2['message'] ?? ''));
        }
    }
    if (!$userSent) {
        $userHeaders = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=utf-8',
            'From: FixSense Support <fixsense25@gmail.com>',
            'Reply-To: fixsense25@gmail.com',
            'X-Mailer: PHP/' . phpversion()
        ];
        @mail($email, $userSubject, $userContent, implode("\r\n", $userHeaders));
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Support ticket submitted successfully!',
        'ticketId' => $ticketId,
        'responseTime' => $priority === 'urgent' ? '2 hours' : ($priority === 'high' ? '8 hours' : ($priority === 'medium' ? '24 hours' : '48 hours'))
    ]);
} else {
    // Log the error
    error_log("Failed to send support email. User: {$email}, Subject: {$subject}");
    
    echo json_encode([
        'success' => false,
        'message' => 'Failed to send support ticket via email. Your ticket was saved on the server and our team can still view it.',
        'ticketId' => $ticketId,
        'saved' => true
    ]);
}
?>