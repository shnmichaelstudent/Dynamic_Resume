<?php
// resume.php - Static resume/portfolio website
// This version displays resume content from the database

require_once 'config.php';
require_once 'functions.php';

// Get the user ID from URL parameter (default to 1 for static view)
$user_id = isset($_GET['user']) ? (int)$_GET['user'] : 1;

// Fetch user information
$user = getUserById($user_id);

if (!$user) {
    $user = ['id' => 1, 'first_name' => 'John', 'last_name' => 'Doe', 'username' => 'johndoe', 'email' => 'john@example.com'];
}

// Fetch about information
$about_query = $conn->prepare("SELECT * FROM about WHERE user_id = ?");
$about_query->bind_param("i", $user_id);
$about_query->execute();
$about = $about_query->get_result()->fetch_assoc();
$about_query->close();

if (!$about) {
    $about = [
        'full_name' => $user['first_name'] . ' ' . $user['last_name'],
        'title' => 'Full Stack Web Developer',
        'bio' => 'Passionate software engineer with expertise in building scalable web applications.',
        'profile_image' => 'https://via.placeholder.com/300?text=' . urlencode($user['first_name']),
        'interests' => 'Web Development, Machine Learning, Cloud Computing',
        'strengths' => 'Problem Solving, Team Collaboration, Quick Learner',
        'talents' => 'Programming, UI/UX Design, Database Management'
    ];
}

// Fetch technical skills
$skills_query = $conn->prepare("SELECT * FROM technical_skills WHERE user_id = ? ORDER BY skill_category, proficiency_level DESC");
$skills_query->bind_param("i", $user_id);
$skills_query->execute();
$skills_result = $skills_query->get_result();
$skills = [];
$skill_categories = [];
while ($skill = $skills_result->fetch_assoc()) {
    $skills[] = $skill;
    if (!in_array($skill['skill_category'], $skill_categories)) {
        $skill_categories[] = $skill['skill_category'];
    }
}
$skills_query->close();

// Fetch projects
$projects_query = $conn->prepare("SELECT * FROM projects WHERE user_id = ? ORDER BY start_date DESC");
$projects_query->bind_param("i", $user_id);
$projects_query->execute();
$projects = $projects_query->get_result()->fetch_all(MYSQLI_ASSOC);
$projects_query->close();

// Fetch education
$education_query = $conn->prepare("SELECT * FROM education WHERE user_id = ? ORDER BY graduation_date DESC");
$education_query->bind_param("i", $user_id);
$education_query->execute();
$education = $education_query->get_result()->fetch_all(MYSQLI_ASSOC);
$education_query->close();

