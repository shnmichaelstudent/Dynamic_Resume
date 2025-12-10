<?php
require_once 'session_check.php';
require_once 'config.php';
require_once 'functions.php';

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';
$skill_id = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$edit_skill = null;

// Handle delete
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $sql = "DELETE FROM technical_skills WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $delete_id, $user_id);
    if ($stmt->execute()) {
        $success = "Skill deleted successfully!";
    }
    $stmt->close();
    header("Location: resume-skills-manage.php?success=1");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $skill_category = sanitize($_POST['skill_category'] ?? '');
    $skill_name = sanitize($_POST['skill_name'] ?? '');
    $proficiency_level = sanitize($_POST['proficiency_level'] ?? 'Intermediate');
    $years_experience = isset($_POST['years_experience']) ? (int)$_POST['years_experience'] : 0;
    $description = sanitize($_POST['description'] ?? '');

    if (empty($skill_name) || empty($skill_category)) {
        $error = "Skill name and category are required.";
    } else {
        if ($skill_id) {
            // Update
            $sql = "UPDATE technical_skills SET skill_category=?, skill_name=?, proficiency_level=?, years_experience=?, description=? WHERE id=? AND user_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssiii", $skill_category, $skill_name, $proficiency_level, $years_experience, $description, $skill_id, $user_id);
        } else {
            // Insert
            $sql = "INSERT INTO technical_skills (user_id, skill_category, skill_name, proficiency_level, years_experience, description) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("issssi", $user_id, $skill_category, $skill_name, $proficiency_level, $years_experience, $description);
        }

        if ($stmt->execute()) {
            $success = $skill_id ? "Skill updated successfully!" : "Skill added successfully!";
            $skill_id = null;
        } else {
            $error = "Error saving skill: " . $conn->error;
        }
        $stmt->close();
    }
}

