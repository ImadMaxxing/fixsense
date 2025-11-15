<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'lecturer') {
    header("Location: project.php");
    exit();
}

// Function to generate sidebar with active page
function generateSidebar($activePage, $currentUser = null) {
    $menuItems = [
        'lecturer.php' => ['icon' => 'fas fa-home', 'title' => 'Dashboard'],
        'manageScenario.php' => ['icon' => 'fas fa-car', 'title' => 'Manage Automotive Scenarios'],
        'createScenario.php' => ['icon' => 'fas fa-plus-circle', 'title' => 'Create New Scenario'],
        'manageExtraNotes.php' => ['icon' => 'fas fa-book', 'title' => 'Manage Extra Notes'],
        'studentPerformance.php' => ['icon' => 'fas fa-chart-bar', 'title' => 'Student Performance Tracking'],
        'profileLecturer.php' => ['icon' => 'fas fa-user-cog', 'title' => 'Profile'],
        'logout.php' => ['icon' => 'fas fa-sign-out-alt', 'title' => 'Logout']
    ];

    // Sidebar start
    $html = '<div class="sidebar">
        <div class="logo">
            <i class="fas fa-tools"></i>
            <span>FixSense</span>
        </div>';

    // Profile avatar section
    if ($currentUser) {
        $avatarPath = ($currentUser['avatar'] && $currentUser['avatar'] !== 'default.png')
            ? 'uploads/' . htmlspecialchars($currentUser['avatar'])
            : null;
        $initial = strtoupper(substr($currentUser['full_name'], 0, 1));

        $html .= '<div class="sidebar-profile" style="text-align:center; margin:20px 0;">
            <div style="width:80px; height:80px; margin:0 auto; border-radius:50%; overflow:hidden; box-shadow:0 0 8px rgba(0,0,0,0.1);">';
        if ($avatarPath) {
            $html .= "<img src=\"$avatarPath\" alt=\"Avatar\" style=\"width:100%; height:100%; object-fit:cover;\">";
        } else {
            $html .= "<div style=\"width:100%; height:100%; background:#1a56db; color:white; display:flex; align-items:center; justify-content:center; font-size:2rem; font-weight:bold;\">$initial</div>";
        }
        $html .= '</div>
            <p style="margin-top:10px; font-weight:600; color:#1a56db;">' . htmlspecialchars($currentUser['full_name']) . '</p>
            <p style="font-size:0.85rem; color:#718096;">' . ucfirst($currentUser['role']) . '</p>
        </div>';
    }

    // Navigation menu
    $html .= '<ul class="nav-menu">';
    foreach ($menuItems as $page => $item) {
        $activeClass = ($activePage === $page) ? 'active' : '';
        $html .= "<li class=\"nav-item\">
            <a href=\"{$page}\" class=\"nav-link {$activeClass}\">
                <i class=\"{$item['icon']}\"></i> {$item['title']}
            </a>
        </li>";
    }
    $html .= '</ul></div>';

    return $html;
}



$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);

