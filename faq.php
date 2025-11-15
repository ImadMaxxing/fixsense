<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frequently Asked Questions - FixSense</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Mobile Optimization -->
    <link rel="stylesheet" href="css/mobile-optimization.css">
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
            color: #333;
            background-color: #f8f9fa;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 2rem 0;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Navigation */
        .nav-back {
            background: white;
            padding: 1rem 0;
            border-bottom: 1px solid #e9ecef;
        }

        .nav-back a {
            color: #007bff;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.3s ease;
        }

        .nav-back a:hover {
            color: #0056b3;
        }

        /* Main Content */
        .main-content {
            background: white;
            margin: 2rem 0;
            padding: 3rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .search-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        .search-box input {
            width: 100%;
            max-width: 500px;
            padding: 0.75rem 1rem;
            border: 1px solid #ddd;
            border-radius: 25px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .search-box input:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
        }

        .search-box p {
            margin-top: 0.5rem;
            color: #6c757d;
            font-size: 0.9rem;
        }

        /* FAQ Styles */
        .faq-section {
            margin-bottom: 2rem;
        }

        .faq-category {
            margin-bottom: 3rem;
        }

        .faq-category h2 {
            color: #2c3e50;
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            padding: 0.5rem 0;
            border-bottom: 3px solid #007bff;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .faq-item {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            margin-bottom: 1rem;
            overflow: hidden;
            transition: box-shadow 0.3s ease;
        }

        .faq-item:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .faq-question {
            background: #f8f9fa;
            padding: 1.5rem;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.3s ease;
            border: none;
            width: 100%;
            text-align: left;
            font-size: 1.1rem;
            font-weight: 600;
            color: #2c3e50;
        }

        .faq-question:hover {
            background: #e9ecef;
        }

        .faq-question.active {
            background: #007bff;
            color: white;
        }

        .faq-toggle {
            font-size: 1.2rem;
            transition: transform 0.3s ease;
            margin-left: 1rem;
        }

        .faq-question.active .faq-toggle {
            transform: rotate(180deg);
        }

        .faq-answer {
            padding: 0 1.5rem;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
            background: white;
        }

        .faq-answer.active {
            padding: 1.5rem;
            max-height: 600px;
        }

        .faq-answer p {
            margin-bottom: 1rem;
            color: #555;
            line-height: 1.7;
        }

        .faq-answer ul {
            margin: 1rem 0 1rem 1.5rem;
        }

        .faq-answer li {
            margin-bottom: 0.5rem;
            color: #555;
        }

        .faq-answer strong {
            color: #2c3e50;
        }

        /* Alert Box */
        .alert {
            padding: 1rem;
            margin-bottom: 2rem;
            border-radius: 5px;
            border-left: 4px solid;
        }

        .alert-info {
            background: #e8f4ff;
            border-left-color: #007bff;
            color: #0056b3;
        }

        .alert-tip {
            background: #d4edda;
            border-left-color: #28a745;
            color: #155724;
        }

        /* Quick Links */
        .quick-links {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 2rem;
            margin: 2rem 0;
            text-align: center;
        }

        .quick-links h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .link-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .quick-link {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: background 0.3s ease;
        }

        .quick-link:hover {
            background: #0056b3;
            color: white;
        }

        /* Footer */
        .footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 2rem 0;
            margin-top: 3rem;
        }

        .footer a {
            color: #3498db;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-content {
                margin: 1rem 0;
                padding: 1.5rem;
            }

            .header h1 {
                font-size: 2rem;
            }

            .faq-category h2 {
                font-size: 1.5rem;
            }

            .faq-question {
                font-size: 1rem;
                padding: 1rem;
            }

            .faq-answer.active {
                padding: 1rem;
            }

            .link-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Search highlighting */
        .highlight {
            background-color: yellow;
            font-weight: bold;
        }

        .no-results {
            text-align: center;
            padding: 2rem;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1><i class="fas fa-question-circle"></i> FixSense</h1>
            <p>Frequently Asked Questions</p>
        </div>
    </div>

    <div class="nav-back">
        <div class="container">
            <a href="project.php">
                <i class="fas fa-arrow-left"></i>
                Back to Home
            </a>
        </div>
    </div>

    <div class="container">
        <div class="main-content">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Search FAQs... (e.g., 'login', 'simulation', 'mobile')" onkeyup="searchFAQ()">
                <p><i class="fas fa-search"></i> Type keywords to quickly find answers to your questions</p>
            </div>

            <div class="alert alert-tip">
                <strong>Quick Tip:</strong> Can't find what you're looking for? Visit our <a href="technical-support.php" style="color: #155724; text-decoration: underline;">Technical Support</a> page for more help options.
            </div>

            <div class="faq-section" id="faqSection">
                <div class="faq-category">
                    <h2><i class="fas fa-user-graduate"></i> Getting Started</h2>
                    
                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            How do I create an account on FixSense?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>Creating your FixSense account is simple:</strong></p>
                            <ul>
                                <li>Visit the FixSense homepage and click "Register"</li>
                                <li>Fill in your full name and email address</li>
                                <li>Choose a strong password (at least 8 characters)</li>
                                <li>Select your role: Student or Lecturer</li>
                                <li>Click "Register" to create your account</li>
                                <li>You can then log in immediately with your credentials</li>
                            </ul>
                            <p><strong>Note:</strong> Make sure to use a valid email address as it will be used for account verification and support.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            What browsers are supported by FixSense?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>FixSense works best on modern browsers:</strong></p>
                            <ul>
                                <li><strong>Google Chrome</strong> - Version 90 or newer (Recommended)</li>
                                <li><strong>Mozilla Firefox</strong> - Version 88 or newer</li>
                                <li><strong>Microsoft Edge</strong> - Version 90 or newer</li>
                                <li><strong>Safari</strong> - Version 14 or newer (macOS/iOS)</li>
                            </ul>
                            <p><strong>Important:</strong> We recommend keeping your browser updated for the best experience and security. JavaScript must be enabled for FixSense to function properly.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            Can I access FixSense on mobile devices?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>Yes! FixSense is fully mobile-responsive:</strong></p>
                            <ul>
                                <li><strong>Smartphones:</strong> Android and iPhone devices</li>
                                <li><strong>Tablets:</strong> iPad and Android tablets</li>
                                <li><strong>All orientations:</strong> Portrait and landscape modes</li>
                                <li><strong>Touch-friendly:</strong> Optimized for touch interactions</li>
                            </ul>
                            <p><strong>Recommendation:</strong> For complex simulations and detailed work, we recommend using a tablet or desktop computer for the best experience.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            What's the difference between Student and Lecturer accounts?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>Student Accounts:</strong></p>
                            <ul>
                                <li>Access to all automotive simulations</li>
                                <li>Personal performance tracking and progress monitoring</li>
                                <li>Individual dashboard with learning statistics</li>
                                <li>Access to AI chatbot for learning assistance</li>
                            </ul>
                            <p><strong>Lecturer Accounts:</strong></p>
                            <ul>
                                <li>All student features plus:</li>
                                <li>View and monitor all student progress</li>
                                <li>Create and manage custom scenarios</li>
                                <li>Export student performance reports</li>
                                <li>Access to advanced AI chatbot for educational support</li>
                                <li>Class performance analytics and insights</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="faq-category">
                    <h2><i class="fas fa-cogs"></i> Simulations & Learning</h2>
                    
                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            How do the automotive simulations work?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>FixSense simulations provide realistic automotive troubleshooting scenarios:</strong></p>
                            <ul>
                                <li><strong>Choose a System:</strong> Select from Engine, Brake, Electrical, Transmission, etc.</li>
                                <li><strong>Follow Scenarios:</strong> Work through step-by-step diagnostic procedures</li>
                                <li><strong>Make Decisions:</strong> Choose the right tools and diagnostic steps</li>
                                <li><strong>Get Feedback:</strong> Receive immediate feedback on your choices</li>
                                <li><strong>Track Progress:</strong> Monitor your performance and learning progression</li>
                                <li><strong>Learn from Mistakes:</strong> Understand why certain choices are correct or incorrect</li>
                            </ul>
                            <p><strong>Each simulation is designed to mirror real-world automotive troubleshooting scenarios.</strong></p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            What automotive systems are covered in FixSense?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>FixSense covers all major automotive systems:</strong></p>
                            <ul>
                                <li><strong>Engine Systems:</strong> Diagnostics, performance issues, maintenance procedures</li>
                                <li><strong>Brake Systems:</strong> Hydraulic, mechanical, and electronic braking systems</li>
                                <li><strong>Electrical Systems:</strong> Wiring, sensors, control modules, and diagnostics</li>
                                <li><strong>Transmission:</strong> Manual and automatic transmission troubleshooting</li>
                                <li><strong>Suspension:</strong> Shock absorbers, springs, and alignment issues</li>
                                <li><strong>Fuel Systems:</strong> Fuel injection, delivery systems, and emissions</li>
                                <li><strong>Exhaust Systems:</strong> Catalytic converters and emissions control</li>
                                <li><strong>Air Suspension:</strong> Pneumatic systems and electronic controls</li>
                                <li><strong>Ignition Systems:</strong> Spark plugs, coils, and timing systems</li>
                            </ul>
                            <p><strong>Each system includes multiple scenarios ranging from basic to advanced levels.</strong></p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            How is my performance tracked and measured?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>FixSense tracks comprehensive performance metrics:</strong></p>
                            <ul>
                                <li><strong>Completion Rates:</strong> Percentage of scenarios completed successfully</li>
                                <li><strong>Accuracy Scores:</strong> How precise your diagnostic decisions are</li>
                                <li><strong>Time Efficiency:</strong> How quickly you complete troubleshooting tasks</li>
                                <li><strong>Learning Progress:</strong> Advancement through different skill levels</li>
                                <li><strong>System Expertise:</strong> Your proficiency in different automotive systems</li>
                                <li><strong>Improvement Trends:</strong> How your skills develop over time</li>
                            </ul>
                            <p><strong>Students can view their personal dashboard, while lecturers can monitor entire class performance.</strong></p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            Can I repeat simulations to improve my score?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>Yes! You can repeat simulations as many times as needed:</strong></p>
                            <ul>
                                <li>Practice makes perfect - repetition helps reinforce learning</li>
                                <li>Your best score is typically recorded for progress tracking</li>
                                <li>Each attempt helps you understand the concepts better</li>
                                <li>You can focus on specific areas where you need improvement</li>
                                <li>Scenarios may have slight variations to prevent memorization</li>
                            </ul>
                            <p><strong>We encourage multiple attempts to master each automotive system thoroughly.</strong></p>
                        </div>
                    </div>
                </div>

                <div class="faq-category">
                    <h2><i class="fas fa-chalkboard-teacher"></i> For Lecturers</h2>
                    
                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            How can I monitor my students' progress?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>The lecturer dashboard provides comprehensive student monitoring:</strong></p>
                            <ul>
                                <li><strong>Individual Progress:</strong> View each student's performance and completion rates</li>
                                <li><strong>Class Overview:</strong> See overall class performance and trends</li>
                                <li><strong>Detailed Analytics:</strong> Access in-depth performance data and statistics</li>
                                <li><strong>Export Reports:</strong> Generate CSV and PDF reports for record-keeping</li>
                                <li><strong>Identify Needs:</strong> Quickly spot students who need additional support</li>
                                <li><strong>Progress Tracking:</strong> Monitor improvement over time</li>
                            </ul>
                            <p><strong>All data is updated in real-time as students complete simulations.</strong></p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            Can I create custom scenarios for my students?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>Yes! Lecturers have full scenario management capabilities:</strong></p>
                            <ul>
                                <li><strong>Create New Scenarios:</strong> Design custom troubleshooting scenarios</li>
                                <li><strong>Edit Existing Content:</strong> Modify scenarios to match your curriculum</li>
                                <li><strong>Add Learning Materials:</strong> Include extra notes and educational resources</li>
                                <li><strong>Set Difficulty Levels:</strong> Create scenarios for different skill levels</li>
                                <li><strong>Manage Content:</strong> Organize and categorize your custom scenarios</li>
                                <li><strong>Delete Outdated Content:</strong> Remove scenarios that are no longer needed</li>
                            </ul>
                            <p><strong>Access the "Manage Scenarios" section in your lecturer dashboard to get started.</strong></p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            How do I access and use the AI Chatbot?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>The AI Chatbot is your 24/7 educational assistant:</strong></p>
                            <ul>
                                <li><strong>Access:</strong> Click "AI Chatbot" in your lecturer dashboard</li>
                                <li><strong>Ask Questions:</strong> Get instant answers about automotive topics</li>
                                <li><strong>Troubleshooting Help:</strong> Assistance with complex diagnostic scenarios</li>
                                <li><strong>Educational Support:</strong> Content suggestions and teaching ideas</li>
                                <li><strong>Technical Assistance:</strong> Help with platform features and functions</li>
                                <li><strong>Always Available:</strong> 24/7 access for immediate support</li>
                            </ul>
                            <p><strong>The AI is trained on automotive knowledge and educational best practices.</strong></p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            How do I export student performance reports?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>Exporting reports is simple and flexible:</strong></p>
                            <ul>
                                <li><strong>Access Reports:</strong> Go to "View Class Performance" in your dashboard</li>
                                <li><strong>Choose Format:</strong> Select CSV for spreadsheets or PDF for presentations</li>
                                <li><strong>Select Data:</strong> Choose individual students or entire class data</li>
                                <li><strong>Customize Content:</strong> Include specific metrics and time periods</li>
                                <li><strong>Download:</strong> Reports are generated instantly for download</li>
                                <li><strong>Use Cases:</strong> Perfect for grades, assessments, and progress reports</li>
                            </ul>
                            <p><strong>Reports include completion rates, scores, time spent, and improvement trends.</strong></p>
                        </div>
                    </div>
                </div>

                <div class="faq-category">
                    <h2><i class="fas fa-exclamation-triangle"></i> Troubleshooting</h2>
                    
                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            I can't log in to my account. What should I do?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>Try these solutions in order:</strong></p>
                            <ul>
                                <li><strong>Check Credentials:</strong> Verify your email and password are correct</li>
                                <li><strong>Caps Lock:</strong> Ensure Caps Lock is not accidentally enabled</li>
                                <li><strong>Browser Issues:</strong> Clear cache and cookies, then try again</li>
                                <li><strong>Different Browser:</strong> Try logging in with a different browser</li>
                                <li><strong>Incognito Mode:</strong> Test login in private/incognito browsing</li>
                                <li><strong>Disable Extensions:</strong> Turn off browser extensions temporarily</li>
                                <li><strong>Network:</strong> Try a different internet connection</li>
                            </ul>
                            <p><strong>Still having trouble?</strong> Contact our technical support team for password reset assistance.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            The simulations are loading very slowly. How can I fix this?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>Improve simulation loading speed with these steps:</strong></p>
                            <ul>
                                <li><strong>Internet Speed:</strong> Test your connection speed (minimum 5 Mbps recommended)</li>
                                <li><strong>Close Tabs:</strong> Close other browser tabs and applications</li>
                                <li><strong>Browser Extensions:</strong> Disable unnecessary extensions</li>
                                <li><strong>Clear Cache:</strong> Clear browser cache and temporary files</li>
                                <li><strong>Wired Connection:</strong> Use Ethernet instead of Wi-Fi if possible</li>
                                <li><strong>Peak Hours:</strong> Try accessing during off-peak hours</li>
                                <li><strong>Device Performance:</strong> Close other programs to free up memory</li>
                            </ul>
                            <p><strong>If problems persist,</strong> contact technical support for server-side diagnostics.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            My progress isn't being saved. What's wrong?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>Ensure progress saving with these checks:</strong></p>
                            <ul>
                                <li><strong>Login Status:</strong> Verify you're logged into your account</li>
                                <li><strong>Cookies:</strong> Enable cookies in your browser settings</li>
                                <li><strong>Complete Sessions:</strong> Don't close browser during simulations</li>
                                <li><strong>Save Confirmation:</strong> Wait for "Progress Saved" messages</li>
                                <li><strong>Avoid Private Mode:</strong> Don't use incognito/private browsing</li>
                                <li><strong>Stable Connection:</strong> Ensure steady internet connection</li>
                                <li><strong>Logout Properly:</strong> Use the logout button, don't just close browser</li>
                            </ul>
                            <p><strong>Important:</strong> Progress is automatically saved at key points during simulations.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            FixSense doesn't work properly on my mobile device. Why?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>Optimize mobile experience:</strong></p>
                            <ul>
                                <li><strong>Browser Update:</strong> Update your mobile browser to the latest version</li>
                                <li><strong>Screen Orientation:</strong> Try both portrait and landscape modes</li>
                                <li><strong>Mobile Data:</strong> Use Wi-Fi instead of mobile data for better speed</li>
                                <li><strong>Close Apps:</strong> Close other apps to free up device memory</li>
                                <li><strong>Restart Browser:</strong> Close and reopen your browser app</li>
                                <li><strong>Device Restart:</strong> Restart your mobile device</li>
                                <li><strong>Alternative Browser:</strong> Try a different mobile browser</li>
                            </ul>
                            <p><strong>Note:</strong> Some complex simulations work better on tablets or computers.</p>
                        </div>
                    </div>
                </div>

                <div class="faq-category">
                    <h2><i class="fas fa-shield-alt"></i> Account & Security</h2>
                    
                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            How do I change my password?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>Password changes help keep your account secure:</strong></p>
                            <ul>
                                <li>Log in to your FixSense account</li>
                                <li>Go to your Profile section</li>
                                <li>Click "Change Password" or "Security Settings"</li>
                                <li>Enter your current password for verification</li>
                                <li>Create a new strong password (8+ characters)</li>
                                <li>Confirm your new password and save changes</li>
                            </ul>
                            <p><strong>Password Tips:</strong> Use a mix of letters, numbers, and symbols for better security.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            Is my personal information and progress data safe?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>FixSense takes data security seriously:</strong></p>
                            <ul>
                                <li><strong>Encryption:</strong> All data is encrypted during transmission and storage</li>
                                <li><strong>Secure Servers:</strong> Data stored on protected, monitored servers</li>
                                <li><strong>Limited Access:</strong> Only authorized educational personnel can view your data</li>
                                <li><strong>Educational Use:</strong> Data used only for educational assessment and improvement</li>
                                <li><strong>No Sharing:</strong> Personal information is never shared with third parties</li>
                                <li><strong>Regular Backups:</strong> Your progress is regularly backed up to prevent loss</li>
                            </ul>
                            <p><strong>See our Privacy Policy for complete details on data handling.</strong></p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            Can I delete my account and data?
                            <i class="fas fa-chevron-down faq-toggle"></i>
                        </button>
                        <div class="faq-answer">
                            <p><strong>Account deletion options:</strong></p>
                            <ul>
                                <li><strong>Contact Support:</strong> Email our support team to request account deletion</li>
                                <li><strong>Educational Records:</strong> Some academic records may be retained as required by institutional policy</li>
                                <li><strong>Data Removal:</strong> Personal information will be removed from active systems</li>
                                <li><strong>Backup Retention:</strong> Some data may remain in backups for a limited time</li>
                                <li><strong>Compliance:</strong> Deletion follows educational data retention regulations</li>
                            </ul>
                            <p><strong>Important:</strong> Account deletion is permanent and cannot be undone.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="noResults" class="no-results" style="display: none;">
                <i class="fas fa-search" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;"></i>
                <h3>No results found</h3>
                <p>Try different keywords or <a href="technical-support.php">contact technical support</a> for help.</p>
            </div>

            <div class="quick-links">
                <h3>Still Need Help?</h3>
                <p>If you couldn't find the answer to your question, we're here to help!</p>
                <div class="link-grid">
                    <a href="technical-support.php" class="quick-link">
                        <i class="fas fa-headset"></i> Technical Support
                    </a>
                    <a href="ai-chatbot.php" class="quick-link">
                        <i class="fas fa-robot"></i> AI Chatbot
                    </a>
                    <a href="mailto:fixsense25@gmail.com" class="quick-link">
                        <i class="fas fa-envelope"></i> Email Support
                    </a>
                    <a href="tel:+60177250232" class="quick-link">
                        <i class="fas fa-phone"></i> Call Support
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="container">
            <p>&copy; 2025 FixSense. All rights reserved. Developed for ILP Kuantan Technical Education.</p>
            <p>
                <a href="project.php">Home</a> |
                <a href="technical-support.php">Technical Support</a> |
                <a href="terms-of-service.php">Terms of Service</a> |
                <a href="about-us.php">About Us</a>
            </p>
        </div>
    </div>

    <script>
        function toggleFAQ(element) {
            const answer = element.nextElementSibling;
            const isActive = element.classList.contains('active');
            
            // Close all other FAQ items
            document.querySelectorAll('.faq-question').forEach(q => {
                q.classList.remove('active');
                q.nextElementSibling.classList.remove('active');
            });
            
            // Toggle current item
            if (!isActive) {
                element.classList.add('active');
                answer.classList.add('active');
            }
        }

        function searchFAQ() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toLowerCase();
            const faqSection = document.getElementById('faqSection');
            const noResults = document.getElementById('noResults');
            const faqItems = document.querySelectorAll('.faq-item');
            const faqCategories = document.querySelectorAll('.faq-category');
            
            let hasResults = false;

            // Clear previous highlights
            document.querySelectorAll('.highlight').forEach(el => {
                el.outerHTML = el.innerHTML;
            });

            if (filter === '') {
                // Show all items if search is empty
                faqItems.forEach(item => {
                    item.style.display = 'block';
                });
                faqCategories.forEach(category => {
                    category.style.display = 'block';
                });
                faqSection.style.display = 'block';
                noResults.style.display = 'none';
                return;
            }

            faqCategories.forEach(category => {
                let categoryHasResults = false;
                const itemsInCategory = category.querySelectorAll('.faq-item');
                
                itemsInCategory.forEach(item => {
                    const question = item.querySelector('.faq-question');
                    const answer = item.querySelector('.faq-answer');
                    const questionText = question.textContent.toLowerCase();
                    const answerText = answer.textContent.toLowerCase();
                    
                    if (questionText.includes(filter) || answerText.includes(filter)) {
                        item.style.display = 'block';
                        categoryHasResults = true;
                        hasResults = true;
                        
                        // Highlight matching text
                        highlightText(question, filter);
                        highlightText(answer, filter);
                    } else {
                        item.style.display = 'none';
                    }
                });
                
                category.style.display = categoryHasResults ? 'block' : 'none';
            });

            if (hasResults) {
                faqSection.style.display = 'block';
                noResults.style.display = 'none';
            } else {
                faqSection.style.display = 'none';
                noResults.style.display = 'block';
            }
        }

        function highlightText(element, searchTerm) {
            const walker = document.createTreeWalker(
                element,
                NodeFilter.SHOW_TEXT,
                null,
                false
            );

            const textNodes = [];
            let node;
            while (node = walker.nextNode()) {
                textNodes.push(node);
            }

            textNodes.forEach(textNode => {
                const text = textNode.textContent;
                const regex = new RegExp(`(${searchTerm})`, 'gi');
                if (regex.test(text)) {
                    const highlightedText = text.replace(regex, '<span class="highlight">$1</span>');
                    const span = document.createElement('span');
                    span.innerHTML = highlightedText;
                    textNode.parentNode.replaceChild(span, textNode);
                }
            });
        }

        // Handle Enter key in search
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                searchFAQ();
            }
        });

        // Auto-expand first matching FAQ when searching
        document.getElementById('searchInput').addEventListener('input', function() {
            setTimeout(() => {
                const visibleQuestions = document.querySelectorAll('.faq-item[style*="block"] .faq-question, .faq-item:not([style*="none"]) .faq-question');
                if (visibleQuestions.length > 0 && this.value.length > 2) {
                    // Close all first
                    document.querySelectorAll('.faq-question').forEach(q => {
                        q.classList.remove('active');
                        q.nextElementSibling.classList.remove('active');
                    });
                    // Open first visible
                    visibleQuestions[0].classList.add('active');
                    visibleQuestions[0].nextElementSibling.classList.add('active');
                }
            }, 100);
        });
    </script>
    
    <!-- Mobile Optimization -->
    <script src="js/mobile-optimization.js"></script>
</body>
</html>