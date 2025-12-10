<?php
require_once 'session_check.php';
require_once 'config.php';
require_once 'functions.php';

$user_id = $_SESSION['user_id'];
$user = getUserById($user_id);
$success = '';
$error = '';

// Fetch existing about data
$about_query = $conn->prepare("SELECT * FROM about WHERE user_id = ?");
$about_query->bind_param("i", $user_id);
$about_query->execute();
$about = $about_query->get_result()->fetch_assoc();
$about_query->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = sanitize($_POST['full_name'] ?? '');
    $title = sanitize($_POST['title'] ?? '');
    $bio = sanitize($_POST['bio'] ?? '');
    $interests = sanitize($_POST['interests'] ?? '');
    $inspiration = sanitize($_POST['inspiration'] ?? '');
    $life_motto = sanitize($_POST['life_motto'] ?? '');
    $bucket_list = sanitize($_POST['bucket_list'] ?? '');
    $strengths = sanitize($_POST['strengths'] ?? '');
    $weaknesses = sanitize($_POST['weaknesses'] ?? '');
    $talents = sanitize($_POST['talents'] ?? '');
    $greatest_fear = sanitize($_POST['greatest_fear'] ?? '');
    $profile_image = $about['profile_image'] ?? '';

    // Handle image upload
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $file = $_FILES['profile_image'];
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (in_array($file['type'], $allowed) && $file['size'] < 5000000) {
            $uploads_dir = __DIR__ . '/uploads';
            if (!is_dir($uploads_dir)) mkdir($uploads_dir, 0755, true);
            
            $filename = 'profile_' . $user_id . '_' . time() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
            $filepath = $uploads_dir . '/' . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                $profile_image = 'uploads/' . $filename;
            }
        }
    }

    // Check if about already exists
    if ($about) {
        // Update
        $sql = "UPDATE about SET full_name=?, title=?, bio=?, interests=?, inspiration=?, life_motto=?, bucket_list=?, strengths=?, weaknesses=?, talents=?, greatest_fear=?, profile_image=? WHERE user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssssssi", $full_name, $title, $bio, $interests, $inspiration, $life_motto, $bucket_list, $strengths, $weaknesses, $talents, $greatest_fear, $profile_image, $user_id);
        
        if ($stmt->execute()) {
            $success = "Profile updated successfully!";
            // Refresh about data
            $about_query = $conn->prepare("SELECT * FROM about WHERE user_id = ?");
            $about_query->bind_param("i", $user_id);
            $about_query->execute();
            $about = $about_query->get_result()->fetch_assoc();
            $about_query->close();
        } else {
            $error = "Error updating profile: " . $conn->error;
        }
        $stmt->close();
    } else {
        // Insert
        $sql = "INSERT INTO about (user_id, full_name, title, bio, interests, inspiration, life_motto, bucket_list, strengths, weaknesses, talents, greatest_fear, profile_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssssssssss", $user_id, $full_name, $title, $bio, $interests, $inspiration, $life_motto, $bucket_list, $strengths, $weaknesses, $talents, $greatest_fear, $profile_image);
        
        if ($stmt->execute()) {
            $success = "Profile created successfully!";
            // Refresh about data
            $about_query = $conn->prepare("SELECT * FROM about WHERE user_id = ?");
            $about_query->bind_param("i", $user_id);
            $about_query->execute();
            $about = $about_query->get_result()->fetch_assoc();
            $about_query->close();
        } else {
            $error = "Error creating profile: " . $conn->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $about ? 'Edit' : 'Create'; ?> About Profile - Resume Admin</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --dark: #1a1a2e;
            --light: #f5f5f5;
            --white: #ffffff;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--light);
        }

        .admin-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            padding: 20px 0;
            margin-bottom: 30px;
        }

        .admin-header-content {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-header h1 {
            font-size: 28px;
        }

        .back-btn {
            color: var(--white);
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .form-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 20px 40px;
        }

        .form-section {
            background: var(--white);
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .form-section h3 {
            color: var(--primary);
            margin-bottom: 20px;
            font-size: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--light);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark);
            font-weight: 600;
        }

        input[type="text"],
        input[type="file"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 14px;
        }

        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .profile-preview {
            margin-top: 15px;
            text-align: center;
        }

        .profile-preview img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        button {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-submit {
            background: var(--primary);
            color: var(--white);
        }

        .btn-submit:hover {
            background: var(--secondary);
        }

        .btn-back {
            background: #6c757d;
            color: var(--white);
        }

        .btn-back:hover {
            background: #5a6268;
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left-color: #28a745;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left-color: #dc3545;
        }

        .help-text {
            font-size: 13px;
            color: #999;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .form-buttons {
                flex-direction: column;
            }

            button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="admin-header">
        <div class="admin-header-content">
            <h1>👤 <?php echo $about ? 'Edit' : 'Create'; ?> About Profile</h1>
            <a href="resume-admin.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <!-- Form -->
    <div class="form-container">
        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <!-- Basic Information -->
            <div class="form-section">
                <h3>Basic Information</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($about['full_name'] ?? ''); ?>" required>
                        <div class="help-text">Your full name as it appears on your resume</div>
                    </div>

                    <div class="form-group">
                        <label for="title">Professional Title *</label>
                        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($about['title'] ?? ''); ?>" placeholder="e.g., Full Stack Developer">
                        <div class="help-text">Your current professional title or role</div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="bio">Professional Bio *</label>
                    <textarea id="bio" name="bio" required><?php echo htmlspecialchars($about['bio'] ?? ''); ?></textarea>
                    <div class="help-text">A brief summary of your professional background and expertise</div>
                </div>

                <div class="form-group">
                    <label for="profile_image">Profile Image</label>
                    <input type="file" id="profile_image" name="profile_image" accept="image/*">
                    <div class="help-text">Upload a profile picture (JPG, PNG, GIF or WebP). Max 5MB.</div>
                    <?php if (!empty($about['profile_image'])): ?>
                        <div class="profile-preview">
                            <p style="margin-bottom: 10px; color: #666;">Current Image:</p>
                            <img src="<?php echo htmlspecialchars($about['profile_image']); ?>" alt="Profile">
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- About You -->
            <div class="form-section">
                <h3>About You</h3>

                <div class="form-group">
                    <label for="strengths">Strengths</label>
                    <textarea id="strengths" name="strengths"><?php echo htmlspecialchars($about['strengths'] ?? ''); ?></textarea>
                    <div class="help-text">Your key strengths and capabilities</div>
                </div>

                <div class="form-group">
                    <label for="weaknesses">Weaknesses</label>
                    <textarea id="weaknesses" name="weaknesses"><?php echo htmlspecialchars($about['weaknesses'] ?? ''); ?></textarea>
                    <div class="help-text">Areas you're working to improve</div>
                </div>

                <div class="form-group">
                    <label for="talents">Talents</label>
                    <textarea id="talents" name="talents"><?php echo htmlspecialchars($about['talents'] ?? ''); ?></textarea>
                    <div class="help-text">Your natural talents and abilities</div>
                </div>

                <div class="form-group">
                    <label for="interests">Interests</label>
                    <textarea id="interests" name="interests"><?php echo htmlspecialchars($about['interests'] ?? ''); ?></textarea>
                    <div class="help-text">Your interests in technology, projects, etc.</div>
                </div>
            </div>

            <!-- Personal Information -->
            <div class="form-section">
                <h3>Personal Information</h3>

                <div class="form-group">
                    <label for="life_motto">Life Motto</label>
                    <input type="text" id="life_motto" name="life_motto" value="<?php echo htmlspecialchars($about['life_motto'] ?? ''); ?>" placeholder="e.g., Continuous Learning">
                    <div class="help-text">A motto or philosophy that guides you</div>
                </div>

                <div class="form-group">
                    <label for="inspiration">Greatest Inspiration</label>
                    <textarea id="inspiration" name="inspiration"><?php echo htmlspecialchars($about['inspiration'] ?? ''); ?></textarea>
                    <div class="help-text">What or who inspires you the most</div>
                </div>

                <div class="form-group">
                    <label for="bucket_list">Bucket List Items</label>
                    <textarea id="bucket_list" name="bucket_list"><?php echo htmlspecialchars($about['bucket_list'] ?? ''); ?></textarea>
                    <div class="help-text">Things you want to achieve or accomplish</div>
                </div>

                <div class="form-group">
                    <label for="greatest_fear">Greatest Fear</label>
                    <input type="text" id="greatest_fear" name="greatest_fear" value="<?php echo htmlspecialchars($about['greatest_fear'] ?? ''); ?>">
                    <div class="help-text">What challenges you most</div>
                </div>
            </div>

            <!-- Form Buttons -->
            <div class="form-buttons">
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> <?php echo $about ? 'Update Profile' : 'Create Profile'; ?>
                </button>
                <a href="resume-admin.php" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</body>
</html>