// Fetch certifications
$certifications_query = $conn->prepare("SELECT * FROM certifications WHERE user_id = ? ORDER BY issue_date DESC");
$certifications_query->bind_param("i", $user_id);
$certifications_query->execute();
$certifications = $certifications_query->get_result()->fetch_all(MYSQLI_ASSOC);
$certifications_query->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($about['full_name'] ?? 'Portfolio'); ?> - Resume Portfolio</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --accent: #f093fb;
            --dark: #1a1a2e;
            --light: #f5f5f5;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--dark);
            line-height: 1.6;
            background: var(--light);
        }

        /* Header & Navigation */
        header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            padding: 40px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        nav {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 30px;
        }

        nav a {
            color: var(--white);
            text-decoration: none;
            transition: opacity 0.3s;
        }

        nav a:hover {
            opacity: 0.8;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            padding: 60px 20px;
            text-align: center;
        }

        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
        }

        .hero-text h1 {
            font-size: 48px;
            margin-bottom: 10px;
        }

        .hero-text h2 {
            font-size: 28px;
            font-weight: 300;
            margin-bottom: 20px;
            color: rgba(255, 255, 255, 0.9);
        }

        .hero-image {
            text-align: center;
        }

        .hero-image img {
            width: 250px;
            height: 250px;
            border-radius: 50%;
            border: 5px solid var(--white);
            object-fit: cover;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .bio-text {
            font-size: 18px;
            margin: 20px 0;
            line-height: 1.8;
        }

        /* Section Styles */
        section {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
        }

        section h2 {
            font-size: 36px;
            margin-bottom: 30px;
            color: var(--dark);
            position: relative;
            padding-bottom: 15px;
        }

        section h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border-radius: 2px;
        }

        /* About Section */
        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 30px;
        }

        .about-card {
            background: var(--white);
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .about-card h3 {
            color: var(--primary);
            margin-bottom: 15px;
            font-size: 18px;
        }

        .about-card p {
            color: #666;
            line-height: 1.8;
        }

        /* Skills Section */
        .skills-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .skill-category {
            background: var(--white);
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .skill-category h3 {
            color: var(--primary);
            margin-bottom: 20px;
            font-size: 18px;
            border-bottom: 2px solid var(--primary);
            padding-bottom: 10px;
        }

        .skill-item {
            margin-bottom: 15px;
        }

        .skill-name {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .skill-level {
            background: #e0e0e0;
            height: 8px;
            border-radius: 4px;
            overflow: hidden;
        }

        .skill-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border-radius: 4px;
        }

        .proficiency {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }

        /* Projects Section */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .project-card {
            background: var(--white);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .project-image {
            width: 100%;
            height: 220px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 48px;
            position: relative;
            overflow: hidden;
        }

        .project-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .project-card:hover .project-image img {
            transform: scale(1.05);
        }

        .project-content {
            padding: 25px;
        }

        .project-content h3 {
            color: var(--dark);
            margin-bottom: 10px;
            font-size: 20px;
        }

        .project-description {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .project-tech {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 15px;
        }

        .tech-badge {
            background: #f0f0f0;
            color: var(--primary);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .project-links {
            display: flex;
            gap: 10px;
        }

        .project-links a {
            flex: 1;
            padding: 10px;
            background: var(--primary);
            color: var(--white);
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
            font-size: 14px;
            transition: background 0.3s;
        }

        .project-links a:hover {
            background: var(--secondary);
        }

        /* Education & Certifications */
        .timeline {
            position: relative;
            margin-top: 30px;
        }

        .timeline-item {
            background: var(--white);
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-left: 4px solid var(--primary);
        }

        .timeline-item h3 {
            color: var(--dark);
            margin-bottom: 5px;
            font-size: 18px;
        }

        .timeline-item .institution {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 10px;
        }

        .timeline-item .date {
            color: #999;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .timeline-item p {
            color: #666;
            line-height: 1.6;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: var(--white);
            text-align: center;
            padding: 30px 20px;
            margin-top: 60px;
        }

        .social-links {
            margin: 20px 0;
        }

        .social-links a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: var(--primary);
            color: var(--white);
            border-radius: 50%;
            text-decoration: none;
            margin: 0 10px;
            line-height: 40px;
            transition: background 0.3s;
        }

        .social-links a:hover {
            background: var(--secondary);
        }

        /* Admin Button */
        .admin-button {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--primary);
            color: var(--white);
            padding: 15px 25px;
            border-radius: 50px;
            text-decoration: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s;
            font-weight: 600;
        }

        .admin-button:hover {
            background: var(--secondary);
            transform: scale(1.05);
        }

        /* Responsive */
        @media (max-width: 768px) {
            nav ul {
                gap: 15px;
            }

            .hero-content {
                grid-template-columns: 1fr;
            }

            .hero-text h1 {
                font-size: 32px;
            }

            .about-grid {
                grid-template-columns: 1fr;
            }

            .projects-grid {
                grid-template-columns: 1fr;
            }

            section h2 {
                font-size: 28px;
            }
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px;
            background: var(--white);
            border-radius: 10px;
            color: #999;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 20px;
            color: #ddd;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <header>
        <nav>
            <div class="logo">📋 Portfolio</div>
            <ul>
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#education">Education</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <!-- Print Resume Button -->
    <div style="text-align:right; margin: 20px 40px 0 0;">
        <button class="btn btn-info" onclick="window.print()" style="padding:10px 24px; font-size:16px; border-radius:6px; cursor:pointer;">
            🖨️ Print Resume
        </button>
    </div>

    <!-- Hero Section -->
    <section id="hero" class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h1><?php echo htmlspecialchars($about['full_name'] ?? 'Your Name'); ?></h1>
                <h2><?php echo htmlspecialchars($about['title'] ?? 'Your Title'); ?></h2>
                <p class="bio-text"><?php echo htmlspecialchars($about['bio'] ?? 'Your bio here'); ?></p>
            </div>
            <div class="hero-image">
                <img src="<?php echo htmlspecialchars($about['profile_image'] ?? 'https://via.placeholder.com/300'); ?>" alt="Profile">
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about">
        <h2>About Me</h2>
        <div class="about-grid">
            <div class="about-card">
                <h3>🎯 Strengths</h3>
                <p><?php echo htmlspecialchars($about['strengths'] ?? 'Your strengths here'); ?></p>
            </div>
            <div class="about-card">
                <h3>⚡ Talents</h3>
                <p><?php echo htmlspecialchars($about['talents'] ?? 'Your talents here'); ?></p>
            </div>
            <div class="about-card">
                <h3>💡 Interests</h3>
                <p><?php echo htmlspecialchars($about['interests'] ?? 'Your interests here'); ?></p>
            </div>
            <div class="about-card">
                <h3>🎯 Life Motto</h3>
                <p><?php echo htmlspecialchars($about['life_motto'] ?? 'Your motto here'); ?></p>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills">
        <h2>Technical Skills</h2>
        <?php if (!empty($skills)): ?>
            <div class="skills-container">
                <?php
                $grouped_skills = [];
                foreach ($skills as $skill) {
                    $category = $skill['skill_category'];
                    if (!isset($grouped_skills[$category])) {
                        $grouped_skills[$category] = [];
                    }
                    $grouped_skills[$category][] = $skill;
                }
                
                foreach ($grouped_skills as $category => $category_skills):
                ?>
                    <div class="skill-category">
                        <h3><?php echo htmlspecialchars($category); ?></h3>
                        <?php foreach ($category_skills as $skill): ?>
                            <div class="skill-item">
                                <div class="skill-name"><?php echo htmlspecialchars($skill['skill_name']); ?></div>
                                <div class="skill-level">
                                    <div class="skill-bar" style="width: <?php 
                                        $proficiency_map = ['Beginner' => 25, 'Intermediate' => 50, 'Advanced' => 75, 'Expert' => 100];
                                        echo $proficiency_map[$skill['proficiency_level']] ?? 50;
                                    ?>%"></div>
                                </div>
                                <div class="proficiency"><?php echo htmlspecialchars($skill['proficiency_level']); ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-code"></i>
                <p>No skills added yet</p>
            </div>
        <?php endif; ?>
    </section>

    <!-- Projects Section -->
    <section id="projects">
        <h2>Projects</h2>
        <?php if (!empty($projects)): ?>
            <div class="projects-grid">
                <?php foreach ($projects as $project): ?>
                    <div class="project-card">
                        <div class="project-image">
                            <?php if (!empty($project['project_image'])): ?>
                                <img src="<?php echo htmlspecialchars($project['project_image']); ?>" alt="<?php echo htmlspecialchars($project['project_name']); ?>" style="width: 100%; height: 200px; object-fit: cover;">
                            <?php else: ?>
                                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-project-diagram" style="font-size: 48px; color: white;"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="project-content">
                            <h3><?php echo htmlspecialchars($project['project_name']); ?></h3>
                            <p class="project-description"><?php echo htmlspecialchars(substr($project['description'], 0, 150)) . '...'; ?></p>
                            <div class="project-tech">
                                <?php 
                                $techs = explode(',', $project['technologies_used'] ?? '');
                                foreach (array_slice($techs, 0, 3) as $tech):
                                ?>
                                    <span class="tech-badge"><?php echo htmlspecialchars(trim($tech)); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div class="project-links">
                                <?php if (!empty($project['project_url'])): ?>
                                    <a href="<?php echo htmlspecialchars($project['project_url']); ?>" target="_blank">🔗 Visit Project</a>
                                <?php endif; ?>
                                <?php if (!empty($project['github_url'])): ?>
                                    <a href="<?php echo htmlspecialchars($project['github_url']); ?>" target="_blank">💻 GitHub</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-folder"></i>
                <p>No projects added yet</p>
            </div>
        <?php endif; ?>
    </section>

    <!-- Education Section -->
    <section id="education">
        <h2>Education & Certifications</h2>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
            <div>
                <h3 style="color: var(--primary); margin-bottom: 20px; font-size: 20px;">🎓 Education</h3>
                <div class="timeline">
                    <?php if (!empty($education)): ?>
                        <?php foreach ($education as $edu): ?>
                            <div class="timeline-item">
                                <h3><?php echo htmlspecialchars($edu['degree_level'] . ' in ' . $edu['field_of_study']); ?></h3>
                                <div class="institution"><?php echo htmlspecialchars($edu['institution_name']); ?></div>
                                <div class="date"><?php echo date('Y', strtotime($edu['graduation_date'])); ?></div>
                                <?php if (!empty($edu['gpa'])): ?>
                                    <p><strong>GPA:</strong> <?php echo htmlspecialchars($edu['gpa']); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($edu['description'])): ?>
                                    <p><?php echo htmlspecialchars($edu['description']); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <p>No education added yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div>
                <h3 style="color: var(--primary); margin-bottom: 20px; font-size: 20px;">🏆 Certifications</h3>
                <div class="timeline">
                    <?php if (!empty($certifications)): ?>
                        <?php foreach ($certifications as $cert): ?>
                            <div class="timeline-item">
                                <h3><?php echo htmlspecialchars($cert['certification_name']); ?></h3>
                                <div class="institution"><?php echo htmlspecialchars($cert['issuer']); ?></div>
                                <div class="date"><?php echo date('F Y', strtotime($cert['issue_date'])); ?></div>
                                <?php if (!empty($cert['credential_url'])): ?>
                                    <p><a href="<?php echo htmlspecialchars($cert['credential_url']); ?>" target="_blank" style="color: var(--primary);">View Credential →</a></p>
                                <?php endif; ?>
                                <?php if (!empty($cert['description'])): ?>
                                    <p><?php echo htmlspecialchars($cert['description']); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <p>No certifications added yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <h3>Let's Connect</h3>
        <div class="social-links">
            <a href="https://linkedin.com" target="_blank" title="LinkedIn"><i class="fab fa-linkedin"></i></a>
            <a href="https://github.com" target="_blank" title="GitHub"><i class="fab fa-github"></i></a>
            <a href="https://twitter.com" target="_blank" title="Twitter"><i class="fab fa-twitter"></i></a>
            <a href="mailto:contact@example.com" title="Email"><i class="fas fa-envelope"></i></a>
        </div>
        <p><?php echo htmlspecialchars($about['full_name'] ?? 'Portfolio'); ?> © 2025 | All Rights Reserved</p>
    </footer>

    <!-- Admin Button -->
    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user_id): ?>
        <a href="resume-admin.php" class="admin-button">
            <i class="fas fa-edit"></i> Edit Resume
        </a>
    <?php endif; ?>
</body>
</html>
