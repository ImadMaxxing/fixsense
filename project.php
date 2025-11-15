<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$fullName = $isLoggedIn ? htmlspecialchars($_SESSION['full_name']) : '';
$firstName = $isLoggedIn ? explode(' ', trim($fullName))[0] : '';
$role = $isLoggedIn ? $_SESSION['role'] : '';
$avatar = 'default.png';
if ($isLoggedIn) {
    try {
     
        $stmt = $pdo->prepare("SELECT avatar FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        if ($user && !empty($user['avatar'])) {
            $avatar = htmlspecialchars($user['avatar']);
        }
    } catch (Exception $e) {
        // Fallback to default if DB fails
    }
}
$initials = $isLoggedIn ? strtoupper(substr($fullName, 0, 1)) : 'U';
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Access Denied</title>
        <style>
            body {
                font-family: "Segoe UI", sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
                background: #f8f9fa;
                color: #e74c3c;
            }
            .message {
                text-align: center;
                padding: 30px;
                border: 2px solid #e74c3c;
                border-radius: 10px;
                background: white;
                box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            }
            .message h2 {
                margin: 0 0 15px;
                font-size: 1.5rem;
            }
            .message p {
                margin: 0;
                color: #2c3e50;
            }
        </style>
    </head>
    <body>
        <div class="message">
            <h2>⚠️ Admin Access Restricted</h2>
            <p>You\'re an admin. Your job is to monitor and manage the platform, not join them. You don\'t belong here. Sorry...<br>Redirecting to Admin Dashboard...</p>
        </div>
        <script>
            setTimeout(function() {
                window.location.href = "admin.php";
            }, 4500); // Redirect after 4.5 seconds
        </script>
    </body>
    </html>';
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FixSense - Master Troubleshooting, Anytime, Anywhere</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/darkmode.css">
    <!-- Mobile Optimization -->
    <link rel="stylesheet" href="css/mobile-optimization.css">
    <link rel="stylesheet" href="css/project.css">
    <link rel="shortcut icon" href="FixSenseIcons.ico" type="image/x-icon">
</head>

