<?php
// setup_resume_db.php - Creates resume-related tables in the database
// Run this script once to create all necessary tables

require_once 'config.php';

$tables_created = [];
$errors = [];

// 1. Create About table
$sql_about = "CREATE TABLE IF NOT EXISTS about (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    title VARCHAR(100),
    bio TEXT,
    interests TEXT,
    inspiration TEXT,
    life_motto VARCHAR(255),
    bucket_list TEXT,
    strengths TEXT,
    weaknesses TEXT,
    talents TEXT,
    greatest_fear TEXT,
    profile_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_about (user_id)
)";

if ($conn->query($sql_about) === TRUE) {
    $tables_created[] = "about";
} else {
    $errors[] = "Error creating about table: " . $conn->error;
}

// 2. Create Technical Skills table
$sql_skills = "CREATE TABLE IF NOT EXISTS technical_skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    skill_category VARCHAR(100) NOT NULL,
    skill_name VARCHAR(100) NOT NULL,
    proficiency_level ENUM('Beginner', 'Intermediate', 'Advanced', 'Expert') DEFAULT 'Intermediate',
    years_experience INT,
    description TEXT,
    icon_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    KEY idx_user_category (user_id, skill_category)
)";

if ($conn->query($sql_skills) === TRUE) {
    $tables_created[] = "technical_skills";
} else {
    $errors[] = "Error creating technical_skills table: " . $conn->error;
}

// 3. Create Projects table
$sql_projects = "CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    project_name VARCHAR(150) NOT NULL,
    description TEXT,
    technologies_used TEXT,
    project_url VARCHAR(255),
    github_url VARCHAR(255),
    start_date DATE,
    end_date DATE,
    project_image VARCHAR(255),
    is_featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    KEY idx_user_featured (user_id, is_featured)
)";

if ($conn->query($sql_projects) === TRUE) {
    $tables_created[] = "projects";
} else {
    $errors[] = "Error creating projects table: " . $conn->error;
}

// 4. Create Education table
$sql_education = "CREATE TABLE IF NOT EXISTS education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    institution_name VARCHAR(150) NOT NULL,
    degree_level VARCHAR(100),
    field_of_study VARCHAR(100),
    graduation_date DATE,
    gpa DECIMAL(3,2),
    description TEXT,
    school_logo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    KEY idx_user_date (user_id, graduation_date)
)";

if ($conn->query($sql_education) === TRUE) {
    $tables_created[] = "education";
} else {
    $errors[] = "Error creating education table: " . $conn->error;
}

// 5. Create Certifications table
$sql_certifications = "CREATE TABLE IF NOT EXISTS certifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    certification_name VARCHAR(150) NOT NULL,
    issuer VARCHAR(100),
    issue_date DATE,
    expiration_date DATE,
    credential_id VARCHAR(100),
    credential_url VARCHAR(255),
    description TEXT,
    certification_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    KEY idx_user_date (user_id, issue_date)
)";

if ($conn->query($sql_certifications) === TRUE) {
    $tables_created[] = "certifications";
} else {
    $errors[] = "Error creating certifications table: " . $conn->error;
}

// 6. Create Media/Images table for file management
$sql_media = "CREATE TABLE IF NOT EXISTS media (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    filename VARCHAR(255) NOT NULL,
    original_filename VARCHAR(255),
    file_path VARCHAR(255) NOT NULL,
    file_size INT,
    mime_type VARCHAR(50),
    content_type ENUM('profile', 'project', 'education', 'other') DEFAULT 'other',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    KEY idx_user_type (user_id, content_type)
)";

if ($conn->query($sql_media) === TRUE) {
    $tables_created[] = "media";
} else {
    $errors[] = "Error creating media table: " . $conn->error;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume Database Setup</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        h1 {
            color: #667eea;
            margin-bottom: 30px;
            text-align: center;
        }
        .success-item {
            background-color: #d4edda;
            color: #155724;
            padding: 10px 15px;
            margin: 10px 0;
            border-radius: 5px;
            border-left: 4px solid #28a745;
        }
        .error-item {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px 15px;
            margin: 10px 0;
            border-radius: 5px;
            border-left: 4px solid #dc3545;
        }
        .summary {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Resume Database Setup</h1>
        
        <h3>Tables Created:</h3>
        <?php foreach ($tables_created as $table): ?>
            <div class="success-item">✓ <?php echo ucfirst($table); ?> table created successfully</div>
        <?php endforeach; ?>

        <?php if (!empty($errors)): ?>
            <h3>Errors:</h3>
            <?php foreach ($errors as $error): ?>
                <div class="error-item">✗ <?php echo $error; ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="summary">
            <h3>Setup Complete!</h3>
            <p>Created <?php echo count($tables_created); ?> table(s) for resume management:</p>
            <ul style="text-align: left; display: inline-block;">
                <li>About (user profile info)</li>
                <li>Technical Skills</li>
                <li>Projects</li>
                <li>Education</li>
                <li>Certifications</li>
                <li>Media (image management)</li>
            </ul>
            <br>
            <a href="dashboard.php" class="btn">Go to Dashboard</a>
        </div>
    </div>
</body>
</html>
