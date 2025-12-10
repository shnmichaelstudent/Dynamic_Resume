<?php
/**
 * Sample Data Initialization Script
 * Populates the database with demo data for testing and demonstration
 * 
 * Usage: Visit http://localhost/Webcites/finals_resume_2/sample_data.php
 * This will create a demo user with sample resume data
 */

require_once 'config.php';
require_once 'functions.php';

// Check if already populated (safety check)
$check = $conn->query("SELECT COUNT(*) as count FROM users WHERE username = 'demo'");
$result = $check->fetch_assoc();

if ($result['count'] > 0) {
    die('✅ Sample data already exists! Demo user: username=<strong>demo</strong>, password=<strong>demo123</strong><br><br>
         <a href="login.php">Go to Login Page</a> | 
         <a href="dashboard.php">Go to Dashboard</a> | 
         <a href="resume.php?user=1">View Sample Resume</a><br><br>
         To reset, run: <code>DELETE FROM users WHERE username="demo";</code> in phpMyAdmin');
}

// Create demo user
$username = 'demo';
$email = 'demo@example.com';
$password = password_hash('demo123', PASSWORD_DEFAULT);
$fullname = 'John Doe';

$sql = "INSERT INTO users (username, email, password, fullname) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $username, $email, $password, $fullname);

if (!$stmt->execute()) {
    die('Error creating demo user: ' . $conn->error);
}

$user_id = $conn->insert_id;
$stmt->close();

// Add sample about profile
$sql = "INSERT INTO about (user_id, full_name, title, bio, interests, inspiration, life_motto, bucket_list, strengths, weaknesses, talents, greatest_fear) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

$full_name = 'John Doe';
$title = 'Full Stack Web Developer';
$bio = 'Passionate about building beautiful and functional web applications. Love learning new technologies and solving complex problems.';
$interests = 'Web Development, Cloud Computing, Machine Learning, Photography';
$inspiration = 'Being inspired by innovative tech solutions that solve real-world problems and improve people\'s lives.';
$life_motto = 'Code today, inspire tomorrow';
$bucket_list = 'Build a million-user app, Contribute to open source, Travel to 20 countries';
$strengths = 'Problem-solving, Communication, Adaptability, Quick learner';
$weaknesses = 'Perfectionism, Over-committing, Time management';
$talents = 'Web development, Teaching, Design thinking, Project management';
$greatest_fear = 'Becoming complacent with my skills and falling behind in technology';

$stmt->bind_param("isssssssssss", $user_id, $full_name, $title, $bio, $interests, $inspiration, $life_motto, $bucket_list, $strengths, $weaknesses, $talents, $greatest_fear);

if (!$stmt->execute()) {
    die('Error creating about profile: ' . $conn->error);
}
$stmt->close();

// Add sample technical skills
$skills = [
    ['Programming Languages', 'PHP', 'Advanced', 5, 'Server-side web development'],
    ['Programming Languages', 'JavaScript', 'Advanced', 4, 'Frontend development and DOM manipulation'],
    ['Programming Languages', 'Python', 'Intermediate', 2, 'Data analysis and automation scripts'],
    ['Frameworks', 'Laravel', 'Intermediate', 3, 'PHP web framework'],
    ['Frameworks', 'React', 'Intermediate', 2, 'JavaScript UI library'],
    ['Databases', 'MySQL', 'Advanced', 5, 'Relational database management'],
    ['Databases', 'MongoDB', 'Beginner', 1, 'NoSQL database'],
    ['Tools & Technologies', 'Git', 'Advanced', 4, 'Version control system'],
    ['Tools & Technologies', 'Docker', 'Intermediate', 1, 'Containerization platform'],
    ['Cloud & Infrastructure', 'AWS', 'Intermediate', 2, 'Amazon Web Services'],
];

$sql = "INSERT INTO technical_skills (user_id, skill_category, skill_name, proficiency_level, years_experience, description) 
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

foreach ($skills as $skill) {
    $stmt->bind_param("isssis", $user_id, $skill[0], $skill[1], $skill[2], $skill[3], $skill[4]);
    if (!$stmt->execute()) {
        echo 'Warning: Could not add skill ' . $skill[1] . '<br>';
    }
}
$stmt->close();

// Add sample projects
$projects = [
    [
        'E-Commerce Platform',
        'Full-stack e-commerce application with product catalog, shopping cart, payment processing, and admin dashboard.',
        'PHP, MySQL, JavaScript, Bootstrap',
        'https://example.com/ecommerce',
        'https://github.com/demo/ecommerce-platform',
        1
    ],
    [
        'Portfolio Website',
        'Responsive personal portfolio website showcasing projects and resume with modern design.',
        'HTML5, CSS3, JavaScript, Responsive Design',
        'https://example.com/portfolio',
        'https://github.com/demo/portfolio-website',
        1
    ],
    [
        'Task Management App',
        'Web application for managing tasks and projects with real-time updates and team collaboration features.',
        'PHP, MySQL, AJAX, jQuery',
        'https://example.com/tasks',
        'https://github.com/demo/task-manager',
        0
    ],
    [
        'Weather Dashboard',
        'Interactive weather application using API integration to display real-time weather data.',
        'JavaScript, HTML5, CSS3, Weather API',
        'https://example.com/weather',
        'https://github.com/demo/weather-dashboard',
        0
    ],
];

$sql = "INSERT INTO projects (user_id, project_name, description, technologies_used, project_url, github_url, is_featured) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

foreach ($projects as $project) {
    $stmt->bind_param("isssssi", $user_id, $project[0], $project[1], $project[2], $project[3], $project[4], $project[5]);
    if (!$stmt->execute()) {
        echo 'Warning: Could not add project ' . $project[0] . '<br>';
    }
}
$stmt->close();

// Add sample education
$education_records = [
    [
        'State University',
        "Bachelor's Degree",
        'Computer Science',
        '2020-05-15',
        '3.8/4.0',
        'Dean\'s List, Computer Science Department Award, Relevant Coursework: Data Structures, Web Development, Database Design'
    ],
    [
        'Online Learning Platform',
        'Certification',
        'Full Stack Web Development Bootcamp',
        '2021-09-30',
        '',
        'Intensive 12-week bootcamp covering frontend and backend web development'
    ],
];

$sql = "INSERT INTO education (user_id, institution_name, degree_level, field_of_study, graduation_date, gpa, description) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

foreach ($education_records as $edu) {
    $stmt->bind_param("issssss", $user_id, $edu[0], $edu[1], $edu[2], $edu[3], $edu[4], $edu[5]);
    if (!$stmt->execute()) {
        echo 'Warning: Could not add education record ' . $edu[0] . '<br>';
    }
}
$stmt->close();

// Add sample certifications
$certifications = [
    [
        'AWS Certified Solutions Architect',
        'Amazon Web Services',
        '2022-06-15',
        '2025-06-15',
        'AWS-123456789',
        'https://aws.amazon.com/verification',
        'Associate level certification covering AWS services and architecture'
    ],
    [
        'Google Cloud Associate Cloud Engineer',
        'Google Cloud',
        '2022-03-10',
        '2024-03-10',
        'GCP-987654321',
        'https://cloud.google.com/certification',
        'Certification for deploying and managing applications on Google Cloud'
    ],
    [
        'PHP Developer Certification',
        'Zend Technologies',
        '2021-12-20',
        '',
        'PHP-555666777',
        'https://zend.com/certification',
        'Professional PHP development certification'
    ],
];

$sql = "INSERT INTO certifications (user_id, certification_name, issuer, issue_date, expiration_date, credential_id, credential_url, description) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

foreach ($certifications as $cert) {
    $stmt->bind_param("isssssss", $user_id, $cert[0], $cert[1], $cert[2], $cert[3], $cert[4], $cert[5], $cert[6]);
    if (!$stmt->execute()) {
        echo 'Warning: Could not add certification ' . $cert[0] . '<br>';
    }
}
$stmt->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sample Data Created - Resume System</title>
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --dark: #1a1a2e;
            --light: #f5f5f5;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, sans-serif;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            text-align: center;
        }
        
        .success-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        
        h1 {
            color: var(--dark);
            margin-bottom: 10px;
            font-size: 32px;
        }
        
        .subtitle {
            color: var(--secondary);
            margin-bottom: 30px;
            font-size: 18px;
        }
        
        .info-box {
            background: var(--light);
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
            border-left: 4px solid var(--primary);
        }
        
        .info-box h3 {
            color: var(--primary);
            margin-bottom: 10px;
        }
        
        .credentials {
            background: #f0f4ff;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
            font-family: 'Courier New', monospace;
            text-align: left;
        }
        
        .credential-item {
            margin: 8px 0;
            display: flex;
            justify-content: space-between;
        }
        
        .label {
            font-weight: 600;
            color: var(--primary);
        }
        
        .value {
            color: var(--dark);
        }
        
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .btn {
            flex: 1;
            min-width: 150px;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: transform 0.3s, box-shadow 0.3s;
            font-size: 14px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--secondary);
        }
        
        .btn-secondary {
            background: var(--light);
            color: var(--dark);
            border: 2px solid var(--primary);
        }
        
        .btn-secondary:hover {
            background: var(--primary);
            color: white;
        }
        
        .data-summary {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin: 20px 0;
        }
        
        .data-card {
            background: var(--light);
            padding: 15px;
            border-radius: 5px;
            text-align: center;
        }
        
        .data-number {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
        }
        
        .data-label {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        
        .next-steps {
            background: #e8f5e9;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
            border-left: 4px solid #4caf50;
        }
        
        .next-steps h3 {
            color: #2e7d32;
            margin-bottom: 10px;
        }
        
        .next-steps ol {
            margin-left: 20px;
            color: #333;
            line-height: 1.8;
        }
        
        .next-steps li {
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-icon">✅</div>
        <h1>Sample Data Created!</h1>
        <p class="subtitle">Demo account with resume content ready for testing</p>
        
        <div class="info-box">
            <h3>📝 Demo Account Credentials</h3>
            <div class="credentials">
                <div class="credential-item">
                    <span class="label">Username:</span>
                    <span class="value"><strong>demo</strong></span>
                </div>
                <div class="credential-item">
                    <span class="label">Password:</span>
                    <span class="value"><strong>demo123</strong></span>
                </div>
                <div class="credential-item">
                    <span class="label">Email:</span>
                    <span class="value"><strong>demo@example.com</strong></span>
                </div>
            </div>
        </div>
        
        <div class="data-summary">
            <div class="data-card">
                <div class="data-number">1</div>
                <div class="data-label">About Profile</div>
            </div>
            <div class="data-card">
                <div class="data-number">10</div>
                <div class="data-label">Skills Added</div>
            </div>
            <div class="data-card">
                <div class="data-number">4</div>
                <div class="data-label">Projects</div>
            </div>
            <div class="data-card">
                <div class="data-number">2</div>
                <div class="data-label">Education Records</div>
            </div>
            <div class="data-card">
                <div class="data-number">3</div>
                <div class="data-label">Certifications</div>
            </div>
        </div>
        
        <div class="next-steps">
            <h3>🚀 What to Do Next:</h3>
            <ol>
                <li><strong>Login</strong> with the credentials above</li>
                <li><strong>Browse</strong> the admin dashboard to see all content</li>
                <li><strong>View</strong> the public resume to see how it displays</li>
                <li><strong>Edit</strong> any content to test the editing functionality</li>
                <li><strong>Manage</strong> skills, projects, education, and certifications</li>
            </ol>
        </div>
        
        <div class="button-group">
            <a href="login.php" class="btn btn-primary">
                🔓 Login with Demo Account
            </a>
            <a href="resume.php?user=<?php echo $user_id; ?>" class="btn btn-secondary">
                👁️ View Public Resume
            </a>
        </div>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid var(--light); color: #999; font-size: 12px;">
            <p>To reset the demo data, run: <code>DELETE FROM users WHERE username='demo';</code> in phpMyAdmin</p>
        </div>
    </div>
</body>
</html>
