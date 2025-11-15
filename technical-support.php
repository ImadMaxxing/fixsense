<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Technical Support - FixSense</title>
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

        /* Support Options Grid */
        .support-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .support-card {
            background: linear-gradient(145deg, #f8f9fa, #ffffff);
            border: 1px solid #e9ecef;
            border-radius: 15px;
            padding: 2.5rem;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        }

        .support-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
            border-color: #007bff;
        }

        .support-card i {
            font-size: 3.5rem;
            color: #007bff;
            margin-bottom: 1.5rem;
            display: block;
        }

        .support-card h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
            font-size: 1.4rem;
        }

        .support-card p {
            margin-bottom: 1.5rem;
            color: #6c757d;
            line-height: 1.6;
        }

        .support-card .btn {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 0.75rem 2rem;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            border: none;
            cursor: pointer;
        }

        .support-card .btn:hover {
            background: linear-gradient(135deg, #0056b3, #004085);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
        }

        /* Contact Form */
        .contact-form {
            background: linear-gradient(145deg, #f8f9fa, #ffffff);
            padding: 3rem;
            border-radius: 15px;
            margin: 3rem 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        }

        .contact-form h2 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 1.8rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2c3e50;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
            background: #f8f9fa;
        }

        .form-group textarea {
            height: 120px;
            resize: vertical;
        }

        .submit-btn {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 1rem 3rem;
            border: none;
            border-radius: 25px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: block;
            margin: 2rem auto 0;
        }

        .submit-btn:hover {
            background: linear-gradient(135deg, #20c997, #17a2b8);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
        }

        /* System Status */
        .status-section {
            background: linear-gradient(145deg, #ffffff, #f8f9fa);
            padding: 3rem;
            border-radius: 15px;
            margin: 3rem 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        }

        .status-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .status-item {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
        }

        .status-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }

        .status-online {
            border-left: 4px solid #28a745;
        }

        .status-maintenance {
            border-left: 4px solid #ffc107;
        }

        .status-offline {
            border-left: 4px solid #dc3545;
        }

        .status-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .status-online .status-icon {
            color: #28a745;
        }

        .status-maintenance .status-icon {
            color: #ffc107;
        }

        .status-offline .status-icon {
            color: #dc3545;
        }

        .status-item h4 {
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .status-item p {
            margin-bottom: 0.25rem;
            font-weight: 600;
        }

        .status-item small {
            color: #6c757d;
            font-size: 0.85rem;
        }

        /* Troubleshooting Guide */
        .troubleshooting-section {
            margin: 3rem 0;
        }

        .troubleshooting-item {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .troubleshooting-item:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-color: #007bff;
        }

        .troubleshooting-header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 1.5rem;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .troubleshooting-header:hover {
            background: linear-gradient(135deg, #0056b3, #004085);
        }

        .troubleshooting-header h4 {
            margin: 0;
            font-size: 1.2rem;
        }

        .troubleshooting-toggle {
            font-size: 1.2rem;
            transition: transform 0.3s ease;
        }

        .troubleshooting-header.active .troubleshooting-toggle {
            transform: rotate(180deg);
        }

        .troubleshooting-content {
            padding: 0;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .troubleshooting-content.active {
            padding: 1.5rem;
            max-height: 600px;
        }

        .troubleshooting-content p {
            margin-bottom: 1rem;
            color: #555;
        }

        .troubleshooting-content ul {
            margin: 1rem 0 1rem 1.5rem;
        }

        .troubleshooting-content li {
            margin-bottom: 0.5rem;
            color: #555;
        }

        .troubleshooting-content strong {
            color: #2c3e50;
        }

        /* Alert Boxes */
        .alert {
            padding: 1.5rem;
            margin: 2rem 0;
            border-radius: 10px;
            border-left: 4px solid;
        }

        .alert-info {
            background: linear-gradient(135deg, #e8f4ff, #cce7ff);
            border-left-color: #007bff;
            color: #0056b3;
        }

        .alert-warning {
            background: linear-gradient(135deg, #fff3cd, #ffe69c);
            border-left-color: #ffc107;
            color: #856404;
        }

        .alert-success {
            background: linear-gradient(135deg, #d4edda, #a7d5aa);
            border-left-color: #28a745;
            color: #155724;
        }

        /* Response Time Info */
        .response-info {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 10px;
            padding: 2rem;
            margin: 2rem 0;
            text-align: center;
        }

        .response-info h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .response-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .response-item {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            border-left: 4px solid;
        }

        .response-urgent {
            border-left-color: #dc3545;
        }

        .response-high {
            border-left-color: #fd7e14;
        }

        .response-medium {
            border-left-color: #ffc107;
        }

        .response-low {
            border-left-color: #28a745;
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

            .contact-form {
                padding: 2rem;
            }

            .status-section {
                padding: 2rem;
            }

            .header h1 {
                font-size: 2rem;
            }

            .support-grid {
                grid-template-columns: 1fr;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .support-card {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1><i class="fas fa-headset"></i> FixSense</h1>
            <p>Technical Support Center</p>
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
            <h2 style="text-align: center; color: #2c3e50; margin-bottom: 1rem;">Get the Help You Need</h2>
            <p style="text-align: center; color: #6c757d; margin-bottom: 3rem; font-size: 1.1rem;">
                Choose from multiple support options or report technical issues. Our team is here to ensure your FixSense experience is smooth and productive.
            </p>

            <div class="alert alert-info">
                <strong><i class="fas fa-info-circle"></i> Quick Help:</strong> 
                Before contacting support, try checking our <a href="faq.php" style="color: #0056b3; text-decoration: underline;">FAQ page</a> for instant answers to common questions.
            </div>

            <!-- Support Options -->
            <div class="support-grid">
                <div class="support-card">
                    <i class="fas fa-envelope"></i>
                    <h3>Email Support</h3>
                    <p>Send detailed questions or technical issues via email. Perfect for non-urgent matters that require thorough explanation.</p>
                    <p><strong>Response Time:</strong> Within 24 hours</p>
                    <a href="mailto:fixsense25@gmail.com?subject=FixSense Support Request" class="btn">
                        <i class="fas fa-paper-plane"></i> Send Email
                    </a>
                </div>

                <div class="support-card">
                    <i class="fas fa-phone"></i>
                    <h3>Phone Support</h3>
                    <p>Call our technical support team for immediate assistance with urgent issues or complex problems.</p>
                    <p><strong>Available:</strong> Business hours (9 AM - 5 PM GMT+8)</p>
                    <a href="tel:+60177250232" class="btn">
                        <i class="fas fa-phone-alt"></i> Call Now
                    </a>
                </div>

                <div class="support-card">
                    <i class="fas fa-robot"></i>
                    <h3>AI Chatbot Assistant</h3>
                    <p>Get instant answers to common questions using our AI-powered chatbot. Available 24/7 for immediate assistance.</p>
                    <p><strong>Best For:</strong> Quick questions, how-to guides</p>
                    <a href="ai-chatbot.php" class="btn">
                        <i class="fas fa-comments"></i> Start Chat
                    </a>
                </div>

                <div class="support-card">
                    <i class="fas fa-question-circle"></i>
                    <h3>FAQ Database</h3>
                    <p>Browse our comprehensive frequently asked questions database covering all aspects of FixSense.</p>
                    <p><strong>Features:</strong> Searchable, categorized, instantly accessible</p>
                    <a href="faq.php" class="btn">
                        <i class="fas fa-search"></i> Browse FAQ
                    </a>
                </div>
            </div>

            <!-- Response Time Information -->
            <div class="response-info">
                <h3><i class="fas fa-clock"></i> Support Response Times</h3>
                <p>We prioritize support requests based on urgency to ensure critical issues are resolved quickly.</p>
                <div class="response-grid">
                    <div class="response-item response-urgent">
                        <h4>Urgent</h4>
                        <p><strong>Within 2 hours</strong></p>
                        <small>Platform down, cannot access</small>
                    </div>
                    <div class="response-item response-high">
                        <h4>High Priority</h4>
                        <p><strong>Within 8 hours</strong></p>
                        <small>Major feature not working</small>
                    </div>
                    <div class="response-item response-medium">
                        <h4>Medium Priority</h4>
                        <p><strong>Within 24 hours</strong></p>
                        <small>Minor issues, questions</small>
                    </div>
                    <div class="response-item response-low">
                        <h4>Low Priority</h4>
                        <p><strong>Within 48 hours</strong></p>
                        <small>General inquiries, suggestions</small>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form">
                <h2><i class="fas fa-ticket-alt"></i> Submit Support Ticket</h2>
                <p style="text-align: center; margin-bottom: 2rem; color: #6c757d;">
                    Fill out this form for detailed technical assistance. The more information you provide, the better we can help you.
                </p>

                <form id="supportForm" action="submit-support-ticket.php" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name"><i class="fas fa-user"></i> Full Name *</label>
                            <input type="text" id="name" name="name" required placeholder="Enter your full name">
                        </div>
                        <div class="form-group">
                            <label for="email"><i class="fas fa-envelope"></i> Email Address *</label>
                            <input type="email" id="email" name="email" required placeholder="your.email@example.com">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="role"><i class="fas fa-user-tag"></i> Your Role *</label>
                            <select id="role" name="role" required>
                                <option value="">Select your role</option>
                                <option value="student">Student</option>
                                <option value="lecturer">Lecturer</option>
                                <option value="administrator">Administrator</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="priority"><i class="fas fa-exclamation-triangle"></i> Priority Level *</label>
                            <select id="priority" name="priority" required>
                                <option value="">Select priority level</option>
                                <option value="low">Low - General question or suggestion</option>
                                <option value="medium">Medium - Issue affecting my work</option>
                                <option value="high">High - Cannot access important features</option>
                                <option value="urgent">Urgent - Platform completely inaccessible</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="category"><i class="fas fa-tags"></i> Issue Category *</label>
                            <select id="category" name="category" required>
                                <option value="">Select issue category</option>
                                <option value="login">Login/Account Issues</option>
                                <option value="simulation">Simulation Problems</option>
                                <option value="performance">Performance & Speed</option>
                                <option value="browser">Browser Compatibility</option>
                                <option value="mobile">Mobile Access Issues</option>
                                <option value="data">Data/Progress Not Saving</option>
                                <option value="lecturer">Lecturer Tools</option>
                                <option value="reports">Reports & Exports</option>
                                <option value="other">Other Technical Issue</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="browser"><i class="fas fa-globe"></i> Browser & Device</label>
                            <input type="text" id="browser" name="browser" placeholder="e.g., Chrome 91 on Windows 10">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="subject"><i class="fas fa-heading"></i> Subject *</label>
                        <input type="text" id="subject" name="subject" required placeholder="Brief summary of your issue">
                    </div>

                    <div class="form-group">
                        <label for="message"><i class="fas fa-comment-alt"></i> Detailed Description *</label>
                        <textarea id="message" name="message" required placeholder="Please describe your issue in detail. Include:
• What you were trying to do
• What happened instead
• Any error messages you saw
• Steps you've already tried to fix it
• When the problem started

The more details you provide, the faster we can help you resolve the issue."></textarea>
                    </div>

                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> Submit Support Ticket
                    </button>
                </form>
            </div>

            <!-- System Status -->
            <div class="status-section">
                <h2 style="text-align: center; color: #2c3e50; margin-bottom: 1rem;">
                    <i class="fas fa-server"></i> System Status
                </h2>
                <p style="text-align: center; color: #6c757d; margin-bottom: 2rem;">
                    Real-time operational status of all FixSense services and components.
                </p>

                <div class="status-grid">
                    <div class="status-item status-online">
                        <i class="fas fa-globe status-icon"></i>
                        <h4>Web Platform</h4>
                        <p>Operational</p>
                        <small>Last checked: 2 minutes ago</small>
                    </div>

                    <div class="status-item status-online">
                        <i class="fas fa-database status-icon"></i>
                        <h4>Database</h4>
                        <p>Operational</p>
                        <small>Last checked: 1 minute ago</small>
                    </div>

                    <div class="status-item status-online">
                        <i class="fas fa-cogs status-icon"></i>
                        <h4>Simulations</h4>
                        <p>Operational</p>
                        <small>Last checked: 3 minutes ago</small>
                    </div>

                    <div class="status-item status-online">
                        <i class="fas fa-robot status-icon"></i>
                        <h4>AI Chatbot</h4>
                        <p>Operational</p>
                        <small>Last checked: 1 minute ago</small>
                    </div>

                    <div class="status-item status-online">
                        <i class="fas fa-chart-line status-icon"></i>
                        <h4>Performance Tracking</h4>
                        <p>Operational</p>
                        <small>Last checked: 2 minutes ago</small>
                    </div>

                    <div class="status-item status-online">
                        <i class="fas fa-mobile-alt status-icon"></i>
                        <h4>Mobile Access</h4>
                        <p>Operational</p>
                        <small>Last checked: 4 minutes ago</small>
                    </div>
                </div>

                <div class="alert alert-success">
                    <strong><i class="fas fa-check-circle"></i> All Systems Operational</strong><br>
                    FixSense is currently running smoothly across all services. If you're experiencing issues, they may be related to your local network, device, or browser settings.
                </div>
            </div>

            <!-- Common Technical Issues -->
            <div class="troubleshooting-section">
                <h2 style="color: #2c3e50; margin-bottom: 2rem; text-align: center;">
                    <i class="fas fa-tools"></i> Common Technical Issues & Solutions
                </h2>

                <div class="troubleshooting-item">
                    <div class="troubleshooting-header" onclick="toggleTroubleshooting(this)">
                        <h4><i class="fas fa-sign-in-alt"></i> Login & Account Issues</h4>
                        <i class="fas fa-chevron-down troubleshooting-toggle"></i>
                    </div>
                    <div class="troubleshooting-content">
                        <p><strong>Problem:</strong> Cannot log in or access account features.</p>
                        <p><strong>Common Solutions:</strong></p>
                        <ul>
                            <li><strong>Check Credentials:</strong> Verify email and password are correct (check for typos)</li>
                            <li><strong>Caps Lock:</strong> Ensure Caps Lock is not accidentally enabled</li>
                            <li><strong>Browser Cache:</strong> Clear browser cache and cookies, then try again</li>
                            <li><strong>Different Browser:</strong> Test login with a different browser (Chrome, Firefox, Edge)</li>
                            <li><strong>Incognito Mode:</strong> Try logging in using private/incognito browsing mode</li>
                            <li><strong>Disable Extensions:</strong> Temporarily disable browser extensions</li>
                            <li><strong>Account Status:</strong> Verify your account hasn't been deactivated or suspended</li>
                        </ul>
                        <p><strong>Still having trouble?</strong> Contact support for password reset assistance or account verification.</p>
                    </div>
                </div>

                <div class="troubleshooting-item">
                    <div class="troubleshooting-header" onclick="toggleTroubleshooting(this)">
                        <h4><i class="fas fa-tachometer-alt"></i> Performance & Speed Issues</h4>
                        <i class="fas fa-chevron-down troubleshooting-toggle"></i>
                    </div>
                    <div class="troubleshooting-content">
                        <p><strong>Problem:</strong> Slow loading times, simulations taking too long to start, or general sluggishness.</p>
                        <p><strong>Optimization Steps:</strong></p>
                        <ul>
                            <li><strong>Internet Speed:</strong> Test connection speed (minimum 5 Mbps recommended for best experience)</li>
                            <li><strong>Close Tabs:</strong> Close other browser tabs and applications to free up resources</li>
                            <li><strong>Browser Extensions:</strong> Disable unnecessary extensions, especially ad blockers</li>
                            <li><strong>Clear Cache:</strong> Clear browser cache, cookies, and temporary files</li>
                            <li><strong>Wired Connection:</strong> Use Ethernet cable instead of Wi-Fi when possible</li>
                            <li><strong>Peak Hours:</strong> Try accessing during off-peak hours (early morning, late evening)</li>
                            <li><strong>Device Resources:</strong> Close other programs to free up RAM and CPU</li>
                            <li><strong>Browser Update:</strong> Ensure your browser is updated to the latest version</li>
                        </ul>
                    </div>
                </div>

                <div class="troubleshooting-item">
                    <div class="troubleshooting-header" onclick="toggleTroubleshooting(this)">
                        <h4><i class="fas fa-mobile-alt"></i> Mobile & Browser Compatibility</h4>
                        <i class="fas fa-chevron-down troubleshooting-toggle"></i>
                    </div>
                    <div class="troubleshooting-content">
                        <p><strong>Problem:</strong> FixSense not displaying correctly or features not working on mobile devices or certain browsers.</p>
                        <p><strong>Compatibility Solutions:</strong></p>
                        <ul>
                            <li><strong>Supported Browsers:</strong> Use Chrome 90+, Firefox 88+, Edge 90+, or Safari 14+</li>
                            <li><strong>JavaScript:</strong> Ensure JavaScript is enabled in browser settings</li>
                            <li><strong>Mobile Browser:</strong> Update your mobile browser to the latest version</li>
                            <li><strong>Screen Orientation:</strong> Try both portrait and landscape modes on mobile</li>
                            <li><strong>Zoom Level:</strong> Reset browser zoom to 100% (Ctrl+0 or Cmd+0)</li>
                            <li><strong>Ad Blockers:</strong> Disable ad blockers for the FixSense domain</li>
                            <li><strong>Alternative Browser:</strong> Try a different browser if issues persist</li>
                            <li><strong>Device Storage:</strong> Ensure sufficient storage space on mobile device</li>
                        </ul>
                    </div>
                </div>

                <div class="troubleshooting-item">
                    <div class="troubleshooting-header" onclick="toggleTroubleshooting(this)">
                        <h4><i class="fas fa-save"></i> Data & Progress Issues</h4>
                        <i class="fas fa-chevron-down troubleshooting-toggle"></i>
                    </div>
                    <div class="troubleshooting-content">
                        <p><strong>Problem:</strong> Progress not saving, data loss, or synchronization issues.</p>
                        <p><strong>Data Protection Steps:</strong></p>
                        <ul>
                            <li><strong>Login Status:</strong> Ensure you're logged into your account (check top-right corner)</li>
                            <li><strong>Cookies Enabled:</strong> Enable cookies in browser settings for FixSense domain</li>
                            <li><strong>Complete Sessions:</strong> Don't close browser while simulations are in progress</li>
                            <li><strong>Save Confirmation:</strong> Wait for "Progress Saved" or "Data Synchronized" messages</li>
                            <li><strong>Avoid Private Mode:</strong> Don't use incognito/private browsing for regular use</li>
                            <li><strong>Stable Connection:</strong> Ensure steady internet connection during activities</li>
                            <li><strong>Proper Logout:</strong> Use the logout button instead of just closing browser</li>
                            <li><strong>Session Timeout:</strong> Re-login if you've been inactive for extended periods</li>
                        </ul>
                    </div>
                </div>

                <div class="troubleshooting-item">
                    <div class="troubleshooting-header" onclick="toggleTroubleshooting(this)">
                        <h4><i class="fas fa-network-wired"></i> Network & Connectivity Issues</h4>
                        <i class="fas fa-chevron-down troubleshooting-toggle"></i>
                    </div>
                    <div class="troubleshooting-content">
                        <p><strong>Problem:</strong> Connection timeouts, unable to load content, or frequent disconnections.</p>
                        <p><strong>Network Troubleshooting:</strong></p>
                        <ul>
                            <li><strong>Speed Test:</strong> Run internet speed test (use speedtest.net or similar)</li>
                            <li><strong>Router Reset:</strong> Restart your router/modem by unplugging for 30 seconds</li>
                            <li><strong>Different Network:</strong> Try connecting from a different Wi-Fi network</li>
                            <li><strong>VPN Issues:</strong> Disable VPN temporarily to test connection</li>
                            <li><strong>Firewall Settings:</strong> Check if firewall is blocking FixSense domain</li>
                            <li><strong>Institution Network:</strong> Contact IT support if on school/company network</li>
                            <li><strong>DNS Issues:</strong> Try using Google DNS (8.8.8.8) or Cloudflare DNS (1.1.1.1)</li>
                            <li><strong>ISP Problems:</strong> Contact internet service provider if issues persist</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="alert alert-warning">
                <strong><i class="fas fa-exclamation-triangle"></i> Still Need Help?</strong><br>
                If none of these solutions resolve your issue, please submit a support ticket above or contact us directly. Include details about:
                <ul style="margin-top: 0.5rem; margin-bottom: 0;">
                    <li>What you were trying to do when the problem occurred</li>
                    <li>Any error messages you received</li>
                    <li>Your browser, device, and operating system information</li>
                    <li>Steps you've already tried from the troubleshooting guide</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="container">
            <p>&copy; 2025 FixSense. All rights reserved. Developed for ILP Kuantan Technical Education.</p>
            <p>
                <a href="project.php">Home</a> |
                <a href="faq.php">FAQ</a> |
                <a href="terms-of-service.php">Terms of Service</a> |
                <a href="about-us.php">About Us</a>
            </p>
        </div>
    </div>

    <script>
        function toggleTroubleshooting(element) {
            const content = element.nextElementSibling;
            const isActive = element.classList.contains('active');
            
            // Close all other troubleshooting items
            document.querySelectorAll('.troubleshooting-header').forEach(header => {
                header.classList.remove('active');
                header.nextElementSibling.classList.remove('active');
            });
            
            // Toggle current item
            if (!isActive) {
                element.classList.add('active');
                content.classList.add('active');
            }
        }

        // Handle form submission
        document.getElementById('supportForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show loading state
            const submitBtn = this.querySelector('.submit-btn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting Ticket...';
            submitBtn.disabled = true;
            
            // Get form data
            const formData = new FormData(this);
            
            // Submit to PHP handler
            fetch('submit-support-ticket.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Success message
                    alert('✅ Support Ticket Submitted Successfully!\n\n' +
                          '🎫 Ticket ID: ' + data.ticketId + '\n\n' +
                          '📧 Confirmation sent to your email\n' +
                          '⏱️ Expected response time: ' + data.responseTime + '\n\n' +
                          'Our support team will contact you soon!\n\n' +
                          'Thank you for using FixSense!');
                    
                    // Reset form
                    this.reset();
                    
                    // Auto-fill browser info again
                    setTimeout(() => {
                        const browserField = document.getElementById('browser');
                        if (browserField && !browserField.value) {
                            fillBrowserInfo();
                        }
                    }, 100);
                } else {
                    // Error message
                    alert('❌ Error Submitting Ticket\n\n' + data.message + '\n\n' +
                          'Please try again or contact us directly at:\n' +
                          '📧 fixsense25@gmail.com\n' +
                          '📞 +60177250232');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ Network Error\n\n' +
                      'Unable to submit support ticket due to a network issue.\n\n' +
                      'Please check your internet connection and try again, or contact us directly at:\n' +
                      '📧 fixsense25@gmail.com\n' +
                      '📞 +60177250232');
            })
            .finally(() => {
                // Restore button state
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });

        // Auto-detect browser information function
        function fillBrowserInfo() {
            const browserField = document.getElementById('browser');
            if (browserField) {
                const userAgent = navigator.userAgent;
                const platform = navigator.platform;
                let browserInfo = '';
                
                // Detect browser
                if (userAgent.includes('Chrome') && !userAgent.includes('Edge')) {
                    const version = userAgent.match(/Chrome\/(\d+)/);
                    browserInfo = 'Chrome ' + (version ? version[1] : 'Unknown');
                } else if (userAgent.includes('Firefox')) {
                    const version = userAgent.match(/Firefox\/(\d+)/);
                    browserInfo = 'Firefox ' + (version ? version[1] : 'Unknown');
                } else if (userAgent.includes('Safari') && !userAgent.includes('Chrome')) {
                    const version = userAgent.match(/Version\/(\d+)/);
                    browserInfo = 'Safari ' + (version ? version[1] : 'Unknown');
                } else if (userAgent.includes('Edge')) {
                    const version = userAgent.match(/Edge\/(\d+)/);
                    browserInfo = 'Edge ' + (version ? version[1] : 'Unknown');
                } else {
                    browserInfo = 'Unknown Browser';
                }
                
                // Add platform info
                if (platform.includes('Win')) {
                    browserInfo += ' on Windows';
                } else if (platform.includes('Mac')) {
                    browserInfo += ' on macOS';
                } else if (platform.includes('Linux')) {
                    browserInfo += ' on Linux';
                } else if (userAgent.includes('Android')) {
                    browserInfo += ' on Android';
                } else if (userAgent.includes('iPhone') || userAgent.includes('iPad')) {
                    browserInfo += ' on iOS';
                }
                
                browserField.value = browserInfo;
            }
        }

        // Auto-detect browser information
        document.addEventListener('DOMContentLoaded', function() {
            fillBrowserInfo();
        });

        // Update priority description based on selection
        document.getElementById('priority').addEventListener('change', function() {
            const priority = this.value;
            let responseTime = '';
            
            switch(priority) {
                case 'urgent':
                    responseTime = 'We will respond within 2 hours during business hours.';
                    break;
                case 'high':
                    responseTime = 'We will respond within 8 hours during business hours.';
                    break;
                case 'medium':
                    responseTime = 'We will respond within 24 hours.';
                    break;
                case 'low':
                    responseTime = 'We will respond within 48 hours.';
                    break;
            }
            
            // You can add a dynamic response time indicator here if desired
        });
    </script>
</body>
</html>