<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: project.php");
    exit();
}

// Sambung ke database


// Ambil semua scenario kategori Transmission System dari database
$stmt = $pdo->prepare("SELECT * FROM scenarios WHERE category = ? ORDER BY id DESC");
$stmt->execute(['Transmission System Problems']);
$scenarios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Transmission Problems - FixSense</title>
  <link rel="stylesheet" href="css/AutomotivePart.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <!-- Mobile Optimization -->
  <link rel="stylesheet" href="css/mobile-optimization.css">
</head>
<body>
  <header>
    <h2>FixSense - Transmission System Troubleshooting</h2>
  </header>
  <div class="container">
   <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
      <a href="simulationSelection.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Automotive Parts</a>
      <div style="display: flex;">
        <a href="https://youtu.be/PQHVLH8jVc8?si=1QWyfXGwTSCQK0RC" target="_blank" class="tools-button" style="background: #1a73e8; color: white; padding: 10px 20px; border-radius: 25px; text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 8px; transition: all 0.3s ease;">
          <i class="fab fa-youtube"></i> Watch Animation
        </a>
        <a href="transmission_tools.php" class="tools-button" style="background: #dc3545; color: white; padding: 10px 20px; border-radius: 25px; text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 8px; transition: all 0.3s ease;">
          <i class="fas fa-tools"></i> Transmission Tools
        </a>
      </div>
    </div>
    <h1>Transmission System Problems</h1>
    <ul class="problem-list">
      <!-- Hardcoded problems -->
      <?php foreach ($scenarios as $s): ?>
    <li>
        <a href="simulationTransmission.php?scenario_id=<?= $s['id'] ?>">
            <i class="fas fa-tools"></i>
            <span><?= htmlspecialchars($s['title']) ?></span>
        </a>
    </li>
<?php endforeach; ?>
        
    </ul>
  </div>
  
  <!-- Mobile Optimization -->
  <script src="js/mobile-optimization.js"></script>
</body>
</html>