<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: project.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brake Tools - FixSense</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="shortcut icon" href="FixSenseIcons.ico" type="image/x-icon">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #2d3748;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            padding: 2rem;
            text-align: center;
            margin-bottom: 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(45deg);
        }

        .header-content {
            position: relative;
            z-index: 2;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Navigation */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #dc3545;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 2rem;
            padding: 0.75rem 1.5rem;
            background: white;
            border-radius: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .back-link:hover {
            background: #dc3545;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        /* Tool Card */
        .tool-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }

        .tool-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            border-color: #dc3545;
        }

        .tool-visual {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            padding: 3rem;
            text-align: center;
            position: relative;
        }

        .tool-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.9;
        }

        .tool-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .tool-subtitle {
            font-size: 1rem;
            opacity: 0.9;
        }

        .tool-content {
            padding: 2rem;
        }

        .tool-description {
            color: #718096;
            margin-bottom: 2rem;
            font-size: 1.1rem;
            line-height: 1.7;
            text-align: center;
        }

        .tool-features {
            background: #f7fafc;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            border-left: 4px solid #dc3545;
        }

        .tool-features h3 {
            color: #2d3748;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .tool-features ul {
            list-style: none;
            padding: 0;
        }

        .tool-features li {
            padding: 0.5rem 0;
            color: #4a5568;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .tool-features li::before {
            content: '✓';
            color: #dc3545;
            font-weight: bold;
        }

        .tool-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .meta-item {
            background: #f7fafc;
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
            border-left: 4px solid #dc3545;
        }

        .meta-label {
            font-size: 0.9rem;
            color: #718096;
            margin-bottom: 0.5rem;
        }

        .meta-value {
            font-weight: 700;
            color: #dc3545;
            font-size: 1.1rem;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .btn {
            flex: 1;
            min-width: 200px;
            padding: 1rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1rem;
            text-align: center;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            box-shadow: 0 4px 6px rgba(220, 53, 69, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #c82333, #bd2130);
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(220, 53, 69, 0.4);
        }

        .btn-secondary {
            background: white;
            color: #dc3545;
            border: 2px solid #dc3545;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary:hover {
            background: #dc3545;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(220, 53, 69, 0.3);
        }

        .file-not-found {
            background: #f8d7da;
            color: #721c24;
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
            margin: 1rem 0;
            border: 1px solid #f5c6cb;
        }

        /* PDF Viewer */
        .pdf-viewer {
            background: white;
            border-radius: 15px;
            padding: 1rem;
            margin-top: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .pdf-viewer iframe {
            width: 100%;
            height: 600px;
            border: none;
            border-radius: 10px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            .header h1 {
                font-size: 2rem;
                flex-direction: column;
            }

            .tool-visual {
                padding: 2rem;
            }

            .tool-icon {
                font-size: 3rem;
            }

            .tool-title {
                font-size: 1.5rem;
            }

            .tool-content {
                padding: 1.5rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                min-width: auto;
            }

            .pdf-viewer iframe {
                height: 400px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-content">
                <h1>
                    <i class="fas fa-tools"></i>
                    Brake System Tools
                </h1>
                <p>Essential specialized tools for brake system diagnostics and repair</p>
            </div>
        </div>

        <a href="brake.php" class="back-link">
            <i class="fas fa-arrow-left"></i>
            Back to Brake Problems
        </a>

        <div class="tool-card">
            <div class="tool-visual">
                <div class="tool-icon">
                    <i class="fas fa-car-side"></i>
                </div>
                <div class="tool-title">Brake Tools Guide</div>
                <div class="tool-subtitle">Professional Brake Service Equipment</div>
            </div>

            <div class="tool-content">
                <p class="tool-description">
                    This comprehensive guide covers all essential tools and equipment needed for professional brake system service, 
                    diagnostics, and repair procedures. Learn about specialized brake tools used in automotive workshops.
                </p>

                <div class="tool-meta">
                    <div class="meta-item">
                        <div class="meta-label">File Size</div>
                        <div class="meta-value">
                            <?php
                            $filePath = 'ToolsNotes/brake2.pdf';
                            if (file_exists($filePath)) {
                                $fileSize = filesize($filePath);
                                if ($fileSize >= 1048576) {
                                    echo number_format($fileSize / 1048576, 2) . ' MB';
                                } elseif ($fileSize >= 1024) {
                                    echo number_format($fileSize / 1024, 2) . ' KB';
                                } else {
                                    echo $fileSize . ' B';
                                }
                            } else {
                                echo '2.1 MB';
                            }
                            ?>
                        </div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">File Type</div>
                        <div class="meta-value">PDF</div>
                    </div>
                    
                </div>

                <?php if (file_exists('ToolsNotes/brake2.pdf')): ?>
                    <div class="action-buttons">
                        <a href="ToolsNotes/brake2.pdf" class="btn btn-primary" target="_blank">
                            <i class="fas fa-eye"></i>
                            View PDF
                        </a>
                        <a href="ToolsNotes/brake2.pdf" class="btn btn-secondary" download>
                            <i class="fas fa-download"></i>
                            Download PDF
                        </a>
                    </div>

                    <!-- PDF Viewer -->
                    <div class="pdf-viewer">
                        <iframe src="ToolsNotes/brake2.pdf" type="application/pdf">
                            <p>Your browser doesn't support PDF viewing. 
                            <a href="ToolsNotes/brake2.pdf" target="_blank">Click here to download the PDF</a></p>
                        </iframe>
                    </div>
                <?php else: ?>
                    <div class="file-not-found">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>File Not Found</strong><br>
                        The brake tools PDF is not available at this time. Please check back later or contact support.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Add download tracking
        document.querySelectorAll('a[download]').forEach(link => {
            link.addEventListener('click', function() {
                console.log('Downloaded: Brake Tools PDF');
                
                // Optional: Send analytics to server
                // fetch('/track-download.php', {
                //     method: 'POST',
                //     headers: { 'Content-Type': 'application/json' },
                //     body: JSON.stringify({ file: 'BrakeTools.pdf', user_id: '<?= $_SESSION["user_id"] ?>' })
                // });
            });
        });

        // Add view tracking
        document.querySelectorAll('a[target="_blank"]').forEach(link => {
            link.addEventListener('click', function() {
                if (this.href.includes('.pdf')) {
                    console.log('Viewed: Brake Tools PDF');
                }
            });
        });
    </script>
</body>
</html>