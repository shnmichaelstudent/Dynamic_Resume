<?php
require_once 'session_check.php';
require_once 'config.php';
require_once 'functions.php';

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';
$project_id = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$edit_project = null;

// Handle delete
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $sql = "SELECT project_image FROM projects WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $delete_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($result && !empty($result['project_image'])) {
        $image_path = 'uploads/' . $result['project_image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }

    $sql = "DELETE FROM projects WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $delete_id, $user_id);
    if ($stmt->execute()) {
        $success = "Project deleted successfully!";
    }
    $stmt->close();
    header("Location: resume-projects-manage.php?success=1");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $project_name = sanitize($_POST['project_name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $technologies_used = sanitize($_POST['technologies_used'] ?? '');
    $project_url = sanitize($_POST['project_url'] ?? '');
    $github_url = sanitize($_POST['github_url'] ?? '');
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    if (empty($project_name) || empty($description)) {
        $error = "Project name and description are required.";
    } else {
        $project_image = '';

        // Handle image upload
        if (isset($_FILES['project_image']) && $_FILES['project_image']['error'] == 0) {
            $file = $_FILES['project_image'];
            $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

            if (!in_array($file['type'], $allowed)) {
                $error = "Invalid image format. Allowed: JPG, PNG, GIF, WebP";
            } elseif ($file['size'] > 5000000) {
                $error = "Image size exceeds 5MB limit.";
            } else {
                if (!is_dir('uploads')) {
                    mkdir('uploads', 0755, true);
                }
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $project_image = 'project_' . $user_id . '_' . time() . '.' . $ext;
                $filepath = 'uploads/' . $project_image;
                move_uploaded_file($file['tmp_name'], $filepath);
            }
        } elseif ($project_id && isset($edit_project)) {
            $project_image = $edit_project['project_image'];
        }

        if (empty($error)) {
            if ($project_id) {
                // Update
                $sql = "UPDATE projects SET project_name=?, description=?, technologies_used=?, project_url=?, github_url=?, project_image=?, is_featured=? WHERE id=? AND user_id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssssiii", $project_name, $description, $technologies_used, $project_url, $github_url, $project_image, $is_featured, $project_id, $user_id);
            } else {
                // Insert
                $sql = "INSERT INTO projects (user_id, project_name, description, technologies_used, project_url, github_url, project_image, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("issssssi", $user_id, $project_name, $description, $technologies_used, $project_url, $github_url, $project_image, $is_featured);
            }

            if ($stmt->execute()) {
                $success = $project_id ? "Project updated successfully!" : "Project added successfully!";
                $project_id = null;
            } else {
                $error = "Error saving project: " . $conn->error;
            }
            $stmt->close();
        }
    }
}

// Fetch project for editing
if ($project_id) {
    $sql = "SELECT * FROM projects WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $project_id, $user_id);
    $stmt->execute();
    $edit_project = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Fetch all projects
$sql = "SELECT * FROM projects WHERE user_id = ? ORDER BY is_featured DESC, start_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$projects = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects - Resume Admin</title>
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
            max-width: 1200px;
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
            position: sticky;
            top: 20px;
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
        input[type="url"],
        input[type="number"],
        select,
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 14px;
            box-sizing: border-box;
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

        .image-preview {
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        input[type="checkbox"] {
            width: auto;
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

        .projects-list {
            background: var(--white);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .projects-list h3 {
            background: var(--light);
            padding: 15px 20px;
            margin: 0;
            color: var(--dark);
            font-size: 16px;
            border-bottom: 1px solid #ddd;
        }

        .project-item {
            padding: 20px;
            border-bottom: 1px solid #ddd;
            display: flex;
            gap: 15px;
        }

        .project-item:last-child {
            border-bottom: none;
        }

        .project-image-container {
            width: 120px;
            height: 120px;
            flex-shrink: 0;
        }

        .project-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 5px;
            background: var(--light);
        }

        .project-no-image {
            width: 100%;
            height: 100%;
            background: var(--light);
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ccc;
            font-size: 32px;
        }

        .project-info {
            flex: 1;
        }

        .project-name {
            font-weight: 700;
            font-size: 16px;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .project-description {
            font-size: 13px;
            color: #666;
            margin-bottom: 10px;
        }

        .project-meta {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 10px;
            font-size: 12px;
        }

        .project-meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #999;
        }

        .tech-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-bottom: 10px;
        }

        .tech-badge {
            background: var(--primary);
            color: var(--white);
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }

        .featured-badge {
            background: #ffc107;
            color: var(--dark);
        }

        .project-actions {
            display: flex;
            gap: 5px;
        }

        .btn-icon {
            width: 35px;
            height: 35px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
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
            padding: 60px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 15px;
            color: #ddd;
        }

        .empty-state p {
            margin: 0;
        }

        @media (max-width: 768px) {
            .two-column {
                grid-template-columns: 1fr;
            }

            .form-container {
                position: static;
            }

            .project-item {
                flex-direction: column;
            }

            .project-image-container {
                width: 100%;
                height: 200px;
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
            <h1>🚀 Projects Management</h1>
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
                <h3><?php echo $project_id ? 'Edit' : 'Add'; ?> Project</h3>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="project_name">Project Name *</label>
                        <input type="text" id="project_name" name="project_name" value="<?php echo isset($edit_project) ? htmlspecialchars($edit_project['project_name']) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea id="description" name="description" required><?php echo isset($edit_project) ? htmlspecialchars($edit_project['description']) : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="technologies_used">Technologies Used</label>
                        <input type="text" id="technologies_used" name="technologies_used" placeholder="e.g., PHP, MySQL, JavaScript" value="<?php echo isset($edit_project) ? htmlspecialchars($edit_project['technologies_used']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="project_url">Project URL</label>
                        <input type="url" id="project_url" name="project_url" value="<?php echo isset($edit_project) ? htmlspecialchars($edit_project['project_url']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="github_url">GitHub URL</label>
                        <input type="url" id="github_url" name="github_url" value="<?php echo isset($edit_project) ? htmlspecialchars($edit_project['github_url']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="project_image">Project Image</label>
                        <?php if (isset($edit_project) && !empty($edit_project['project_image'])): ?>
                            <img src="uploads/<?php echo htmlspecialchars($edit_project['project_image']); ?>" alt="Project Image" class="image-preview">
                        <?php endif; ?>
                        <input type="file" id="project_image" name="project_image" accept="image/*">
                        <small>Max 5MB, formats: JPG, PNG, GIF, WebP</small>
                    </div>

                    <div class="form-group checkbox-group">
                        <input type="checkbox" id="is_featured" name="is_featured" <?php echo isset($edit_project) && $edit_project['is_featured'] ? 'checked' : ''; ?>>
                        <label for="is_featured" style="margin-bottom: 0;">Mark as Featured</label>
                    </div>

                    <div class="form-buttons">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> <?php echo $project_id ? 'Update' : 'Add'; ?> Project
                        </button>
                        <?php if ($project_id): ?>
                            <a href="resume-projects-manage.php" class="btn-cancel" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Projects List -->
            <div class="projects-list">
                <h3><i class="fas fa-th-large"></i> All Projects (<?php echo count($projects); ?>)</h3>
                
                <?php if (empty($projects)): ?>
                    <div class="empty-state">
                        <i class="fas fa-folder-open"></i>
                        <p>No projects added yet. Add your first project using the form on the left!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($projects as $project): ?>
                        <div class="project-item">
                            <div class="project-image-container">
                                <?php if (!empty($project['project_image'])): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($project['project_image']); ?>" alt="<?php echo htmlspecialchars($project['project_name']); ?>" class="project-image">
                                <?php else: ?>
                                    <div class="project-no-image">
                                        <i class="fas fa-image"></i>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="project-info">
                                <div class="project-name">
                                    <?php echo htmlspecialchars($project['project_name']); ?>
                                    <?php if ($project['is_featured']): ?>
                                        <span class="tech-badge featured-badge"><i class="fas fa-star"></i> Featured</span>
                                    <?php endif; ?>
                                </div>
                                <div class="project-description">
                                    <?php echo htmlspecialchars($project['description']); ?>
                                </div>

                                <?php if (!empty($project['technologies_used'])): ?>
                                    <div class="tech-badges">
                                        <?php foreach (explode(',', $project['technologies_used']) as $tech): ?>
                                            <span class="tech-badge"><?php echo htmlspecialchars(trim($tech)); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="project-meta">
                                    <?php if (!empty($project['project_url'])): ?>
                                        <div class="project-meta-item">
                                            <i class="fas fa-globe"></i>
                                            <a href="<?php echo htmlspecialchars($project['project_url']); ?>" target="_blank">View Project</a>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($project['github_url'])): ?>
                                        <div class="project-meta-item">
                                            <i class="fas fa-code-branch"></i>
                                            <a href="<?php echo htmlspecialchars($project['github_url']); ?>" target="_blank">GitHub</a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="project-actions">
                                <a href="resume-projects-manage.php?edit=<?php echo $project['id']; ?>" class="btn-icon btn-edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="resume-projects-manage.php?delete=<?php echo $project['id']; ?>" class="btn-icon btn-delete" onclick="return confirm('Delete this project?');" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