// Fetch skill for editing
if ($skill_id) {
    $sql = "SELECT * FROM technical_skills WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $skill_id, $user_id);
    $stmt->execute();
    $edit_skill = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Fetch all skills
$sql = "SELECT * FROM technical_skills WHERE user_id = ? ORDER BY skill_category, proficiency_level DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$skills = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Group skills by category
$grouped_skills = [];
foreach ($skills as $skill) {
    $cat = $skill['skill_category'];
    if (!isset($grouped_skills[$cat])) {
        $grouped_skills[$cat] = [];
    }
    $grouped_skills[$cat][] = $skill;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Technical Skills - Resume Admin</title>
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
            max-width: 1100px;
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

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px 40px;
        }

        .two-column {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
        }

        .form-container {
            background: var(--white);
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            height: fit-content;
        }

        .form-container h3 {
            color: var(--primary);
            margin-bottom: 20px;
            font-size: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: var(--dark);
            font-weight: 600;
            font-size: 14px;
        }

        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 14px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        button {
            flex: 1;
            padding: 10px;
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

        .btn-cancel {
            background: #ddd;
            color: var(--dark);
        }

        .btn-cancel:hover {
            background: #ccc;
        }

        .skills-list {
            background: var(--white);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .skills-list h3 {
            background: var(--light);
            padding: 15px 20px;
            margin: 0;
            color: var(--dark);
            font-size: 16px;
            border-bottom: 1px solid #ddd;
        }

        .skill-group {
            margin-bottom: 20px;
            padding: 20px;
            border-bottom: 1px solid #ddd;
        }

        .skill-group:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .skill-group-title {
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 15px;
            font-size: 16px;
        }

        .skill-item {
            background: var(--light);
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .skill-info {
            flex: 1;
        }

        .skill-name {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .skill-details {
            font-size: 12px;
            color: #999;
        }

        .skill-level {
            display: inline-block;
            background: var(--primary);
            color: var(--white);
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            margin-right: 10px;
        }

        .skill-actions {
            display: flex;
            gap: 5px;
        }

        .btn-icon {
            width: 30px;
            height: 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
        }

        .btn-edit {
            background: #ffc107;
            color: var(--dark);
        }

        .btn-edit:hover {
            background: #ffb300;
        }

        .btn-delete {
            background: #dc3545;
            color: var(--white);
        }

        .btn-delete:hover {
            background: #c82333;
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

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            color: #ddd;
        }

        @media (max-width: 768px) {
            .two-column {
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
            <h1>💻 Technical Skills Management</h1>
            <a href="resume-admin.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="container">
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

        <div class="two-column">
            <!-- Add/Edit Form -->
            <div class="form-container">
                <h3><?php echo $skill_id ? 'Edit' : 'Add'; ?> Skill</h3>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="skill_category">Category *</label>
                        <select id="skill_category" name="skill_category" required>
                            <option value="">Select Category</option>
                            <option value="Programming Languages" <?php echo isset($edit_skill) && $edit_skill['skill_category'] == 'Programming Languages' ? 'selected' : ''; ?>>Programming Languages</option>
                            <option value="Frameworks" <?php echo isset($edit_skill) && $edit_skill['skill_category'] == 'Frameworks' ? 'selected' : ''; ?>>Frameworks</option>
                            <option value="Tools & Technologies" <?php echo isset($edit_skill) && $edit_skill['skill_category'] == 'Tools & Technologies' ? 'selected' : ''; ?>>Tools & Technologies</option>
                            <option value="Databases" <?php echo isset($edit_skill) && $edit_skill['skill_category'] == 'Databases' ? 'selected' : ''; ?>>Databases</option>
                            <option value="Cloud & Infrastructure" <?php echo isset($edit_skill) && $edit_skill['skill_category'] == 'Cloud & Infrastructure' ? 'selected' : ''; ?>>Cloud & Infrastructure</option>
                            <option value="Other" <?php echo isset($edit_skill) && $edit_skill['skill_category'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="skill_name">Skill Name *</label>
                        <input type="text" id="skill_name" name="skill_name" value="<?php echo isset($edit_skill) ? htmlspecialchars($edit_skill['skill_name']) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="proficiency_level">Proficiency Level</label>
                        <select id="proficiency_level" name="proficiency_level">
                            <option value="Beginner" <?php echo isset($edit_skill) && $edit_skill['proficiency_level'] == 'Beginner' ? 'selected' : ''; ?>>Beginner</option>
                            <option value="Intermediate" <?php echo !isset($edit_skill) || $edit_skill['proficiency_level'] == 'Intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                            <option value="Advanced" <?php echo isset($edit_skill) && $edit_skill['proficiency_level'] == 'Advanced' ? 'selected' : ''; ?>>Advanced</option>
                            <option value="Expert" <?php echo isset($edit_skill) && $edit_skill['proficiency_level'] == 'Expert' ? 'selected' : ''; ?>>Expert</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="years_experience">Years of Experience</label>
                        <input type="number" id="years_experience" name="years_experience" value="<?php echo isset($edit_skill) ? htmlspecialchars($edit_skill['years_experience']) : '0'; ?>">
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description"><?php echo isset($edit_skill) ? htmlspecialchars($edit_skill['description']) : ''; ?></textarea>
                    </div>

                    <div class="form-buttons">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> <?php echo $skill_id ? 'Update' : 'Add'; ?> Skill
                        </button>
                        <?php if ($skill_id): ?>
                            <a href="resume-skills-manage.php" class="btn-cancel" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Skills List -->
            <div class="skills-list">
                <h3><i class="fas fa-list"></i> All Skills (<?php echo count($skills); ?>)</h3>
                
                <?php if (empty($skills)): ?>
                    <div class="empty-state">
                        <i class="fas fa-code"></i>
                        <p>No skills added yet. Add your first skill using the form on the left!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($grouped_skills as $category => $category_skills): ?>
                        <div class="skill-group">
                            <div class="skill-group-title"><?php echo htmlspecialchars($category); ?> (<?php echo count($category_skills); ?>)</div>
                            
                            <?php foreach ($category_skills as $skill): ?>
                                <div class="skill-item">
                                    <div class="skill-info">
                                        <div class="skill-name"><?php echo htmlspecialchars($skill['skill_name']); ?></div>
                                        <div class="skill-details">
                                            <span class="skill-level"><?php echo htmlspecialchars($skill['proficiency_level']); ?></span>
                                            <?php if ($skill['years_experience'] > 0): ?>
                                                <span><?php echo htmlspecialchars($skill['years_experience']); ?> year(s)</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="skill-actions">
                                        <a href="resume-skills-manage.php?edit=<?php echo $skill['id']; ?>" class="btn-icon btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="resume-skills-manage.php?delete=<?php echo $skill['id']; ?>" class="btn-icon btn-delete" onclick="return confirm('Delete this skill?');" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
