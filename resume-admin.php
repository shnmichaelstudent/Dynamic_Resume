<?php
require_once 'session_check.php';
require_once 'config.php';
require_once 'functions.php';

$user_id = $_SESSION['user_id'];
$user = getUserById($user_id);

// Create uploads directory if it doesn't exist
$uploads_dir = __DIR__ . '/uploads';
if (!is_dir($uploads_dir)) {
    mkdir($uploads_dir, 0755, true);
}

// Count resume content
$counts = [];

$count_about = $conn->query("SELECT COUNT(*) as count FROM about WHERE user_id = $user_id");
$counts['about'] = $count_about->fetch_assoc()['count'];

$count_skills = $conn->query("SELECT COUNT(*) as count FROM technical_skills WHERE user_id = $user_id");
$counts['skills'] = $count_skills->fetch_assoc()['count'];

$count_projects = $conn->query("SELECT COUNT(*) as count FROM projects WHERE user_id = $user_id");
$counts['projects'] = $count_projects->fetch_assoc()['count'];

$count_education = $conn->query("SELECT COUNT(*) as count FROM education WHERE user_id = $user_id");
$counts['education'] = $count_education->fetch_assoc()['count'];

$count_certifications = $conn->query("SELECT COUNT(*) as count FROM certifications WHERE user_id = $user_id");
$counts['certifications'] = $count_certifications->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume Admin Panel</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --dark: #1a1a2e;
            --light: #f5f5f5;
            --white: #ffffff;
            --success: #28a745;
            --danger: #dc3545;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--light);
            color: var(--dark);
        }

        /* Header */
        .admin-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            padding: 20px 0;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .admin-header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-header h1 {
            font-size: 28px;
        }

        .header-links {
            display: flex;
            gap: 20px;
        }

        .header-links a {
            color: var(--white);
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .header-links a:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        /* Main Container */
        .admin-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--white);
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            border-top: 4px solid var(--primary);
        }

        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary);
        }

        .stat-label {
            color: #666;
            font-size: 14px;
            margin-top: 10px;
        }

        /* Content Sections */
        .admin-section {
            background: var(--white);
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--light);
        }

        .section-header h2 {
            font-size: 24px;
            color: var(--dark);
        }

        .section-actions {
            display: flex;
            gap: 10px;
        }

        /* Buttons */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--white);
        }

        .btn-primary:hover {
            background: var(--secondary);
        }

        .btn-secondary {
            background: #6c757d;
            color: var(--white);
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .btn-sm {
            padding: 8px 12px;
            font-size: 13px;
        }

        /* Feature Cards */
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        .feature-card {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            padding: 20px;
            border-radius: 10px;
            border: 1px solid rgba(102, 126, 234, 0.2);
            text-align: center;
            transition: all 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            font-size: 36px;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .feature-card h3 {
            color: var(--dark);
            margin-bottom: 10px;
            font-size: 18px;
        }

        .feature-card p {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .feature-card a {
            display: inline-block;
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .feature-card a:hover {
            color: var(--secondary);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            color: #ddd;
            display: block;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-header-content {
                flex-direction: column;
                gap: 15px;
            }

            .header-links {
                flex-direction: column;
            }

            .section-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }
        }

        .quick-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .quick-link {
            padding: 15px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--white);
            text-decoration: none;
            border-radius: 8px;
            text-align: center;
            font-weight: 600;
            transition: transform 0.3s;
        }

        .quick-link:hover {
            transform: scale(1.05);
        }

        .quick-link i {
            display: block;
            font-size: 24px;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="admin-header">
        <div class="admin-header-content">
            <div>
                <h1>📊 Resume Admin Panel</h1>
                <p style="margin-top: 5px; opacity: 0.9;">Manage your portfolio content</p>
            </div>
            <div class="header-links">
                <a href="resume.php?user=<?php echo $user_id; ?>" target="_blank">👁️ Preview</a>
                <a href="dashboard.php">📈 Dashboard</a>
                <a href="logout.php">🚪 Logout</a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="admin-container">
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $counts['about']; ?></div>
                <div class="stat-label">About Profile</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $counts['skills']; ?></div>
                <div class="stat-label">Skills Added</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $counts['projects']; ?></div>
                <div class="stat-label">Projects</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $counts['education']; ?></div>
                <div class="stat-label">Education</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $counts['certifications']; ?></div>
                <div class="stat-label">Certifications</div>
            </div>
        </div>

        <!-- About Section -->
        <div class="admin-section">
            <div class="section-header">
                <h2>👤 About You</h2>
                <a href="resume-about.php" class="btn btn-primary">
                    <i class="fas fa-edit"></i> <?php echo $counts['about'] > 0 ? 'Edit' : 'Create'; ?>
                </a>
            </div>
            <?php if ($counts['about'] > 0): ?>
                <p style="color: #666; margin-bottom: 15px;">✓ Your about profile is created. Click "Edit" to update your information.</p>
            <?php else: ?>
                <p style="color: #666; margin-bottom: 15px;">Create your about profile to get started.</p>
            <?php endif; ?>
        </div>

        <!-- Skills Section -->
        <div class="admin-section">
            <div class="section-header">
                <h2>💻 Technical Skills</h2>
                <a href="resume-skills.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Skill
                </a>
            </div>
            <?php if ($counts['skills'] > 0): ?>
                <p style="color: #666; margin-bottom: 15px;">✓ You have <?php echo $counts['skills']; ?> skill(s) added.</p>
            <?php else: ?>
                <p style="color: #666; margin-bottom: 15px;">Add your technical skills to showcase your expertise.</p>
            <?php endif; ?>
            <a href="resume-skills-manage.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-list"></i> Manage Skills
            </a>
        </div>

        <!-- Projects Section -->
        <div class="admin-section">
            <div class="section-header">
                <h2>🚀 Projects</h2>
                <a href="resume-projects.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Project
                </a>
            </div>
            <?php if ($counts['projects'] > 0): ?>
                <p style="color: #666; margin-bottom: 15px;">✓ You have <?php echo $counts['projects']; ?> project(s) added.</p>
            <?php else: ?>
                <p style="color: #666; margin-bottom: 15px;">Showcase your projects with descriptions and links.</p>
            <?php endif; ?>
            <a href="resume-projects-manage.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-list"></i> Manage Projects
            </a>
        </div>

        <!-- Education Section -->
        <div class="admin-section">
            <div class="section-header">
                <h2>🎓 Education</h2>
                <a href="resume-education.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Education
                </a>
            </div>
            <?php if ($counts['education'] > 0): ?>
                <p style="color: #666; margin-bottom: 15px;">✓ You have <?php echo $counts['education']; ?> education record(s).</p>
            <?php else: ?>
                <p style="color: #666; margin-bottom: 15px;">Add your educational background and degrees.</p>
            <?php endif; ?>
            <a href="resume-education-manage.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-list"></i> Manage Education
            </a>
        </div>

        <!-- Certifications Section -->
        <div class="admin-section">
            <div class="section-header">
                <h2>🏆 Certifications</h2>
                <a href="resume-certifications.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Certification
                </a>
            </div>
            <?php if ($counts['certifications'] > 0): ?>
                <p style="color: #666; margin-bottom: 15px;">✓ You have <?php echo $counts['certifications']; ?> certification(s).</p>
            <?php else: ?>
                <p style="color: #666; margin-bottom: 15px;">Add your professional certifications and credentials.</p>
            <?php endif; ?>
            <a href="resume-certifications-manage.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-list"></i> Manage Certifications
            </a>
        </div>

        <!-- Quick Links -->
        <div class="admin-section">
            <h2 style="margin-bottom: 20px;">⚡ Quick Actions</h2>
            <div class="quick-links">
                <a href="resume-about.php" class="quick-link">
                    <i class="fas fa-user"></i>
                    About Profile
                </a>
                <a href="resume-skills.php" class="quick-link">
                    <i class="fas fa-code"></i>
                    Add Skills
                </a>
                <a href="resume-projects.php" class="quick-link">
                    <i class="fas fa-folder"></i>
                    Add Projects
                </a>
                <a href="resume-education.php" class="quick-link">
                    <i class="fas fa-graduation-cap"></i>
                    Add Education
                </a>
                <a href="resume-certifications.php" class="quick-link">
                    <i class="fas fa-certificate"></i>
                    Add Certifications
                </a>
                <a href="resume.php?user=<?php echo $user_id; ?>" class="quick-link" target="_blank">
                    <i class="fas fa-eye"></i>
                    Preview Resume
                </a>
            </div>
        </div>

        <!-- Help Section -->
        <div class="admin-section">
            <h2 style="margin-bottom: 20px;">❓ Help & Information</h2>
            <div class="feature-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-user-circle"></i></div>
                    <h3>About Profile</h3>
                    <p>Create your profile with personal information, interests, and strengths.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-code"></i></div>
                    <h3>Technical Skills</h3>
                    <p>Add programming languages, frameworks, and tools you know.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-project-diagram"></i></div>
                    <h3>Projects</h3>
                    <p>Showcase your projects with images, descriptions, and links.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-school"></i></div>
                    <h3>Education</h3>
                    <p>List your degrees, schools, and graduation years.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-award"></i></div>
                    <h3>Certifications</h3>
                    <p>Display professional certifications and credentials.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-eye"></i></div>
                    <h3>Preview</h3>
                    <p>Preview your portfolio before sharing it with others.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
