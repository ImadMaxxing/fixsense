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

if (!$input || !isset($input['token']) || !isset($input['new_password'])) {
    http_response_code(400);
    echo json_encode(['message' => 'Token and new password are required']);
    exit();
}

$token = $input['token'];
$newPassword = $input['new_password'];

// Validate password strength
if (strlen($newPassword) < 8) {
    http_response_code(400);
    echo json_encode(['message' => 'Password must be at least 8 characters long']);
    exit();
}

try {
    $pdo->beginTransaction();

    // Verify token exists and hasn't expired
    $stmt = $pdo->prepare("
        SELECT pr.*, u.id as user_id, u.email 
        FROM password_resets pr 
        JOIN users u ON pr.user_id = u.id 
        WHERE pr.token = ? AND pr.expires_at > NOW() AND pr.used = FALSE
    ");
    $stmt->execute([$token]);
    $resetRequest = $stmt->fetch();

    if (!$resetRequest) {
        $pdo->rollBack();
        http_response_code(400);
        echo json_encode(['message' => 'Invalid or expired reset token']);
        exit();
    }

    // Hash the new password
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    // Update user's password
    $stmt = $pdo->prepare("UPDATE users SET password = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->execute([$hashedPassword, $resetRequest['user_id']]);

    // Mark reset token as used
    $stmt = $pdo->prepare("UPDATE password_resets SET used = TRUE WHERE token = ?");
    $stmt->execute([$token]);

    // Delete all other reset tokens for this user
    $stmt = $pdo->prepare("DELETE FROM password_resets WHERE user_id = ? AND token != ?");
    $stmt->execute([$resetRequest['user_id'], $token]);

    $pdo->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Password updated successfully'
    ]);

} catch (PDOException $e) {
    $pdo->rollBack();
    error_log("Password update database error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['message' => 'An error occurred while updating password']);
} catch (Exception $e) {
    $pdo->rollBack();
    error_log("Password update error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['message' => 'An error occurred while updating password']);
}
?>