// Fetch current user
$stmt = $pdo->prepare("SELECT id, full_name, email, avatar, role FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$currentUser = $stmt->fetch();

if (!$currentUser) {
    session_destroy();
    header("Location: project.php");
    exit();
}

// Get user initials for avatar
$fullName = htmlspecialchars($currentUser['full_name']);
$initials = strtoupper(substr($currentUser['full_name'], 0, 1));

// Initialize messages
$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'update_profile') {
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if (!$fullName || !$email) {
            $error = 'Full name and email are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email format.';
        } else {
            // Check if email is already taken by another user
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $currentUser['id']]);
            if ($stmt->fetch()) {
                $error = 'This email is already in use.';
            } else {
                $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
                $stmt->execute([$fullName, $email, $currentUser['id']]);
                // Update session
                $_SESSION['full_name'] = $fullName;
                $_SESSION['email'] = $email;
                $currentUser['full_name'] = $fullName;
                $currentUser['email'] = $email;
                $message = 'Profile updated successfully!';
            }
        }
    }

    if (isset($_POST['action']) && $_POST['action'] === 'upload_avatar') {
        if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            $error = 'Failed to upload file.';
        } else {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $fileType = $_FILES['avatar']['type'];
            $fileName = $_FILES['avatar']['name'];
            $tmpName = $_FILES['avatar']['tmp_name'];

            if (!in_array($fileType, $allowedTypes)) {
                $error = 'Only JPG, PNG, and GIF files are allowed.';
            } else {
                // Generate unique filename
                $extension = pathinfo($fileName, PATHINFO_EXTENSION);
                $newFileName = 'user_' . $currentUser['id'] . '_' . time() . '.' . $extension;
                $uploadPath = 'uploads/' . $newFileName;

                if (move_uploaded_file($tmpName, $uploadPath)) {
                    // Delete old avatar if not default
                    if ($currentUser['avatar'] !== 'default.png') {
                        $oldAvatarPath = 'uploads/' . $currentUser['avatar'];
                        if (file_exists($oldAvatarPath) && is_file($oldAvatarPath)) {
                            unlink($oldAvatarPath);
                        }
                    }

                    // Update database
                    $stmt = $pdo->prepare("UPDATE users SET avatar = ? WHERE id = ?");
                    $stmt->execute([$newFileName, $currentUser['id']]);
                    $currentUser['avatar'] = $newFileName;
                    $message = 'Profile picture updated successfully!';
                } else {
                    $error = 'Failed to save uploaded file.';
                }
            }
        }
    }

    if (isset($_POST['action']) && $_POST['action'] === 'remove_avatar') {
        if ($currentUser['avatar'] !== 'default.png') {
            $oldAvatarPath = 'uploads/' . $currentUser['avatar'];
            if (file_exists($oldAvatarPath) && is_file($oldAvatarPath)) { // Check if it's a file
                unlink($oldAvatarPath);
            }
            $stmt = $pdo->prepare("UPDATE users SET avatar = 'default.png' WHERE id = ?");
            $stmt->execute([$currentUser['id']]);
            $currentUser['avatar'] = 'default.png';
            $message = 'Avatar removed successfully.';
        }
    }

    if (isset($_POST['action']) && $_POST['action'] === 'change_password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (!$currentPassword || !$newPassword || !$confirmPassword) {
            $error = 'All password fields are required.';
        } elseif ($newPassword !== $confirmPassword) {
            $error = 'New passwords do not match.';
        } elseif (strlen($newPassword) < 6) {
            $error = 'Password must be at least 6 characters.';
        } else {
            // Verify current password
            $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$currentUser['id']]);
            $hashedPassword = $stmt->fetchColumn();

            if (!password_verify($currentPassword, $hashedPassword)) {
                $error = 'Current password is incorrect.';
            } else {
                $newHashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$newHashedPassword, $currentUser['id']]);
                $message = 'Password changed successfully!';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturer Profile - FixSense</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/lecturer-sidebar.css?v=<?= time() ?>">
    <link rel="shortcut icon" href="FixSenseIcons.ico" type="image/x-icon">
    <style>
        /* Gunakan warna dari project.html */
        :root {
            --primary-color: #1a56db;
            --secondary-color: #ff6b35;
            --dark-color: #2d3748;
            --light-color: #f7fafc;
            --gray-color: #e2e8f0;
            --dark-gray: #718096;
            --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --card-hover-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        /* Smooth transition */
        body {
            transition: background-color 0.3s, color 0.3s;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f1f5f9;
            color: var(--dark-color);
            line-height: 1.6;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Main Content */
        main {
            padding: 40px 0;
        }

        .page-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .page-title {
            font-size: 2.2rem;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .page-subtitle {
            color: var(--dark-gray);
            font-size: 1.1rem;
            max-width: 700px;
            margin: 0 auto;
        }

        /* Profile Section */
        /* === CENTERED PROFILE SECTION === */
        .profile-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: white;
            border-radius: 10px;
            padding: 40px 30px;
            box-shadow: var(--card-shadow);
            margin-bottom: 40px;
            text-align: center;
            max-width: 600px;
            /* Optional: limit width for large screens */
            margin: 40px auto;
            /* Center on page */
        }

        .profile-avatar-container {
            margin-bottom: 20px;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: bold;
            margin: 0 auto;
            /* Center avatar within container */
        }

        .current-avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .profile-avatar-upload input[type="file"] {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        .profile-avatar-upload button {
            font-size: 0.9rem;
            padding: 8px 16px;
        }

        .profile-name {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 10px;
        }

        .profile-email,
        .profile-role,
        .profile-institution {
            color: var(--dark-gray);
            margin-bottom: 5px;
            font-size: 0.95rem;
        }

        .profile-role {
            font-weight: 500;
            color: var(--primary-color);
        }

        /* Profile Form */
        .profile-form {
            background: white;
            border-radius: 10px;
            padding: 40px 30px;
            box-shadow: var(--card-shadow);
            margin-bottom: 40px;
        }

        .form-title {
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-bottom: 25px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-color);
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--gray-color);
            border-radius: 4px;
            font-size: 1rem;
            background-color: #f8fafc;
            /* Latar belakang input disabled */
        }

        /* Input disabled */
        .form-group input:disabled,
        .form-group select:disabled {
            background-color: #f1f5f9;
            color: var(--dark-gray);
            cursor: not-allowed;
        }

        .form-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: var(--primary-color);
            color: white;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover {
            background-color: #1648b5;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary {
            background-color: var(--secondary-color);
        }

        .btn-secondary:hover {
            background-color: #e55a2b;
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
        }

        .btn-outline:hover {
            background-color: rgba(26, 86, 219, 0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-title {
                font-size: 1.8rem;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="lecturer-layout">
        <?= generateSidebar('profileLecturer.php') ?>
        
        <div class="main-content">
            <div class="content-header">
                <h1 class="page-title">Lecturer Profile</h1>
                <div class="user-actions">
                    <div class="user-avatar">
                        <?php if (!empty($currentUser['avatar']) && $currentUser['avatar'] !== 'default.png'): ?>
                            <img src="uploads/<?= htmlspecialchars($currentUser['avatar']) ?>" 
                                 alt="User Avatar"
                                 style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; transition: transform 0.3s ease;">
                        <?php else: ?>
                            <div class="avatar-placeholder" 
                                 style="width: 40px; height: 40px; border-radius: 50%; background-color: var(--primary-color); color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1rem; transition: transform 0.3s ease;">
                                 <?= strtoupper(substr($currentUser['full_name'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <span class="user-name"><?= htmlspecialchars($currentUser['full_name']) ?></span>
                </div>
            </div>
            <div class="content-body">
            <?php if ($message): ?>
                <div style="background: #d1fae5; color: #065f46; padding: 10px; border-radius: 6px; margin-bottom: 20px; text-align: center;">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div style="background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 6px; margin-bottom: 20px; text-align: center;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <div class="profile-section">
                <div class="profile-avatar-container">
                    <div class="profile-avatar">
                        <?php if ($currentUser['avatar'] !== 'default.png'): ?>
                            <img src="uploads/<?= htmlspecialchars($currentUser['avatar']) ?>"
                                alt="User Avatar"
                                style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                        <?php else: ?>
                            <?= strtoupper(substr($currentUser['full_name'], 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                </div>
                <h2 class="profile-name"><?= htmlspecialchars($currentUser['full_name']) ?></h2>
                <p class="profile-email"><?= htmlspecialchars($currentUser['email']) ?></p>
                <p class="profile-role"><?= ucfirst($currentUser['role']) ?></p>
                <p class="profile-institution">Institute Latihan Perindustrian (ILP) Kuantan</p>

                <!-- Profile Picture Upload -->
                <div class="profile-avatar-upload" style="margin-top: 20px; text-align: center;">
                    <h3>Profile Picture</h3>
                    <form id="avatarUploadForm" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="upload_avatar">
                        <div style="display: flex; justify-content: center; align-items: center; gap: 20px; margin-bottom: 15px;">
                            <div>
                                <input type="file" name="avatar" accept="image/*" style="margin-bottom: 10px;" required>
                                <button type="submit" class="btn" style="padding: 8px 16px; font-size: 0.9rem;">Upload New Photo</button>
                            </div>
                        </div>
                    </form>
                    <?php if ($currentUser['avatar'] !== 'default.png'): ?>
                        <form method="POST" style="text-align: center; margin-top: 10px;">
                            <input type="hidden" name="action" value="remove_avatar">
                            <button type="submit" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.85rem;">Remove Avatar</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Profile Edit Form -->
            <div class="profile-form">
                <h2 class="form-title">Edit Profile Information</h2>
                <form id="profileUpdateForm" method="POST">
                    <input type="hidden" name="action" value="update_profile">
                    <div class="form-group">
                        <label for="fullName">Full Name</label>
                        <input type="text" id="fullName" name="full_name" value="<?= htmlspecialchars($currentUser['full_name']) ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($currentUser['email']) ?>" disabled>
                        <div id="emailValidation" style="margin-top: 6px; font-size: 0.85rem; color: #e74c3c; display: none;"></div>
                    </div>

                    <div class="form-group">
                        <label for="institution">Institution</label>
                        <input type="text" id="institution" value="Institute Latihan Perindustrian (ILP) Kuantan" disabled>
                    </div>

                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" disabled>
                            <option value="student" <?= $currentUser['role'] === 'student' ? 'selected' : '' ?>>Student</option>
                            <option value="lecturer" <?= $currentUser['role'] === 'lecturer' ? 'selected' : '' ?>>Lecturer</option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" id="editProfileBtn">Edit Profile</button>
                        <button type="submit" class="btn" style="display: none;" id="saveProfileBtn">Save Changes</button>
                        <button type="button" class="btn btn-secondary" style="display: none;" id="cancelEditBtn">Cancel</button>
                    </div>
                </form>
            </div>

            <!-- Change Password Section -->
            <div class="profile-form">
                <h2 class="form-title">Change Password</h2>
                <form id="changePasswordForm" method="POST">
                    <input type="hidden" name="action" value="change_password">
                    <div class="form-group">
                        <label for="currentPassword">Current Password</label>
                        <input type="password" id="currentPassword" name="current_password" placeholder="Enter current password" disabled>
                    </div>
            
                    <div class="form-group">
                        <label for="newPassword">New Password</label>
                        <input type="password" id="newPassword" name="new_password" placeholder="Enter new password" disabled>
                        <div id="passwordStrength" style="margin-top: 6px; font-size: 0.85rem; color: #e74c3c; display: none;"></div>
                    </div>
            
                    <div class="form-group">
                        <label for="confirmPassword">Confirm New Password</label>
                        <input type="password" id="confirmPassword" name="confirm_password" placeholder="Confirm new password" disabled>
                        <div id="passwordMatch" style="margin-top: 6px; font-size: 0.85rem; color: #e74c3c; display: none;"></div>
                    </div>
            
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" id="editPasswordBtn">Change Password</button>
                        <button type="submit" class="btn" style="display: none;" id="savePasswordBtn">Save Password</button>
                        <button type="button" class="btn btn-secondary" style="display: none;" id="cancelPasswordBtn">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile navigation toggle
            const mobileToggle = document.querySelector('.mobile-toggle');
            const navLinks = document.querySelector('.nav-links');
            
            mobileToggle?.addEventListener('click', () => {
                navLinks.classList.toggle('active');
            });
            
            // Profile edit functionality
            const editProfileBtn = document.getElementById('editProfileBtn');
            const saveProfileBtn = document.getElementById('saveProfileBtn');
            const cancelProfileBtn = document.getElementById('cancelEditBtn');
            const profileInputs = [
                document.getElementById('fullName'),
                document.getElementById('email'),
            ];
        
            editProfileBtn?.addEventListener('click', () => {
                profileInputs.forEach(input => {
                    input.disabled = false;
                    input.style.backgroundColor = '#ffffff';
                });
                saveProfileBtn.style.display = 'inline-block';
                cancelProfileBtn.style.display = 'inline-block';
                editProfileBtn.style.display = 'none';
            });
        
            cancelProfileBtn?.addEventListener('click', () => {
                document.getElementById('emailValidation').style.display = 'none';
                profileInputs[0].value = '<?= addslashes($currentUser['full_name']) ?>';
                profileInputs[1].value = '<?= addslashes($currentUser['email']) ?>';
                profileInputs.forEach(input => {
                    if (input) {
                        input.disabled = true;
                        input.style.backgroundColor = '#f1f5f9';
                    }
                });
                saveProfileBtn.style.display = 'none';
                cancelProfileBtn.style.display = 'none';
                editProfileBtn.style.display = 'inline-block';
            });
        
            // ============ PASSWORD VALIDATION ============
            function validatePassword(password) {
                const errors = [];
                if (password.length < 8) errors.push("at least 8 characters");
                if (!/[A-Z]/.test(password)) errors.push("an uppercase letter");
                if (!/[a-z]/.test(password)) errors.push("a lowercase letter");
                if (!/[0-9]/.test(password)) errors.push("a number");
                if (!/[^A-Za-z0-9]/.test(password)) errors.push("a special character");
                return errors;
            }
        
            // Real-time password strength
            document.getElementById('newPassword')?.addEventListener('input', function() {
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
        
            // Real-time password match
            document.getElementById('confirmPassword')?.addEventListener('input', function() {
                const password = document.getElementById('newPassword').value;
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
        
            // Password edit functionality
            const editPasswordBtn = document.getElementById('editPasswordBtn');
            const savePasswordBtn = document.getElementById('savePasswordBtn');
            const cancelPasswordBtn = document.getElementById('cancelPasswordBtn');
            const passwordInputs = [
                document.getElementById('currentPassword'),
                document.getElementById('newPassword'),
                document.getElementById('confirmPassword')
            ];
        
            editPasswordBtn?.addEventListener('click', () => {
                passwordInputs.forEach(input => {
                    input.disabled = false;
                    input.style.backgroundColor = '#ffffff';
                });
                savePasswordBtn.style.display = 'inline-block';
                cancelPasswordBtn.style.display = 'inline-block';
                editPasswordBtn.style.display = 'none';
            });
        
            cancelPasswordBtn?.addEventListener('click', () => {
                passwordInputs.forEach(input => {
                    input.value = '';
                    input.disabled = true;
                    input.style.backgroundColor = '#f1f5f9';
                });
                document.getElementById('passwordStrength').style.display = 'none';
                document.getElementById('passwordMatch').style.display = 'none';
                savePasswordBtn.style.display = 'none';
                cancelPasswordBtn.style.display = 'none';
                editPasswordBtn.style.display = 'inline-block';
            });
        
            // Validate on form submit
            document.getElementById('changePasswordForm')?.addEventListener('submit', function(e) {
                const currentPassword = document.getElementById('currentPassword').value;
                const newPassword = document.getElementById('newPassword').value;
                const confirmPassword = document.getElementById('confirmPassword').value;
        
                if (!currentPassword || !newPassword || !confirmPassword) {
                    alert('All password fields are required.');
                    e.preventDefault();
                    return;
                }
        
                if (newPassword !== confirmPassword) {
                    alert('New passwords do not match.');
                    e.preventDefault();
                    return;
                }
        
                const passwordErrors = validatePassword(newPassword);
                if (passwordErrors.length > 0) {
                    alert('Password requirements not met:\n• ' + passwordErrors.join('\n• '));
                    e.preventDefault();
                    return;
                }
            });
        
            // Email validation function
                function validateEmail(email) {
                    if (!email) return 'Email is required';
                    const atCount = (email.match(/@/g) || []).length;
                    if (atCount !== 1) return 'Email must contain exactly one "@" symbol';
                    const validTlds = /\.(com|edu|org|net|gov|mil|co\.uk|ac\.uk|de|fr|jp|my|sg|jtm)$/i;
                    if (!validTlds.test(email)) return 'Email must end with a valid domain (e.g., .com, .edu, .my)';
                    return null;
                }
                
                // Real-time email validation
                document.getElementById('email')?.addEventListener('input', function() {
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
        
            // Validate on profile save
            document.getElementById('profileUpdateForm')?.addEventListener('submit', function(e) {
                const email = document.getElementById('email').value.trim();
                const emailError = validateEmail(email);
                if (emailError) {
                    alert('Email Error:\n' + emailError);
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>