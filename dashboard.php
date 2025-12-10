<?php
require_once 'session_check.php';
require_once 'config.php';

// Fetch latest user data from database
$sql = "SELECT id, username, email, first_name, last_name, created_at FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    // User doesn't exist in database, logout
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - User System</title>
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
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .navbar {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h1 {
            color: #333;
            font-size: 24px;
        }

        .logout-btn {
            padding: 10px 20px;
            background-color: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        .logout-btn:hover {
            background-color: #c82333;
        }

        .dashboard {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .welcome {
            color: #667eea;
            font-size: 28px;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .user-info {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
            margin-bottom: 20px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #555;
        }

        .info-value {
            color: #333;
        }

        .section {
            margin-top: 30px;
        }

        .section h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background-color: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background-color: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
        }

        .btn-success {
            background-color: #28a745;
            color: white;
        }

        .btn-success:hover {
            background-color: #218838;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }

        .btn-info {
            background-color: #17a2b8;
            color: white;
        }

        .btn-info:hover {
            background-color: #138496;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(23, 162, 184, 0.4);
        }

        .btn-warning {
            background-color: #ffc107;
            color: #333;
        }

        .btn-warning:hover {
            background-color: #e0a800;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 193, 7, 0.4);
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background-color: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
        }

        .btn-sm {
            padding: 8px 12px;
            font-size: 13px;
        }

        /* Navigation Sections */
        .nav-section {
            margin-top: 40px;
            background-color: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }

        .nav-section h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .nav-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border: 2px solid #e0e0e0;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
        }

        .nav-card:hover {
            border-color: #667eea;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.2);
            transform: translateY(-5px);
        }

        .nav-card-icon {
            font-size: 32px;
            margin-bottom: 10px;
            color: #667eea;
        }

        .nav-card h4 {
            color: #333;
            margin: 10px 0;
            font-size: 16px;
        }

        .nav-card p {
            color: #666;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .nav-card a {
            display: inline-block;
            padding: 8px 16px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .nav-card a:hover {
            background: #764ba2;
            transform: scale(1.05);
        }

        .feature-highlights {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .highlight {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }

        .highlight:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .highlight-icon {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .highlight-text {
            font-weight: 600;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .action-buttons {
                flex-direction: column;
            }

            .nav-grid {
                grid-template-columns: 1fr;
            }

            .feature-highlights {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h1>User Dashboard</h1>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="dashboard">
            <div class="welcome">
                Welcome, <?php echo htmlspecialchars($user['first_name'] ?: $user['username']); ?>! 👋
            </div>

            <div class="user-info">
                <h3 style="margin-bottom: 15px; color: #333;">Your Account Information</h3>
                <div class="info-row">
                    <span class="info-label">User ID:</span>
                    <span class="info-value"><?php echo htmlspecialchars($user['id']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Username:</span>
                    <span class="info-value"><?php echo htmlspecialchars($user['username']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Full Name:</span>
                    <span class="info-value"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value"><?php echo htmlspecialchars($user['email']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Member Since:</span>
                    <span class="info-value"><?php echo date('F j, Y g:i A', strtotime($user['created_at'])); ?></span>
                </div>
            </div>

            <div class="section">
                <h3>Account Status</h3>
                <div class="user-info">
                    <p style="color: #28a745; font-weight: 600;">✓ Successfully Logged In</p>
                    <p style="color: #666; margin-top: 10px;">You are currently logged in to your account and can access all features.</p>
                </div>
            </div>

            <div class="section">
                <h3>Actions</h3>
                <div class="action-buttons">
                    <a href="profile.php" class="btn btn-primary">✏️ Edit Profile</a>
                    <a href="resume-admin.php" class="btn btn-success">📊 Resume Builder</a>
                    <a href="logout.php" class="btn btn-danger">🚪 Logout</a>
                </div>
            </div>

            <!-- Resume Management Navigation Section -->
            <div class="nav-section">
                <h3>
                    <span>🎯</span> Resume & Portfolio Management
                </h3>
                <p style="color: #666; margin-bottom: 20px;">Build and manage your professional resume and portfolio</p>
                
                <div class="nav-grid">
                    <!-- About Profile Card -->
                    <div class="nav-card">
                        <div class="nav-card-icon">👤</div>
                        <h4>About Profile</h4>
                        <p>Personal info, bio, and profile photo</p>
                        <a href="resume-about.php">Manage →</a>
                    </div>

                    <!-- Skills Card -->
                    <div class="nav-card">
                        <div class="nav-card-icon">💼</div>
                        <h4>Technical Skills</h4>
                        <p>Add programming languages & tools</p>
                        <a href="resume-skills-manage.php">Manage →</a>
                    </div>

                    <!-- Projects Card -->
                    <div class="nav-card">
                        <div class="nav-card-icon">🚀</div>
                        <h4>Projects</h4>
                        <p>Showcase your portfolio projects</p>
                        <a href="resume-projects-manage.php">Manage →</a>
                    </div>

                    <!-- Education Card -->
                    <div class="nav-card">
                        <div class="nav-card-icon">🎓</div>
                        <h4>Education</h4>
                        <p>Academic background and degrees</p>
                        <a href="resume-education-manage.php">Manage →</a>
                    </div>

                    <!-- Certifications Card -->
                    <div class="nav-card">
                        <div class="nav-card-icon">📜</div>
                        <h4>Certifications</h4>
                        <p>Professional credentials & licenses</p>
                        <a href="resume-certifications-manage.php">Manage →</a>
                    </div>

                    <!-- Admin Dashboard Card -->
                    <div class="nav-card">
                        <div class="nav-card-icon">📈</div>
                        <h4>Admin Dashboard</h4>
                        <p>View statistics and quick actions</p>
                        <a href="resume-admin.php">View →</a>
                    </div>
                </div>

                <!-- Quick Feature Highlights -->
                <div class="feature-highlights" style="margin-top: 30px;">
                    <div class="highlight">
                        <div class="highlight-icon">🎨</div>
                        <div class="highlight-text">Professional Design</div>
                    </div>
                    <div class="highlight">
                        <div class="highlight-icon">📱</div>
                        <div class="highlight-text">Mobile Responsive</div>
                    </div>
                    <div class="highlight">
                        <div class="highlight-icon">🔗</div>
                        <div class="highlight-text">Shareable Links</div>
                    </div>
                    <div class="highlight">
                        <div class="highlight-icon">🖼️</div>
                        <div class="highlight-text">Image Upload</div>
                    </div>
                </div>
            </div>

            <!-- Additional Resources Navigation Section -->
            <div class="nav-section">
                <h3>
                    <span>📚</span> Quick Links & Resources
                </h3>
                <div class="action-buttons">
                    <a href="resume-admin.php" class="btn btn-primary">Resume Admin Panel</a>
                    <a href="resume.php?user=<?php echo htmlspecialchars($user['id']); ?>" class="btn btn-info" target="_blank">👁️ View Public Resume</a>
                    <a href="profile.php" class="btn btn-warning">⚙️ Account Settings</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