<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="#" class="logo">
                    <i class="fas fa-tools"></i>FixSense
                </a>
                <ul class="nav-links">
                    <li class="mobile-close" style="display: none;">
                        <span style="font-size: 1.5rem; cursor: pointer; color: var(--primary-color);">
                            <i class="fas fa-times"></i>
                        </span>
                    </li>
                    <li><a href="#">Home</a></li>
                    <?php if ($isLoggedIn): ?>
                        <li><a href="simulationSelection.php">Simulations</a></li>
                    <?php else: ?>
                        <li><a href="#" id="simulationsLink">Simulations</a></li>
                    <?php endif; ?>
                    <?php if ($isLoggedIn): ?>
                        <li><a href="ai-chatbot.php">AI Chatbot</a></li>
                    <?php else: ?>
                        <li><a href="#" id=ai-chatbot-link>AI Chatbot</a></li>
                    <?php endif; ?>
                    <?php if ($isLoggedIn): ?>
                        <li><a href="studentDashboard.php">Performance</a></li>
                    <?php endif; ?>
                    <?php if ($isLoggedIn): ?>
                        <li><a href="profile.php">Profile</a></li>
                    <?php endif; ?>

                    <!-- Mobile Auth Section -->
                    <li class="mobile-auth" style="display: none; margin-top: 20px; padding-top: 20px; border-top: 2px solid var(--primary-color);">
                        <?php if ($isLoggedIn): ?>
                            <div style="text-align: center; margin-bottom: 15px;">
                                <!-- Avatar -->
                                <div style="width: 50px; height: 50px; border-radius: 50%; overflow: hidden; margin: 0 auto 12px; display: flex; align-items: center; justify-content: center; background: #2c3e50; color: white; font-weight: bold; font-size: 1.2rem;">
                                    <?php if ($avatar !== 'default.png'): ?>
                                        <img src="uploads/<?= $avatar ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php else: ?>
                                        <?= $initials ?>
                                    <?php endif; ?>
                                </div>
                                <!-- Greeting -->
                                <span style="color: white; background: #2c3e50; padding: 8px 16px; border-radius: 4px; font-weight: 600;">
                                    Hello, <?= $firstName ?>
                                </span>
                            </div>
                            <button id="mobileLogoutBtn" class="btn" style="width: 100%; background: #e74c3c; border: none; padding: 12px; border-radius: 8px; color: white; font-weight: 600;">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        <?php else: ?>
                            <button id="mobileLoginBtn" class="btn mobile-auth-btn" style="width: 100%; margin-bottom: 10px; padding: 12px; border-radius: 8px; background: var(--primary-color); color: white; border: none; font-weight: 600; cursor: pointer;">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </button>
                            <button id="mobileRegisterBtn" class="btn btn-secondary mobile-auth-btn" style="width: 100%; padding: 12px; border-radius: 8px; background: #34495e; color: white; border: none; font-weight: 600; cursor: pointer;">
                                <i class="fas fa-user-plus"></i> Register
                            </button>
                        <?php endif; ?>
                    </li>
                </ul>
                <div class="auth-buttons">
                    <?php if ($isLoggedIn): ?>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <!-- Avatar -->
                            <div style="width: 36px; height: 36px; border-radius: 50%; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #2c3e50; color: white; font-weight: bold; font-size: 1rem;">
                                <?php if ($avatar !== 'default.png'): ?>
                                    <img src="uploads/<?= $avatar ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <?= $initials ?>
                                <?php endif; ?>
                            </div>
                            <!-- Greeting + Logout -->
                            <span id="greeting" style="color: white; background: #2c3e50; padding: 8px 16px; border-radius: 4px; font-weight: 600;">
                                Hello, <?= $firstName ?>
                            </span>
                            <button id="logoutBtn" class="btnLogout" style="background: #e74c3c;">Logout</button>
                        </div>
                    <?php else: ?>
                        <a href="#" class="btn" onclick="openModal(); return false;">Login</a>
                        <a href="#" class="btn btn-secondary" onclick="openRegisterModal(); return false;">Register</a>
                    <?php endif; ?>
                </div>
                <div class="mobile-toggle">
                    <i class="fas fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero scroll-animate">
        <div class="hero-bg hero-right"></div>
        <div class="hero-bg hero-left"></div>
        <div class="container">
            <div class="hero-content">
                <h1>Practice Real-World Troubleshooting Skills</h1>
                <p>For Automotive Fields</p>

                <!-- Introduction to ILP Kuantan -->
                <p style="font-size: 1.1rem; color: var(--dark-color); margin-bottom: 25px; max-width: 600px;">
                    Developed for students and instructors at <strong>Institute Latihan Perindustrian (ILP) Kuantan</strong>, Pahang.
                    As a key Technical and Vocational Education and Training (TVET) institution, ILP Kuantan is committed to
                    producing skilled graduates ready for Industry 4.0. FixSense supports that goal by providing flexible,
                    interactive troubleshooting practice in automotive fields, complementing hands-on workshop training.
                </p>

                <div class="cta-buttons">
                    <?php if ($isLoggedIn): ?>
                        <a href="simulationSelection.php" class="btn">Start Simulation</a>
                    <?php else: ?>
                        <a href="#" class="btn" id="startSimulationBtn">Start Simulation</a>
                    <?php endif; ?>
                    <a href="extra_notes.php" class="btn btn-secondary">Extra Notes</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <h2 class="section-title scroll-animate">Key Features</h2>
            <p class="section-subtitle scroll-animate delay-1">FixSense provides comprehensive troubleshooting training through interactive
                simulations, AI assistance, and performance tracking</p>

            <div class="features-grid">
                <div class="feature-card scroll-animate delay-1">
                    <div class="feature-icon">
                        <i class="fas fa-puzzle-piece"></i>
                    </div>
                    <h3>Interactive Simulations</h3>
                    <p>Step-by-step decision-making with instant feedback for automotive troubleshooting scenarios.
                        Practice real-world problems in a risk-free environment.</p>
                </div>

                <div class="feature-card scroll-animate delay-2">
                    <div class="feature-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <h3>AI Chatbot Assistance</h3>
                    <p>Get real-time guidance for troubleshooting questions. The AI chatbot provides step-by-step
                        explanations and industry-standard diagnostic sequences to help you understand the "why" behind
                        solutions.</p>
                </div>

                <div class="feature-card scroll-animate delay-3">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Performance Analytics</h3>
                    <p>Track your progress and identify weak areas through detailed performance reports. Visualize your
                        improvement over time with comprehensive analytics and actionable insights.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works" id="how-it-works">
        <div class="container">
            <h2 class="section-title scroll-animate">How It Works</h2>
            <p class="section-subtitle scroll-animate delay-1">Master troubleshooting skills through our structured learning approach</p>

            <div class="steps">
                <div class="step scroll-animate delay-1">
                    <div class="step-number">1</div>
                    <div class="step-icon">
                        <i class="fas fa-list-ul"></i>
                    </div>
                    <h3>Choose a Scenario</h3>
                    <p>Select from a range of realistic problems like "Diagnose a Faulty Car Battery" across automotive
                        domain.</p>
                </div>

                <div class="step scroll-animate delay-2">
                    <div class="step-number ">2</div>
                    <div class="step-icon">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <h3>Solve Step-by-Step</h3>
                    <p>Make decisions at each troubleshooting stage, following industry-standard diagnostic sequences.
                        Your choices determine the path and outcome of the simulation.</p>
                </div>

                <div class="step scroll-animate delay-3">
                    <div class="step-number">3</div>
                    <div class="step-icon">
                        <i class="fas fa-comment-dots"></i>
                    </div>
                    <h3>Get Instant Feedback</h3>
                    <p>Receive immediate explanations for your choices, highlighting correct approaches and identifying
                        mistakes with detailed reasoning based on industry best practices.</p>
                </div>

                <div class="step scroll-animate delay-4">
                    <div class="step-number">4</div>
                    <div class="step-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3>Review & Improve</h3>
                    <p>Analyze your performance reports to understand your strengths and areas for improvement. Retake
                        scenarios to reinforce learning and track your progress over time.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="testimonial-section">
        <div class="container">
            <div class="testimonial scroll-animate">
                <p class="testimonial-content">"FixSense helped me understand car diagnostics better than textbooks! The
                    interactive simulations made me think like a professional technician, and the instant feedback
                    helped me learn from my mistakes immediately."</p>
                <p class="testimonial-author">— ILP Kuantan Student</p>
            </div>

            <div class="preview-image scroll-animate delay-1">
                <img src="/Design/Scenario_img.png"
                    alt="FixSense Simulation Interface">
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container scroll-animate">
            <h2>Ready to Enhance Your Troubleshooting Skills?</h2>
            <p>Join hundreds of students at ILP Kuantan who are using FixSense to practice real-world technical
                problem-solving anytime, anywhere.</p>
            <div class="cta-buttons">
                <a href="project.php" class="btn">Get Started as Student</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container scroll-animate">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>FixSense</h3>
                    <p>Master Troubleshooting, Anytime, Anywhere. Web-based platform for technical skill development in
                        automotive fields.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>

                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="project.php">Home</a></li>
                        <li><a href="simulationSelection.php">Simulations</a></li>
                        <li><a href="ai-chatbot.php">AI Chatbot</a></li>
                        <li><a href="studentDashboard.php">Performance Tracking</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h3>Resources</h3>
                    <ul>
                        <li><a href="faq.php">FAQs</a></li>
                        <li><a href="technical-support.php">Technical Support</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h3>Contact Us</h3>
                    <ul>
                        <li><i class="fas fa-envelope"></i> fixsense25@gmail.com</li>
                        <li><i class="fas fa-phone"></i> +60 17-725 0232</li>
                        <li><i class="fas fa-map-marker-alt"></i> ILP Kuantan, Pahang</li>
                    </ul>
                    <ul style="margin-top: 20px;">
                        <li><a href="about_us.php">About Us</a></li>
                        <li><a href="terms-of-service.php">Terms of Service</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2025 FixSense. All rights reserved. Developed for ILP Kuantan Technical Education.</p>
            </div>
        </div>
    </footer>
    <!-- LOGIN MODAL -->
    <div class="modal-overlay" id="loginModal">
        <div class="modal">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <div class="header">
                <div class="login-icon">
                    <i class="fas fa-tools"></i>
                </div>
                <h2>Welcome Back</h2>
                <p>Sign in to your FixSense account</p>
            </div>
            <div class="form-container">
                <div class="input-group">
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" placeholder="Enter your email" required>
                    </div>
                </div>
                <div class="input-group">
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" placeholder="Enter your password" required>
                    </div>
                </div>

                <button class="login-btn">
                    <i class="fas fa-sign-in-alt"></i>
                    Sign In
                </button>

                <div class="footer">
                    <p><a href="#" onclick="switchToRegister()">Don't have an account? <strong>Create one</strong></a></p>
                    <p><a href="#" onclick="switchToForgotPassword(); return false;" class="forgot-link">Forgot your password?</a></p>
                </div>
            </div>
        </div>
    </div>
    <!-- REGISTER MODAL -->
    <div class="modal-overlay" id="registerModal">
        <div class="modal">
            <span class="close-btn" onclick="closeRegisterModal()">&times;</span>
            <div class="header">
                <div class="login-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h2>Join FixSense</h2>
                <p>Create your account and start learning</p>
            </div>
            <div class="form-container">
                <div class="input-group">
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" name="full_name" placeholder="Enter your full name" required>
                    </div>
                </div>

                <div class="input-group">
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" id="registerEmail" name="email" placeholder="Enter your email" required>
                    </div>
                    <div id="emailValidation" style="margin-top: 6px; font-size: 0.85rem; color: #e74c3c; display: none;"></div>
                </div>
                
                <!-- MATRIX NUMBER (Only for Students) -->
                <div class="input-group student-only" style="display: none;">
                    <div class="input-wrapper">
                        <i class="fas fa-id-card input-icon"></i>
                        <input type="text" name="matrix_number" placeholder="Enter your Matrix Number">
                    </div>
                </div>

                <!-- Password -->
                <div class="input-group">
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" id="registerPassword" name="password" placeholder="Create a password" required minlength="8">
                    </div>
                    <div id="passwordStrength" style="margin-top: 6px; font-size: 0.85rem; color: #e74c3c; display: none;"></div>
                </div>
                
                <!-- Confirm Password -->
                <div class="input-group">
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" id="registerConfirmPassword" name="confirm_password" placeholder="Confirm your password" required>
                    </div>
                    <div id="passwordMatch" style="margin-top: 6px; font-size: 0.85rem; color: #e74c3c; display: none;"></div>
                </div>

                <!-- ROLE SELECTION -->
                <div class="input-group role-selection">
                    <label class="role-label">I am a:</label>
                    <div class="role-options">
                        <button type="button" class="btn-role btn-selected" data-role="student">
                            <i class="fas fa-graduation-cap"></i>
                            Student
                        </button>
                        <button type="button" class="btn-role" data-role="lecturer">
                            <i class="fas fa-chalkboard-teacher"></i>
                            Lecturer
                        </button>
                    </div>
                    <input type="hidden" name="role" id="selectedRole" value="student">
                </div>

                <button class="login-btn" type="submit">
                    <i class="fas fa-user-plus"></i>
                    Create Account
                </button>

                <div class="footer">
                    <p>
                        Already have an account?
                        <a href="#" onclick="switchToLogin()">
                            <strong>Sign in here</strong>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- FORGOT PASSWORD MODAL -->
    <div class="modal-overlay" id="forgotPasswordModal">
        <div class="modal">
            <span class="close-btn" onclick="closeForgotPasswordModal()">&times;</span>
            <div class="header">
                <div class="icon">
                    <i class="fas fa-key"></i>
                </div>
                <h2>Reset Password</h2>
                <p>Enter your email to receive reset instructions</p>
            </div>
            <div class="form">
                <div class="input-group">
                    <div class="input-container">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="resetEmail" placeholder="Enter your email address" required>
                    </div>
                </div>

                <button class="login-btn" id="sendResetBtn">
                    <i class="fas fa-paper-plane"></i>
                    Send Reset Link
                </button>

                <div class="footer">
                    <p>
                        Remember your password?
                        <a href="#" onclick="switchToLogin()">
                            <strong>Back to Sign In</strong>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- PASSWORD RESET SUCCESS MODAL -->
    <div class="modal-overlay" id="resetSuccessModal">
        <div class="modal">
            <span class="close-btn" onclick="closeResetSuccessModal()">&times;</span>
            <div class="header">
                <div class="icon" style="color: #27ae60;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2>Reset Link Sent!</h2>
                <p>Check your email for password reset instructions</p>
            </div>
            <div class="form">
                <div style="text-align: center; padding: 20px; color: #666;">
                    <p>We've sent a password reset link to your email address. Please check your inbox and follow the instructions to reset your password.</p>
                    <p style="margin-top: 15px;"><strong>Note:</strong> The link will expire in 1 hour.</p>
                </div>

                <button class="login-btn" onclick="closeResetSuccessModal()">
                    <i class="fas fa-arrow-left"></i>
                    Back to Login
                </button>
            </div>
        </div>
    </div>

    </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Role Selection Setup
            const roleButtons = document.querySelectorAll('.btn-role');
            const hiddenInput = document.getElementById('selectedRole');
            const matrixField = document.querySelector('.student-only');
            
            roleButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove selection from all
                    roleButtons.forEach(btn => btn.classList.remove('btn-selected'));
            
                    // Add selection to clicked
                    this.classList.add('btn-selected');
            
                    // Update hidden input
                    const role = this.getAttribute('data-role');
                    hiddenInput.value = role;
            
                    // Show/Hide Matrix Number
                    if (role === 'student') {
                        matrixField.style.display = 'block';
                    } else {
                        matrixField.style.display = 'none';
                    }
            
                    console.log("Selected role:", role);
                });
            });
            
            // Default to Student
            document.querySelector('.btn-role[data-role="student"]').classList.add('btn-selected');
            hiddenInput.value = 'student';
            matrixField.style.display = 'block';


            // === Modal Functions ===
            function openModal() {
                document.getElementById("loginModal").style.display = "flex";
            }

            function closeModal() {
                document.getElementById("loginModal").style.display = "none";
            }

            function openRegisterModal() {
                document.getElementById("registerModal").style.display = "flex";
            }

            function closeRegisterModal() {
                document.getElementById("registerModal").style.display = "none";
            }

            // Forgot Password Modal Functions
            function openForgotPasswordModal() {
                document.getElementById("forgotPasswordModal").style.display = "flex";
            }

            function closeForgotPasswordModal() {
                document.getElementById("forgotPasswordModal").style.display = "none";
            }

            function openResetSuccessModal() {
                document.getElementById("resetSuccessModal").style.display = "flex";
            }

            function closeResetSuccessModal() {
                document.getElementById("resetSuccessModal").style.display = "none";
            }

            // Switch between Login & Register
            function switchToLogin() {
                closeRegisterModal();
                closeForgotPasswordModal();
                closeResetSuccessModal();
                openModal();
            }

            function switchToRegister() {
                closeModal();
                closeForgotPasswordModal();
                closeResetSuccessModal();
                openRegisterModal();
            }

            function switchToForgotPassword() {
                closeModal();
                closeRegisterModal();
                openForgotPasswordModal();
            }
            // Attach modal to navbar buttons
            const loginBtn = document.querySelector('.auth-buttons .btn');
            if (loginBtn) {
                loginBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    openModal();
                });
            }

            const registerBtn = document.querySelector('.auth-buttons .btn.btn-secondary');
            if (registerBtn) {
                registerBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    openRegisterModal();
                });
            }

            // Attach close buttons
            const closeLoginBtn = document.querySelector('#loginModal .close-btn');
            if (closeLoginBtn) {
                closeLoginBtn.addEventListener('click', closeModal);
            }

            const closeRegisterBtn = document.querySelector('#registerModal .close-btn');
            if (closeRegisterBtn) {
                closeRegisterBtn.addEventListener('click', closeRegisterModal);
            }

            // Forgot Password Modal Event Listeners
            const closeForgotBtn = document.querySelector('#forgotPasswordModal .close-btn');
            if (closeForgotBtn) {
                closeForgotBtn.addEventListener('click', closeForgotPasswordModal);
            }

            const closeResetSuccessBtn = document.querySelector('#resetSuccessModal .close-btn');
            if (closeResetSuccessBtn) {
                closeResetSuccessBtn.addEventListener('click', closeResetSuccessModal);
            }

            // Send Reset Email Button
            const sendResetBtn = document.getElementById('sendResetBtn');
            if (sendResetBtn) {
                sendResetBtn.addEventListener('click', handlePasswordReset);
            }

            // Forgot Password Link
            const forgotLink = document.querySelector('.forgot-link');
            if (forgotLink) {
                forgotLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    switchToForgotPassword();
                });
            }

            // === Login Modal Links ===
            const createAccountLink = document.querySelector('#loginModal .footer a');
            if (createAccountLink) {
                createAccountLink.addEventListener('click', switchToRegister);
            }

            const loginHereLink = document.querySelector('#registerModal .footer a');
            if (loginHereLink) {
                loginHereLink.addEventListener('click', switchToLogin);
            }
            const startSimBtn = document.getElementById('startSimulationBtn');
            if (startSimBtn) {
                startSimBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    alert("Please log in to access simulations.");
                    openModal();
                });
            }

            const simulationsLink = document.getElementById('simulationsLink');
            if (simulationsLink) {
                simulationsLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    alert("Please log in to access simulations.");
                    openModal();
                });
            }
            
            const aiChatbotLink = document.getElementById('ai-chatbot-link');
            if (aiChatbotLink) {
                aiChatbotLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    alert("Please log in to access AI chatbot.");
                    openModal();
                });
            }

            // === Mobile Navigation Toggle ===
            const mobileToggle = document.querySelector('.mobile-toggle');
            const navLinks = document.querySelector('.nav-links');
            const mobileClose = document.querySelector('.mobile-close span');
            const mobileLogoutBtn = document.querySelector('#mobileLogoutBtn');
            // Note: body variable declared later in dark mode section

            function closeMobileMenu() {
                navLinks.classList.remove('active');
                document.body.style.overflow = '';
            }

            function openMobileMenu() {
                navLinks.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            // Make closeMobileMenu available globally for mobile auth buttons
            window.closeMobileMenu = closeMobileMenu;

            mobileToggle.addEventListener('click', function() {
                if (navLinks.classList.contains('active')) {
                    closeMobileMenu();
                } else {
                    openMobileMenu();
                }
            });

            // Close button in mobile menu
            if (mobileClose) {
                mobileClose.addEventListener('click', closeMobileMenu);
            }

            // Mobile logout button
            if (mobileLogoutBtn) {
                mobileLogoutBtn.addEventListener('click', function() {
                    closeMobileMenu();
                    // Trigger the same logout function as desktop
                    if (window.handleLogout) {
                        window.handleLogout();
                    } else {
                        window.location.href = 'logout.php';
                    }
                });
            }

            // Mobile auth buttons (Login/Register)
            const mobileLoginBtn = document.getElementById('mobileLoginBtn');
            const mobileRegisterBtn = document.getElementById('mobileRegisterBtn');

            if (mobileLoginBtn) {
                console.log('Mobile login button found and listener attached');
                mobileLoginBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log('Mobile login button clicked');
                    closeMobileMenu();
                    setTimeout(() => {
                        console.log('Opening login modal');
                        openModal();
                    }, 300); // Small delay to allow menu to close
                });
            } else {
                console.log('Mobile login button not found');
            }

            if (mobileRegisterBtn) {
                console.log('Mobile register button found and listener attached');
                mobileRegisterBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log('Mobile register button clicked');
                    closeMobileMenu();
                    setTimeout(() => {
                        console.log('Opening register modal');
                        openRegisterModal();
                    }, 300); // Small delay to allow menu to close
                });
            } else {
                console.log('Mobile register button not found');
            }

            // Close mobile menu when clicking a link
            document.querySelectorAll('.nav-links a').forEach(link => {
                link.addEventListener('click', closeMobileMenu);
            });

            // Close mobile menu when clicking outside
            document.addEventListener('click', function(e) {
                if (navLinks.classList.contains('active') &&
                    !navLinks.contains(e.target) &&
                    !mobileToggle.contains(e.target)) {
                    closeMobileMenu();
                }
            });

            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });

            // === API Configuration ===
            const API_BASE_URL = window.location.origin;

            // === Login Function ===
            async function handleLogin(event) {
                event.preventDefault();

                const email = document.querySelector('#loginModal input[type="email"]').value;
                const password = document.querySelector('#loginModal input[type="password"]').value;

                try {
                    const response = await fetch(`${API_BASE_URL}/login.php`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                        },
                        credentials: 'include', // Important for Sanctum
                        body: JSON.stringify({
                            email: email,
                            password: password
                        })
                    });

                    const data = await response.json();

                    if (response.ok) {
                        console.log('Login successful:', data);
                        closeModal();
                        alert('Login successful!');
                        window.location.href = data.redirect;
                    } else {
                        alert(data.message || 'Login failed');
                    }
                } catch (error) {
                    console.error('Login error:', error);
                    alert('An error occurred during login');
                }
            }

            // === Register Function ===
            async function handleRegister(event) {
                event.preventDefault();
            
                const fullName = document.querySelector('#registerModal input[name="full_name"]').value.trim();
                const email = document.getElementById('registerEmail').value.trim();
                const matrixNumber = document.querySelector('#registerModal input[name="matrix_number"]').value.trim();
                const password = document.querySelector('#registerModal input[name="password"]').value;
                const confirmPassword = document.querySelector('#registerModal input[name="confirm_password"]').value;
                const role = document.getElementById('selectedRole').value;
            
                // Validate email
                const emailError = validateEmail(email);
                if (emailError) {
                    alert('Email Error:\n' + emailError);
                    return;
                }
            
                // Validate password match
                if (password !== confirmPassword) {
                    alert('Passwords do not match.');
                    return;
                }
            
                // Validate matrix number for students
                if (role === 'student' && !matrixNumber) {
                    alert('Please enter your matrix number.');
                    return;
                }
            
                try {
                    const response = await fetch(`${API_BASE_URL}/register.php`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            full_name: fullName,
                            email: email,
                            password: password,
                            password_confirmation: confirmPassword,
                            role: role,
                            matrix_number: matrixNumber
                        })
                    });
            
                    const data = await response.json();
                    if (response.ok) {
                        console.log('Registration successful:', data);
                        closeRegisterModal();
                        alert('Registration successful! Please login.');
                        openModal();
                    } else {
                        // Server may return "Email already exists"
                        alert(data.message || 'Registration failed');
                    }
                } catch (error) {
                    console.error('Registration error:', error);
                    alert('An error occurred during registration');
                }
            }
            
            // Email validation rules
            function validateEmail(email) {
                // Must not be empty
                if (!email) return 'Email is required';
                
                // Must contain exactly one '@'
                const atCount = (email.match(/@/g) || []).length;
                if (atCount !== 1) return 'Email must contain exactly one "@" symbol';
                
                // Must have a domain part after '@'
                const parts = email.split('@');
                if (parts.length !== 2 || !parts[1]) return 'Invalid email format';
                
                // Must end with a valid TLD (e.g., .com, .edu, .org, .net, .my, etc.)
                const validTlds = /\.(com|edu|org|net|gov|mil|co\.uk|ac\.uk|de|fr|jp|my|sg|jtm)$/i;
                if (!validTlds.test(email)) return 'Email must end with a valid domain (e.g., .com, .edu, .org, .my)';
                
                // Basic format check (optional extra)
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) return 'Invalid email format';
                
                return null; // Valid
            }
            
            // Real-time email validation
            document.getElementById('registerEmail').addEventListener('input', function() {
                const email = this.value.trim();
                const feedback = document.getElementById('emailValidation');
                
                const error = validateEmail(email);
                if (error) {
                    feedback.textContent = '⚠️ ' + error;
                    feedback.style.display = 'block';
                    feedback.style.color = '#e74c3c';
                } else {
                    feedback.textContent = '✓ Valid email';
                    feedback.style.display = 'block';
                    feedback.style.color = '#27ae60';
                }
            });
            
            // Password validation rules
            function validatePassword(password) {
                const errors = [];
                if (password.length < 8) errors.push("at least 8 characters");
                if (!/[A-Z]/.test(password)) errors.push("an uppercase letter");
                if (!/[a-z]/.test(password)) errors.push("a lowercase letter");
                if (!/[0-9]/.test(password)) errors.push("a number");
                if (!/[^A-Za-z0-9]/.test(password)) errors.push("a special character");
                return errors;
            }
            
            // Real-time password validation
            document.getElementById('registerPassword').addEventListener('input', function() {
                const password = this.value;
                const strengthEl = document.getElementById('passwordStrength');
                
                if (!password) {
                    strengthEl.style.display = 'none';
                    return;
                }
            
                const errors = validatePassword(password);
                if (errors.length === 0) {
                    strengthEl.textContent = '✓ Password is strong';
                    strengthEl.style.color = '#27ae60';
                    strengthEl.style.display = 'block';
                } else {
                    strengthEl.innerHTML = '⚠️ Password must contain: ' + errors.join(', ');
                    strengthEl.style.color = '#e74c3c';
                    strengthEl.style.display = 'block';
                }
            });
            
            // Real-time confirm password match
            document.getElementById('registerConfirmPassword').addEventListener('input', function() {
                const password = document.getElementById('registerPassword').value;
                const confirmPassword = this.value;
                const matchEl = document.getElementById('passwordMatch');
                
                if (!confirmPassword) {
                    matchEl.style.display = 'none';
                    return;
                }
            
                if (password !== confirmPassword) {
                    matchEl.textContent = '✗ Passwords do not match';
                    matchEl.style.color = '#e74c3c';
                    matchEl.style.display = 'block';
                } else {
                    matchEl.textContent = '✓ Passwords match';
                    matchEl.style.color = '#27ae60';
                    matchEl.style.display = 'block';
                }
            });

            // === Password Reset Function ===
            async function handlePasswordReset(event) {
                event.preventDefault();

                const email = document.getElementById('resetEmail').value;
                const sendResetBtn = document.getElementById('sendResetBtn');

                if (!email) {
                    alert('Please enter your email address');
                    return;
                }

                // Disable button and show loading
                sendResetBtn.disabled = true;
                sendResetBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';

                try {
                    const response = await fetch('reset-password.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            email: email
                        })
                    });

                    const data = await response.json();

                    if (response.ok) {
                        console.log('Reset email sent:', data);
                        closeForgotPasswordModal();
                        openResetSuccessModal();
                        // Clear the email field
                        document.getElementById('resetEmail').value = '';
                    } else {
                        alert(data.message || 'Failed to send reset email');
                    }
                } catch (error) {
                    console.error('Reset password error:', error);
                    alert('An error occurred while sending reset email');
                } finally {
                    // Re-enable button
                    sendResetBtn.disabled = false;
                    sendResetBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Reset Link';
                }
            }

            // === Logout Function ===
            async function handleLogout() {
                try {
                    const response = await fetch('logout.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        }
                    });
                    if (response.ok) {
                        // Clear session on client side
                        document.getElementById('greeting').remove();
                        document.getElementById('logoutBtn').remove();
                        alert('You have been logged out.');
                        window.location.reload(); // Refresh to update UI
                    }
                } catch (error) {
                    console.error('Logout error:', error);
                    alert('An error occurred during logout');
                }
            }

            // === Attach Form Submissions ===
            const loginForm = document.querySelector('#loginModal .login-btn');
            if (loginForm) {
                loginForm.addEventListener('click', handleLogin);
            }

            const registerForm = document.querySelector('#registerModal .login-btn');
            if (registerForm) {
                registerForm.addEventListener('click', handleRegister);
            }

            const logoutBtn = document.getElementById('logoutBtn');
            if (logoutBtn) {
                logoutBtn.addEventListener('click', handleLogout);
            }

            // Check saved preference (default to light mode)
            const isDarkMode = localStorage.getItem('darkMode') === 'true';

        });
        // Welcome and scroll animations
        document.addEventListener('DOMContentLoaded', function() {
            // Scroll animation function
            function animateOnScroll() {
                const elements = document.querySelectorAll('.scroll-animate');

                elements.forEach(element => {
                    const elementTop = element.getBoundingClientRect().top;
                    const elementVisible = 150;

                    if (elementTop < window.innerHeight - elementVisible) {
                        element.classList.add('animated');
                    }
                });
            }

            // Initial check
            animateOnScroll();

            // Check on scroll
            window.addEventListener('scroll', animateOnScroll);

            // Check when reaching bottom
            window.addEventListener('scroll', function() {
                if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 100) {
                    // Trigger bottom reached animation
                    const bottomElements = document.querySelectorAll('.footer-column, .footer-bottom');
                    bottomElements.forEach((el, index) => {
                        setTimeout(() => {
                            el.classList.add('animated');
                        }, index * 200);
                    });
                }
            });
        });
        document.addEventListener('DOMContentLoaded', () => {
          const header = document.querySelector('header');
          const overlaySelectorList = ['#loginModal', '#registerModal', '#forgotPasswordModal', '#resetSuccessModal'];
          const headerOffset = header ? header.getBoundingClientRect().height : 80;
        
          // Set CSS variable globally so CSS can use it
          document.documentElement.style.setProperty('--header-offset', `${headerOffset}px`);
        
          // Utility open/close functions you should call instead of directly manipulating .style.display
          function openModalById(id) {
            const overlay = document.querySelector(id);
            if (!overlay) return;
            overlay.style.display = 'flex';
            overlay.scrollTop = 0;               // reset overlay scroll
            // Lock page scroll
            document.body.style.overflow = 'hidden';
            // If modal center would still be too high on very small screens, we added padding-top in css
          }
        
          function closeModalById(id) {
            const overlay = document.querySelector(id);
            if (!overlay) return;
            overlay.style.display = 'none';
            // Restore page scroll only if no other modal open
            const anyOpen = overlaySelectorList.some(sel => {
              const el = document.querySelector(sel);
              return el && el.style.display === 'flex';
            });
            if (!anyOpen) document.body.style.overflow = '';
          }
        
          // Expose globally if needed by inline onclick attributes
          window.openModalById = openModalById;
          window.closeModalById = closeModalById;
        
          // Example: convert your existing openRegisterModal / closeRegisterModal to use these:
          window.openRegisterModal = () => openModalById('#registerModal');
          window.closeRegisterModal = () => closeModalById('#registerModal');
          window.openModal = () => openModalById('#loginModal');
          window.closeModal = () => closeModalById('#loginModal');
          window.openForgotPasswordModal = () => openModalById('#forgotPasswordModal');
          window.closeForgotPasswordModal = () => closeModalById('#forgotPasswordModal');
          window.openResetSuccessModal = () => openModalById('#resetSuccessModal');
          window.closeResetSuccessModal = () => closeModalById('#resetSuccessModal');
        
          // Close modal when clicking overlay (but not when clicking inside modal)
          overlaySelectorList.forEach(sel => {
            const overlay = document.querySelector(sel);
            if (!overlay) return;
            overlay.addEventListener('click', (e) => {
              if (e.target === overlay) {
                closeModalById(sel);
              }
            });
          });
        
          // Keep CSS var up-to-date if header changes size (responsive)
          window.addEventListener('resize', () => {
            const newHeaderH = header ? header.getBoundingClientRect().height : 80;
            document.documentElement.style.setProperty('--header-offset', `${newHeaderH}px`);
          });
        });

    </script>
    <!-- Mobile Optimization -->
    <script src="js/mobile-optimization.js"></script>
</body>

</html>