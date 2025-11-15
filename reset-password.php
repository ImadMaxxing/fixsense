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
    echo json_encode(['message' => 'Method not allowed']);
    exit();
}


try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['message' => 'Database connection failed']);
    exit();
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['email'])) {
    http_response_code(400);
    echo json_encode(['message' => 'Email is required']);
    exit();
}

$email = filter_var($input['email'], FILTER_VALIDATE_EMAIL);

if (!$email) {
    http_response_code(400);
    echo json_encode(['message' => 'Invalid email format']);
    exit();
}

try {
    // Check if user exists
    $stmt = $pdo->prepare("SELECT id, full_name FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        // For security, don't reveal if email exists or not
        echo json_encode([
            'success' => true,
            'message' => 'If an account with this email exists, you will receive reset instructions.'
        ]);
        exit();
    }

    // Generate reset token
    $token = bin2hex(random_bytes(32));
    $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

    // Store reset token in database
    // First, create the password_resets table if it doesn't exist
    $createTable = "
        CREATE TABLE IF NOT EXISTS password_resets (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            email VARCHAR(255) NOT NULL,
            token VARCHAR(255) NOT NULL,
            expires_at DATETIME NOT NULL,
            used BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_token (token),
            INDEX idx_email (email),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ";
    
    $pdo->exec($createTable);

    // Delete any existing reset tokens for this email
    $stmt = $pdo->prepare("DELETE FROM password_resets WHERE email = ?");
    $stmt->execute([$email]);

    // Insert new reset token
    $stmt = $pdo->prepare("
        INSERT INTO password_resets (user_id, email, token, expires_at) 
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$user['id'], $email, $token, $expires]);

    // Create reset URL (auto-detect scheme and base path)
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    $resetUrl = $scheme . "://" . $_SERVER['HTTP_HOST'] . $basePath . "/reset-password-form.php?token=" . $token;

    // Email content
    $subject = "FixSense - Password Reset Request";
    $message = "
        <html>
        <head>
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #3498db, #2c3e50); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px; }
                .btn { display: inline-block; background: #3498db; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; margin: 20px 0; }
                .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
                .warning { background: #fff3cd; border: 1px solid #ffeaa7; color: #856404; padding: 15px; border-radius: 5px; margin: 20px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1><i class='fas fa-tools'></i> FixSense</h1>
                    <h2>Password Reset Request</h2>
                </div>
                <div class='content'>
                    <p>Hello " . htmlspecialchars($user['full_name']) . ",</p>
                    
                    <p>We received a request to reset your password for your FixSense account. If you made this request, click the button below to reset your password:</p>
                    
                    <div style='text-align: center;'>
                        <a href='" . $resetUrl . "' class='btn'>Reset Your Password</a>
                    </div>
                    
                    <p>Or copy and paste this link into your browser:</p>
                    <p style='word-break: break-all; background: #e9ecef; padding: 10px; border-radius: 5px;'>" . $resetUrl . "</p>
                    
                    <div class='warning'>
                        <strong>Important:</strong> This link will expire in 1 hour for security reasons.
                    </div>
                    
                    <p>If you didn't request this password reset, please ignore this email. Your password will remain unchanged.</p>
                    
                    <p>For security reasons, please don't share this email with anyone.</p>
                    
                    <p>Best regards,<br>The FixSense Team<br>ILP Kuantan Technical Education</p>
                </div>
                <div class='footer'>
                    <p>&copy; 2025 FixSense. All rights reserved.</p>
                    <p>This is an automated message, please do not reply to this email.</p>
                </div>
            </div>
        </body>
        </html>
    ";

    // Try SMTP via config/mail.php first, fallback to mail()
    $emailSent = false;
    $mailConfigPath = __DIR__ . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'mail.php';
    if (file_exists($mailConfigPath)) {
        $mailConfig = require $mailConfigPath;
        require_once __DIR__ . DIRECTORY_SEPARATOR . 'lib' . DIRECTORY_SEPARATOR . 'Mailer.php';
        if (class_exists('FixSense\\Mailer')) {
            $mailer = new FixSense\Mailer($mailConfig);
            if ($mailer->isAvailable()) {
                $adminEmail = $mailConfig['admin_email'] ?? $email;
                // Send to user only (this is a user action email)
                $res = $mailer->sendHtml($email, $user['full_name'] ?? $email, $subject, $message, ($mailConfig['from_email'] ?? null));
                $emailSent = $res['success'] ?? false;
            }
        }
    }
    
    if (!$emailSent) {
        $fromDomain = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=utf-8',
            'From: FixSense <noreply@' . $fromDomain . '>',
            'Reply-To: noreply@' . $fromDomain,
            'X-Mailer: PHP/' . phpversion()
        ];
        $emailSent = mail($email, $subject, $message, implode("\r\n", $headers));
    }

    if ($emailSent) {
        echo json_encode([
            'success' => true,
            'message' => 'Password reset instructions have been sent to your email address.',
            'debug' => [
                'email_sent' => true,
                'token_generated' => true,
                'expires_at' => $expires
            ]
        ]);
    } else {
        // Log the error but don't expose it to user
        error_log("Failed to send password reset email to: " . $email);
        
        echo json_encode([
            'success' => true,
            'message' => 'If an account with this email exists, you will receive reset instructions.',
            'debug' => [
                'email_sent' => false,
                'token_generated' => true,
                'note' => 'Email delivery failed but token was created'
            ]
        ]);
    }

} catch (PDOException $e) {
    error_log("Password reset database error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['message' => 'An error occurred. Please try again later.']);
} catch (Exception $e) {
    error_log("Password reset error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['message' => 'An error occurred. Please try again later.']);
}
?>