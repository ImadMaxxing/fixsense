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

// Database connection
try {
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$stmt = $pdo->query("SELECT * FROM scenarios ORDER BY id DESC");
$scenarios = $stmt->fetchAll();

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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Scenarios - FixSense</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/lecturer-sidebar.css?v=<?= time() ?>">
    <link rel="stylesheet" href="css/mobile-responsive.css?v=<?= time() ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="shortcut icon" href="FixSenseIcons.ico" type="image/x-icon">
    <style>
        /* Additional styles for this page */
        .scenarios-container {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-header h2 {
            color: var(--primary-color);
            font-size: 1.8rem;
            margin: 0;
        }

        .btn-create {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            background: linear-gradient(135deg, var(--primary-color), #1648b5);
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(26, 86, 219, 0.2);
        }

        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(26, 86, 219, 0.3);
        }

        .scenarios-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .scenarios-table th,
        .scenarios-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .scenarios-table th {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            font-weight: 600;
            color: var(--dark-color);
            font-size: 0.95rem;
        }

        .scenarios-table tbody tr {
            transition: all 0.3s ease;
        }

        .scenarios-table tbody tr:hover {
            background-color: #f8fafc;
            transform: translateX(5px);
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn {
            padding: 8px 14px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
        }

        .btn-edit {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-delete {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--dark-gray);
        }

        .empty-state i {
            font-size: 4rem;
            color: #cbd5e0;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: var(--dark-color);
        }

        /* Force sidebar styling to override any conflicts */
        @media (max-width: 768px) {
            .lecturer-layout .sidebar {
                position: fixed !important;
                left: -250px !important;
                top: 0 !important;
                width: 250px !important;
                height: 100vh !important;
                z-index: 1000 !important;
                transition: left 0.3s ease, transform 0.3s ease;
                transform: translateX(0);
            }
            .lecturer-layout .sidebar.mobile-open {
                left: 0 !important;
            }
            .lecturer-layout .main-content {
                margin-left: 0 !important;
                width: 100% !important;
                padding-top: 60px; /* Make room for potential mobile header */
            }
            .mobile-toggle {
                display: block !important;
            }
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

    </style>
</head>
<body>
    <div class="lecturer-layout">
        <?= generateSidebar('manageScenario.php') ?>
        
        <div class="main-content">
            <div class="content-header">
                <h1 class="page-title">Manage Scenarios</h1>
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
                <div class="scenarios-container">
                    <div class="page-header">
                        <h2>Automotive Scenarios</h2>
                        <a href="createScenario.php" class="btn-create">
                            <i class="fas fa-plus"></i> Create New Scenario
                        </a>
                    </div>
                    
<?php if (isset($_GET['created']) && $_GET['created'] == 1): ?>
    <div style="
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #10b981;
        padding: 12px 18px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-weight: 500;
    ">
        ✅ Scenario created successfully!
    </div>
<?php elseif (isset($_GET['success']) && $_GET['success'] == 1): ?>
    <div style="
        background: #eff6ff;
        color: #1e40af;
        border: 1px solid #3b82f6;
        padding: 12px 18px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-weight: 500;
    ">
        🛠️ Scenario updated successfully!
    </div>
<?php endif; ?>


                    
                    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                    <div style="
                        background: #ecfdf5;
                        color: #065f46;
                        border: 1px solid #10b981;
                        padding: 12px 18px;
                        border-radius: 8px;
                        margin-bottom: 20px;
                        font-weight: 500;
                    ">
        ✅ Scenario updated successfully!
    </div>
<?php endif; ?>


                    <?php if (empty($scenarios)): ?>
                        <div class="empty-state">
                            <i class="fas fa-car"></i>
                            <h3>No Scenarios Found</h3>
                            <p>Start by creating your first automotive troubleshooting scenario.</p>
                        </div>
                    <?php else: ?>
                        <table class="scenarios-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Created By</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($scenarios as $s): ?>
                                <tr>
                                    <td data-label="Title"><?= htmlspecialchars($s['title']) ?></td>
                                    <td data-label="Category"><?= htmlspecialchars($s['category']) ?></td>
                                    <td data-label="Created By"><?= htmlspecialchars($s['created_by']) ?></td>
                                    <td data-label="Actions">
                                        <div class="action-buttons">
                                            <a href="editScenario.php?id=<?= $s['id'] ?>" class="btn btn-edit">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="deleteScenario.php?id=<?= $s['id'] ?>" class="btn btn-delete" 
                                               onclick="return confirm('Are you sure you want to delete this scenario? This action cannot be undone.')">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Ensure sidebar is properly positioned
        document.addEventListener('DOMContentLoaded', function() {
            // Force layout recalculation
            const sidebar = document.querySelector('.sidebar');
            const mainContent = document.querySelector('.main-content');
            
            if (sidebar) {
                sidebar.style.position = 'fixed';
                sidebar.style.left = '0';
                sidebar.style.top = '0';
                sidebar.style.width = '250px';
                sidebar.style.height = '100vh';
                sidebar.style.zIndex = '1000';
                sidebar.style.backgroundColor = 'white';
                sidebar.style.boxShadow = '2px 0 10px rgba(0,0,0,0.1)';
            }
            
            if (mainContent) {
                mainContent.style.marginLeft = '250px';
            }

            // Mobile sidebar toggle
            if (window.innerWidth <= 768) {
                const toggleBtn = document.createElement('button');
                toggleBtn.innerHTML = '<i class="fas fa-bars"></i>';
                toggleBtn.className = 'mobile-toggle';
                toggleBtn.style.cssText = `
                    position: fixed;
                    top: 20px;
                    left: 20px;
                    z-index: 1001;
                    background: var(--primary-color);
                    color: white;
                    border: none;
                    padding: 10px;
                    border-radius: 6px;
                    cursor: pointer;
                `;
                
                document.body.appendChild(toggleBtn);
                
                // Mobile-optimized sidebar functionality
                toggleBtn.addEventListener('click', () => {
                    sidebar.classList.toggle('mobile-open');
                    
                    // Create overlay if not exists
                    let overlay = document.querySelector('.sidebar-overlay');
                    if (!overlay) {
                        overlay = document.createElement('div');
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
                        `;
                        document.body.appendChild(overlay);
                        
                        overlay.addEventListener('click', () => {
                            sidebar.classList.remove('mobile-open');
                            overlay.style.display = 'none';
                        });
                    }
                    
                    overlay.style.display = sidebar.classList.contains('mobile-open') ? 'block' : 'none';
                });

                // Add mobile table functionality
                document.body.classList.add('mobile-view');
                
                // Swipe gesture for table navigation
                const table = document.querySelector('.scenarios-table');
                if (table) {
                    let startX = 0;
                    let isScrolling = false;
                    
                    table.addEventListener('touchstart', function(e) {
                        startX = e.touches[0].clientX;
                        isScrolling = false;
                    });
                    
                    table.addEventListener('touchmove', function(e) {
                        isScrolling = true;
                    });
                    
                    table.addEventListener('touchend', function(e) {
                        if (!isScrolling) {
                            const endX = e.changedTouches[0].clientX;
                            const diffX = startX - endX;
                            
                            // Add visual feedback for swipe
                            if (Math.abs(diffX) > 50) {
                                table.style.transform = `translateX(${diffX > 0 ? '-' : ''}10px)`;
                                setTimeout(() => {
                                    table.style.transform = 'translateX(0)';
                                }, 200);
                            }
                        }
                    });
                }
            }
        });
    </script>
</body>
</html>