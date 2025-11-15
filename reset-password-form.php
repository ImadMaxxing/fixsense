<?php
session_start();

// Get token from URL
$token = $_GET['token'] ?? '';

if (empty($token)) {
    header("Location: project.php");
    exit();
}



try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    // Verify token exists and hasn't expired
    $stmt = $pdo->prepare("
        SELECT pr.*, u.full_name, u.email 
        FROM password_resets pr 
        JOIN users u ON pr.user_id = u.id 
        WHERE pr.token = ? AND pr.expires_at > NOW() AND pr.used = FALSE
    ");
    $stmt->execute([$token]);
    $resetRequest = $stmt->fetch();

    if (!$resetRequest) {
        $error = "This password reset link is invalid or has expired.";
    }

} catch (PDOException $e) {
    $error = "Database error occurred.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - FixSense</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Mobile Optimization -->
    <link rel="stylesheet" href="css/mobile-optimization.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .reset-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 450px;
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            background: linear-gradient(135deg, #3498db, #2c3e50);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }

        .header .icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
        }

        .header h1 {
            font-size: 1.8rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .header p {
            opacity: 0.9;
            font-size: 1rem;
        }

        .form-content {
            padding: 40px 30px;
        }

        .input-group {
            margin-bottom: 25px;
        }

        .input-container {
            position: relative;
            display: flex;
            align-items: center;
            border: 2px solid #e1e8ed;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .input-container:focus-within {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .input-container i {
            padding: 18px;
            color: #7f8c8d;
            font-size: 1.1rem;
        }

        .input-container input {
            flex: 1;
            padding: 18px 15px 18px 0;
            border: none;
            outline: none;
            font-size: 1rem;
            background: transparent;
        }

        .btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(52, 152, 219, 0.3);
        }

        .btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .error-message {
            background: #fee;
            color: #c33;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 20px;
            border: 2px solid #fcc;
        }

        .success-message {
            background: #efe;
            color: #363;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 20px;
            border: 2px solid #cfc;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        .password-requirements {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
            font-size: 0.9rem;
            color: #666;
        }

        .password-requirements ul {
            margin: 10px 0 0 20px;
        }

        .password-requirements li {
            margin: 5px 0;
        }

        .strength-meter {
            height: 4px;
            background: #e1e8ed;
            border-radius: 2px;
            margin-top: 10px;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .strength-weak { background: #e74c3c; width: 25%; }
        .strength-fair { background: #f39c12; width: 50%; }
        .strength-good { background: #f1c40f; width: 75%; }
        .strength-strong { background: #27ae60; width: 100%; }
    </style>
</head>
<body>
    <div class="reset-container">
        <div class="header">
            <div class="icon">
                <i class="fas fa-key"></i>
            </div>
            <h1>Reset Your Password</h1>
            <p><?php echo isset($resetRequest) ? 'Enter your new password below' : 'Password Reset'; ?></p>
        </div>

        <div class="form-content">
            <?php if (isset($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
                <div class="back-link">
                    <a href="project.php">
                        <i class="fas fa-arrow-left"></i> Back to Login
                    </a>
                </div>
            <?php else: ?>
                <form id="resetForm">
                    <input type="hidden" id="resetToken" value="<?php echo htmlspecialchars($token); ?>">
                    
                    <div class="input-group">
                        <div class="input-container">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="newPassword" placeholder="Enter new password" required>
                        </div>
                        <div class="strength-meter">
                            <div class="strength-fill" id="strengthFill"></div>
                        </div>
                    </div>

                    <div class="input-group">
                        <div class="input-container">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="confirmPassword" placeholder="Confirm new password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn" id="resetBtn">
                        <i class="fas fa-check"></i>
                        Update Password
                    </button>

                    <div class="password-requirements">
                        <strong>Password Requirements:</strong>
                        <ul>
                            <li>At least 8 characters long</li>
                            <li>Contains uppercase and lowercase letters</li>
                            <li>Contains at least one number</li>
                            <li>Contains at least one special character</li>
                        </ul>
                    </div>
                </form>

                <div class="back-link">
                    <a href="project.php">
                        <i class="fas fa-arrow-left"></i> Back to Login
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Password strength checker
        const newPasswordInput = document.getElementById('newPassword');
        const confirmPasswordInput = document.getElementById('confirmPassword');
        const strengthFill = document.getElementById('strengthFill');
        const resetForm = document.getElementById('resetForm');
        const resetBtn = document.getElementById('resetBtn');

        if (newPasswordInput) {
            newPasswordInput.addEventListener('input', function() {
                const password = this.value;
                const strength = calculatePasswordStrength(password);
                updateStrengthMeter(strength);
            });
        }

        function calculatePasswordStrength(password) {
            let score = 0;
            
            if (password.length >= 8) score++;
            if (/[a-z]/.test(password)) score++;
            if (/[A-Z]/.test(password)) score++;
            if (/[0-9]/.test(password)) score++;
            if (/[^A-Za-z0-9]/.test(password)) score++;
            
            return score;
        }

        function updateStrengthMeter(strength) {
            strengthFill.className = 'strength-fill';
            
            if (strength <= 2) {
                strengthFill.classList.add('strength-weak');
            } else if (strength === 3) {
                strengthFill.classList.add('strength-fair');
            } else if (strength === 4) {
                strengthFill.classList.add('strength-good');
            } else if (strength === 5) {
                strengthFill.classList.add('strength-strong');
            }
        }

        if (resetForm) {
            resetForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const token = document.getElementById('resetToken').value;
                const newPassword = document.getElementById('newPassword').value;
                const confirmPassword = document.getElementById('confirmPassword').value;
                
                if (newPassword !== confirmPassword) {
                    alert('Passwords do not match');
                    return;
                }
                
                if (newPassword.length < 8) {
                    alert('Password must be at least 8 characters long');
                    return;
                }
                
                resetBtn.disabled = true;
                resetBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
                
                try {
                    const response = await fetch('process-password-reset.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            token: token,
                            new_password: newPassword
                        })
                    });
                    
                    const data = await response.json();
                    
                    if (response.ok) {
                        document.querySelector('.form-content').innerHTML = `
                            <div class="success-message">
                                <i class="fas fa-check-circle"></i>
                                Password updated successfully! You can now login with your new password.
                            </div>
                            <div class="back-link">
                                <a href="project.php">
                                    <i class="fas fa-sign-in-alt"></i> Go to Login
                                </a>
                            </div>
                        `;
                    } else {
                        alert(data.message || 'Failed to update password');
                        resetBtn.disabled = false;
                        resetBtn.innerHTML = '<i class="fas fa-check"></i> Update Password';
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('An error occurred while updating password');
                    resetBtn.disabled = false;
                    resetBtn.innerHTML = '<i class="fas fa-check"></i> Update Password';
                }
            });
        }
    </script>
    
    <!-- Mobile Optimization -->
    <script src="js/mobile-optimization.js"></script>
</body>
</html>