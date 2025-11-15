<?php
session_start();
 if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'lecturer') {
    header("Location: project.php");
    exit();
}

// Fetch current lecturer info


$currentUserId = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT id, full_name, email, avatar FROM users WHERE id = ?");
$stmt->execute([$currentUserId]);
$currentUser = $stmt->fetch();

$fullName = htmlspecialchars($_SESSION['full_name']);
$initials = strtoupper(substr($fullName, 0, 1) . (strpos($fullName, ' ') ? substr($fullName, strpos($fullName, ' ') + 1, 1) : ''));

// Function to generate sidebar with active page
function generateSidebar($activePage) {
    $menuItems = [
        'lecturer.php' => ['icon' => 'fas fa-home', 'title' => 'Dashboard'],
        'manageScenario.php' => ['icon' => 'fas fa-car', 'title' => 'Manage Automotive Scenarios'],
        'createScenario.php' => ['icon' => 'fas fa-plus-circle', 'title' => 'Create New Scenario'],
        'manageExtraNotes.php' => ['icon' => 'fas fa-book', 'title' => 'Manage Extra Notes'],
        'studentPerformance.php' => ['icon' => 'fas fa-chart-bar', 'title' => 'Student Performance Tracking'],
        'profileLecturer.php' => ['icon' => 'fas fa-user-cog', 'title' => 'Profile'],
        'logout.php' => ['icon' => 'fas fa-sign-out-alt', 'title' => 'Logout']
    ];
    
    $html = '<div class="sidebar">
        <div class="logo">
            <i class="fas fa-tools"></i>
            <span>FixSense</span>
        </div>
        <ul class="nav-menu">';
    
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



$search = trim($_GET['search'] ?? '');
$selectedStudentId = $_GET['student_id'] ?? null;

if ($selectedStudentId) {
    $stmt = $pdo->prepare("
        SELECT u.id as student_id, u.full_name AS student_name,
               s.title AS scenario_title, p.scenario_id, p.score, p.status, p.completed_at
        FROM performance p
        JOIN users u ON p.student_id = u.id
        LEFT JOIN scenarios s ON p.scenario_id = s.id
        WHERE p.student_id = ?
        ORDER BY p.completed_at DESC
    ");
    $stmt->execute([$selectedStudentId]);
    $records = $stmt->fetchAll();
} else if ($search !== '') {
    $stmt = $pdo->prepare("
        SELECT u.id as student_id, u.full_name AS student_name,
               s.title AS scenario_title, p.scenario_id, p.score, p.status, p.completed_at
        FROM performance p
        JOIN users u ON p.student_id = u.id
        LEFT JOIN scenarios s ON p.scenario_id = s.id
        WHERE u.role='student' AND u.full_name LIKE ?
        ORDER BY p.completed_at DESC
    ");
    $stmt->execute(["%{$search}%"]);
    $records = $stmt->fetchAll();
} else {
    $stmt = $pdo->query("
        SELECT u.id as student_id, u.full_name AS student_name,
               s.title AS scenario_title, p.scenario_id, p.score, p.status, p.completed_at
        FROM performance p
        JOIN users u ON p.student_id = u.id
        LEFT JOIN scenarios s ON p.scenario_id = s.id
        WHERE u.role='student'
        ORDER BY p.completed_at DESC
    ");
    $records = $stmt->fetchAll();
}

if ($search !== '') {
    $stmt = $pdo->prepare("SELECT id, full_name, email, avatar FROM users WHERE role='student' AND full_name LIKE ? ORDER BY full_name ASC");
    $stmt->execute(["%{$search}%"]);
} else {
    $stmt = $pdo->query("SELECT id, full_name, email, avatar FROM users WHERE role='student' ORDER BY full_name ASC");
}

$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<title>Student Performance - FixSense</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/lecturer-sidebar.css?v=<?= time() ?>">
<link rel="stylesheet" href="css/darkmode.css">
<link rel="stylesheet" href="css/mobile-responsive.css?v=<?= time() ?>">
<link rel="shortcut icon" href="FixSenseIcons.ico" type="image/x-icon">
<script src="js/darkmode-fixed.js"></script>
<style>
/* Additional styles for this page */
.performance-section { 
    background:#fff; 
    border-radius:10px; 
    padding:30px; 
    box-shadow:var(--card-shadow); 
    margin-bottom:30px; 
}

.hero { 
    background:linear-gradient(135deg,#fff,#f7f7f7); 
    border-radius:15px; 
    padding:30px; 
    margin-bottom:30px; 
    text-align:center; 
    box-shadow:var(--card-shadow); 
}

.hero h1 { 
    font-size:2rem; 
    margin-bottom:10px; 
    color:var(--dark-color); 
}
.hero p { 
    font-size:1rem; 
    color:var(--dark-gray); 
    margin-bottom:15px; 
}

.btn-primary { 
    padding:10px 20px; 
    background:var(--primary-color); 
    color:white; 
    border:none; 
    border-radius:50px; 
    cursor:pointer; 
    font-weight:600; 
    box-shadow:0 4px 15px rgba(26,86,219,0.2); 
    transition:all 0.3s; 
    text-decoration:none; 
    display:inline-block; 
}
.btn-primary:hover { 
    background:#1648b5; 
    transform:translateY(-2px); 
    box-shadow:0 8px 20px rgba(26,86,219,0.3); 
}

table { 
    width:100%; 
    border-collapse:collapse; 
    font-size:0.95rem; 
}
thead tr { 
    background:#f1f5f9; 
}
th, td { 
    padding:12px; 
    text-align:left; 
    border-bottom:1px solid #eee; 
}

.status-pass { 
    background:#d1fae5; 
    color:#065f46; 
    padding:6px 10px; 
    border-radius:20px; 
    display:inline-block; 
}
.status-fail { 
    background:#fee2e2; 
    color:#b91c1c; 
    padding:6px 10px; 
    border-radius:20px; 
    display:inline-block; 
}

/* Mobile Header Styling */
.mobile-header {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px 20px;
    background: white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    z-index: 1001;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 60px;
    transition: all 0.3s ease;
}

.mobile-header .mobile-toggle {
    background: linear-gradient(135deg, #1a56db, #0d47a1);
    color: white;
    border: none;
    padding: 10px 12px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1.2rem;
    box-shadow: 0 4px 15px rgba(26, 86, 219, 0.3);
}

.mobile-header .mobile-logo {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: bold;
    font-size: 1.2rem;
    color: #1e40af;
}

.mobile-header .mobile-logo i {
    font-size: 1.4rem;
    color: #f57c00;
}

/* Hide sidebar on mobile by default */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
        z-index: 1000;
    }
    .sidebar.mobile-open {
        transform: translateX(0);
    }
    .main-content {
        margin-left: 0 !important;
        width: 100% !important;
    }
    .mobile-header {
        display: flex !important;
    }
}

/* Student name links in table */
.student-name-link {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border-bottom: 1px solid transparent;
}

.student-name-link:hover {
    color: #1648b5;
    border-bottom: 1px solid #1648b5;
    transform: translateX(2px);
}


/* ------------------ Scrollable Table ------------------ */
.table-container {
    max-height: 400px;
    overflow-y: auto;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    margin-bottom: 20px;
}

.table-container::-webkit-scrollbar {
    width: 8px;
}

.table-container::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.table-container::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

.table-container::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

.table-container table {
    margin-bottom: 0;
}

.table-container thead th {
    position: sticky;
    top: 0;
    z-index: 10;
    background: #f1f5f9;
    border-bottom: 2px solid #d1d5db;
}


/* ------------------ Student List Card ------------------ */
.student-list-card {
    background: #fff;
    padding: 25px 30px;
    border-radius: 15px;
    box-shadow: var(--card-shadow);
    margin-bottom: 30px;
    transition: all 0.3s ease;
}

.student-list-card:hover {
    box-shadow: var(--card-hover-shadow);
    transform: translateY(-2px);
}

.student-list-card h3 {
    color: var(--primary-color);
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 20px;
}

/* Individual student items */
/* Force student card layout: avatar + text grouped */
.student-item {
  display: block;               /* keep each row block-level */
  padding: 8px 12px;
  margin-bottom: 10px;
  background: var(--card-bg, #f9fafb);
  border-radius: 12px;
  box-shadow: var(--card-shadow, 0 1px 3px rgba(0,0,0,0.05));
}

.student-item .student-card {
  display: flex !important;            /* make the whole anchor a flex row */
  align-items: center !important;     /* vertically center avatar and text */
  gap: 12px !important;               /* spacing between avatar and text */
  justify-content: flex-start !important; /* prevent space-between from pushing text right */
  text-decoration: none;
  color: inherit;
  width: 100%;
  padding: 6px 0;
}

/* avatar */
.student-card .avatar-img,
.student-card .avatar-fallback {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  object-fit: cover;
  flex: 0 0 50px; /* fixed avatar width */
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 18px;
  color: #fff;
  background: linear-gradient(135deg,#3498db,#2980b9);
  overflow: hidden;
}

/* text block right next to avatar */
.student-card .student-meta {
  display: flex;
  flex-direction: column;
  justify-content: center;
  gap: 2px;
  min-width: 0; /* allow text truncation if needed */
}

.student-card .student-meta .student-name {
  font-weight: 600;
  font-size: 16px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.student-card .student-meta .student-email {
  font-size: 14px;
  color: #6b7280; /* subtle grey */
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.student-item .student-card {
  transition: transform 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
}

.student-item .student-card:hover {
  transform: translateY(-2px);
  background-color: #f3f4f6;
  box-shadow: 0 3px 6px rgba(0, 0, 0, 0.08);
}

.student-item .student-card:active {
  transform: translateY(0);
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

/* mobile: stack if too narrow */
@media (max-width: 420px) {
  .student-card { gap: 10px; }
  .student-card .student-meta .student-name { font-size: 15px; }
  .student-card .student-meta .student-email { font-size: 13px; }
}

.user-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.avatar-img, .avatar-placeholder {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.avatar-placeholder {
    background-color: var(--primary-color);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.avatar-img:hover, .avatar-placeholder:hover {
    transform: scale(1.1);
    box-shadow: 0 0 8px rgba(0,0,0,0.2);
}

.student-card {
  align-items: center;
}
</style>
</head>
<body>
    <div class="lecturer-layout">
        <?= generateSidebar('studentPerformance.php') ?>
        
        <div class="main-content">
            <div class="content-header">
                <h1 class="page-title">Student Performance Tracking</h1>
                    <div class="user-actions">
                        <div class="user-avatar">
                            <?php if (!empty($currentUser['avatar']) && $currentUser['avatar'] !== 'default.png'): ?>
                                <img src="uploads/<?= htmlspecialchars($currentUser['avatar']) ?>" 
                                     alt="User Avatar"
                                     class="avatar-img">
                            <?php else: ?>
                                <div class="avatar-placeholder">
                                    <?= strtoupper(substr($currentUser['full_name'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <span class="user-name"><?= htmlspecialchars($currentUser['full_name']) ?></span>
                    </div>
            </div>

            <div class="content-body">

            <div class="content-body">
                <div class="hero">
                    <h1>Student Performance Tracking</h1>
                    <p>View all student simulation attempts. Search by student name or click a student to filter.</p>
                    <form method="get" style="margin-top:15px; display:flex; justify-content:center; gap:10px;">
                        <input type="text" name="search" placeholder="Search student name..." value="<?= htmlspecialchars($search) ?>" style="padding:8px 15px; border-radius:6px; border:1px solid var(--gray-color); width:400px;">
                        <button type="submit" class="btn-primary"><i class="fas fa-search"></i> Search</button>
                    </form>
                </div>

    <section class="performance-section">
        <h2 style="margin-bottom: 20px; color: var(--primary-color); display: flex; justify-content: space-between; align-items: center;">
            <span>Performance Records</span>
            <span style="font-size: 0.9rem; font-weight: normal; color: var(--dark-gray);">
                <?= count($records) ?> record(s) found
            </span>
        </h2>
        <?php if (!empty($records)): ?>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Scenario</th>
                        <th>Score</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $r): ?>
                    <tr>
                        <td>
                            <a href="studentDashboardLecturer.php?student_id=<?= $r['student_id'] ?>" class="student-name-link">
                                <?= htmlspecialchars($r['student_name']) ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($r['scenario_title'] ?? 'Automotive #' . $r['scenario_id']) ?></td>
                        <td><?= (int)$r['score'] ?>%</td>
                        <td><span class="<?= $r['status']==='passed'?'status-pass':'status-fail' ?>"><?= ucfirst($r['status']) ?></span></td>
                        <td><?= date('d M Y, H:i', strtotime($r['completed_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <p>No performance data yet.</p>
        <?php endif; ?>
    </section>

                <div class="student-list-card">
                    <h3>Student List</h3>
                    <div class="student-list">
                        <?php if (empty($students)): ?>
                            <p>No students found.</p>
                        <?php else: ?>
                        <?php foreach ($students as $s): ?>
                          <div class="student-item">
                            <a href="studentDashboardLecturer.php?student_id=<?= $s['id'] ?>"
                               class="student-card" aria-label="Open <?= htmlspecialchars($s['full_name']) ?>'s dashboard">
                               
                               <?php
                                 $avatarPath = !empty($s['avatar']) ? 'uploads/' . basename($s['avatar']) : null;
                                 if ($avatarPath && file_exists(__DIR__ . '/' . $avatarPath)):
                               ?>
                                 <img src="<?= htmlspecialchars($avatarPath) ?>" alt="Avatar" class="avatar-img">
                               <?php else: ?>
                                 <div class="avatar-fallback"><?= strtoupper(substr($s['full_name'], 0, 1)) ?></div>
                               <?php endif; ?>
                        
                               <div class="student-meta">
                                 <div class="student-name"><?= htmlspecialchars($s['full_name']) ?></div>
                                 <div class="student-email"><?= htmlspecialchars($s['email']) ?></div>
                               </div>
                            </a>
                          </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/darkmode-fixed.js"></script>
    <script>
        // Mobile sidebar toggle and optimizations
        document.addEventListener('DOMContentLoaded', function() {
            if (window.innerWidth <= 768) {
                document.body.classList.add('mobile-view');
                
                const sidebar = document.querySelector('.sidebar');
                const toggleBtn = document.createElement('button');
                toggleBtn.innerHTML = '<i class="fas fa-bars"></i>';
                toggleBtn.className = 'mobile-toggle';
                toggleBtn.style.cssText = `
                    position: fixed;
                    top: 20px;
                    left: 20px;
                    z-index: 1001;
                    background: linear-gradient(135deg, #1a56db, #0d47a1);
                    color: white;
                    border: none;
                    padding: 12px 14px;
                    border-radius: 8px;
                    cursor: pointer;
                    box-shadow: 0 4px 15px rgba(26, 86, 219, 0.3);
                `;
                
                document.body.appendChild(toggleBtn);
                
                // Create overlay
                const overlay = document.createElement('div');
                overlay.className = 'sidebar-overlay';
                overlay.style.cssText = `
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0, 0, 0, 0.5);
                    z-index: 999;
                    display: none;
                    opacity: 0;
                    transition: opacity 0.3s ease;
                `;
                document.body.appendChild(overlay);
                
                toggleBtn.addEventListener('click', () => {
                    sidebar.classList.toggle('mobile-open');
                    overlay.style.display = sidebar.classList.contains('mobile-open') ? 'block' : 'none';
                    setTimeout(() => {
                        overlay.style.opacity = sidebar.classList.contains('mobile-open') ? '1' : '0';
                    }, 10);
                });
                
                overlay.addEventListener('click', () => {
                    sidebar.classList.remove('mobile-open');
                    overlay.style.opacity = '0';
                    setTimeout(() => {
                        overlay.style.display = 'none';
                    }, 300);
                });

                // Mobile-optimize performance tables and charts
                const performanceTables = document.querySelectorAll('table');
                performanceTables.forEach(table => {
                    // Add mobile-friendly table wrapper
                    const wrapper = document.createElement('div');
                    wrapper.style.cssText = `
                        overflow-x: auto;
                        -webkit-overflow-scrolling: touch;
                        border-radius: 8px;
                        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                    `;
                    table.parentNode.insertBefore(wrapper, table);
                    wrapper.appendChild(table);
                    
                    // Add data labels for mobile
                    const headers = Array.from(table.querySelectorAll('th')).map(th => th.textContent);
                    const rows = table.querySelectorAll('tbody tr');
                    
                    rows.forEach(row => {
                        const cells = row.querySelectorAll('td');
                        cells.forEach((cell, index) => {
                            if (headers[index]) {
                                cell.setAttribute('data-label', headers[index]);
                            }
                        });
                    });
                });

                // Mobile-optimize forms and search
                const searchInputs = document.querySelectorAll('input[type="search"], input[type="text"]');
                searchInputs.forEach(input => {
                    input.style.fontSize = '16px'; // Prevent zoom on iOS
                    input.style.minHeight = '48px';
                    input.style.padding = '12px 15px';
                    
                    input.addEventListener('focus', function() {
                        setTimeout(() => {
                            this.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }, 300);
                    });
                });

                // Mobile-optimize buttons
                const buttons = document.querySelectorAll('button, .btn, input[type="submit"]');
                buttons.forEach(button => {
                    button.style.minHeight = '48px';
                    button.style.padding = '12px 20px';
                    button.style.fontSize = '16px';
                    button.style.touchAction = 'manipulation';
                    
                    button.addEventListener('touchstart', function() {
                        this.style.transform = 'scale(0.98)';
                    });
                    
                    button.addEventListener('touchend', function() {
                        setTimeout(() => {
                            this.style.transform = 'scale(1)';
                        }, 100);
                    });
                });

                // Add fade-in animation for performance sections
                const performanceSections = document.querySelectorAll('.performance-section');
                performanceSections.forEach((section, index) => {
                    section.classList.add('fade-in-mobile');
                    section.style.animationDelay = `${index * 0.1}s`;
                });
            }
        });
    </script>
</body>
</html>
