<?php
require_once 'session_check.php';
require_once 'config.php';
require_once 'functions.php';

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';
$education_id = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$edit_education = null;

// Handle delete
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $sql = "DELETE FROM education WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $delete_id, $user_id);
    if ($stmt->execute()) {
        $success = "Education record deleted successfully!";
    }
    $stmt->close();
    header("Location: resume-education-manage.php?success=1");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $institution_name = sanitize($_POST['institution_name'] ?? '');
    $degree_level = sanitize($_POST['degree_level'] ?? '');
    $field_of_study = sanitize($_POST['field_of_study'] ?? '');
    $graduation_date = sanitize($_POST['graduation_date'] ?? '');
    $gpa = sanitize($_POST['gpa'] ?? '');
    $description = sanitize($_POST['description'] ?? '');

    if (empty($institution_name) || empty($degree_level) || empty($field_of_study)) {
        $error = "Institution, degree level, and field of study are required.";
    } else {
        if ($education_id) {
            // Update
            $sql = "UPDATE education SET institution_name=?, degree_level=?, field_of_study=?, graduation_date=?, gpa=?, description=? WHERE id=? AND user_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssii", $institution_name, $degree_level, $field_of_study, $graduation_date, $gpa, $description, $education_id, $user_id);
        } else {
            // Insert
            $sql = "INSERT INTO education (user_id, institution_name, degree_level, field_of_study, graduation_date, gpa, description) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("issssss", $user_id, $institution_name, $degree_level, $field_of_study, $graduation_date, $gpa, $description);
        }

        if ($stmt->execute()) {
            $success = $education_id ? "Education record updated successfully!" : "Education record added successfully!";
            $education_id = null;
        } else {
            $error = "Error saving education record: " . $conn->error;
        }
        $stmt->close();
    }
}

// Fetch education for editing
if ($education_id) {
    $sql = "SELECT * FROM education WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $education_id, $user_id);
    $stmt->execute();
    $edit_education = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Fetch all education records
$sql = "SELECT * FROM education WHERE user_id = ? ORDER BY graduation_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$education_records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Education - Resume Admin</title>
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
        input[type="number"],
        input[type="date"],
        select,
        textarea {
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

        .education-list {
            background: var(--white);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .education-list h3 {
            background: var(--light);
            padding: 15px 20px;
            margin: 0;
            color: var(--dark);
            font-size: 16px;
            border-bottom: 1px solid #ddd;
        }

        .timeline {
            position: relative;
            padding: 0;
        }

        .timeline-item {
            padding: 20px;
            border-bottom: 1px solid #ddd;
            position: relative;
            padding-left: 40px;
        }

        .timeline-item:last-child {
            border-bottom: none;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: 13px;
            top: 20px;
            width: 12px;
            height: 12px;
            background: var(--primary);
            border-radius: 50%;
            border: 3px solid var(--white);
            box-shadow: 0 0 0 2px var(--primary);
        }

        .timeline-item::after {
            content: '';
            position: absolute;
            left: 18px;
            top: 35px;
            width: 2px;
            height: calc(100% + 10px);
            background: #ddd;
        }

        .timeline-item:last-child::after {
            display: none;
        }

        .education-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 10px;
        }

        .education-title {
            font-weight: 700;
            font-size: 15px;
            color: var(--dark);
        }

        .degree-badge {
            background: var(--primary);
            color: var(--white);
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }

        .institution-name {
            font-weight: 600;
            color: var(--secondary);
            font-size: 14px;
            margin-bottom: 8px;
        }

        .education-meta {
            display: flex;
            gap: 15px;
            font-size: 12px;
            color: #999;
            margin-bottom: 8px;
            flex-wrap: wrap;
        }

        .education-meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .education-description {
            font-size: 13px;
            color: #666;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .education-actions {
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

            .education-header {
                flex-direction: column;
            }

            .form-buttons {
                flex-direction: column;
            }

            button {
                width: 100%;
            }

            .timeline-item {
                padding-left: 30px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="admin-header">
        <div class="admin-header-content">
            <h1>🎓 Education Management</h1>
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
                <h3><?php echo $education_id ? 'Edit' : 'Add'; ?> Education</h3>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="institution_name">Institution Name *</label>
                        <input type="text" id="institution_name" name="institution_name" placeholder="e.g., University of XYZ" value="<?php echo isset($edit_education) ? htmlspecialchars($edit_education['institution_name']) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="degree_level">Degree Level *</label>
                        <select id="degree_level" name="degree_level" required>
                            <option value="">Select Degree</option>
                            <option value="High School" <?php echo isset($edit_education) && $edit_education['degree_level'] == 'High School' ? 'selected' : ''; ?>>High School</option>
                            <option value="Associate Degree" <?php echo isset($edit_education) && $edit_education['degree_level'] == 'Associate Degree' ? 'selected' : ''; ?>>Associate Degree</option>
                            <option value="Bachelor's Degree" <?php echo isset($edit_education) && $edit_education['degree_level'] == "Bachelor's Degree" ? 'selected' : ''; ?>>Bachelor's Degree</option>
                            <option value="Master's Degree" <?php echo isset($edit_education) && $edit_education['degree_level'] == "Master's Degree" ? 'selected' : ''; ?>>Master's Degree</option>
                            <option value="PhD" <?php echo isset($edit_education) && $edit_education['degree_level'] == 'PhD' ? 'selected' : ''; ?>>PhD</option>
                            <option value="Certification" <?php echo isset($edit_education) && $edit_education['degree_level'] == 'Certification' ? 'selected' : ''; ?>>Certification</option>
                            <option value="Diploma" <?php echo isset($edit_education) && $edit_education['degree_level'] == 'Diploma' ? 'selected' : ''; ?>>Diploma</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="field_of_study">Field of Study *</label>
                        <input type="text" id="field_of_study" name="field_of_study" placeholder="e.g., Computer Science" value="<?php echo isset($edit_education) ? htmlspecialchars($edit_education['field_of_study']) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="graduation_date">Graduation Date</label>
                        <input type="date" id="graduation_date" name="graduation_date" value="<?php echo isset($edit_education) && !empty($edit_education['graduation_date']) ? htmlspecialchars($edit_education['graduation_date']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="gpa">GPA (if applicable)</label>
                        <input type="text" id="gpa" name="gpa" placeholder="e.g., 3.8/4.0" value="<?php echo isset($edit_education) ? htmlspecialchars($edit_education['gpa']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="description">Additional Information</label>
                        <textarea id="description" name="description" placeholder="Honors, awards, relevant coursework, etc."><?php echo isset($edit_education) ? htmlspecialchars($edit_education['description']) : ''; ?></textarea>
                    </div>

                    <div class="form-buttons">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> <?php echo $education_id ? 'Update' : 'Add'; ?> Education
                        </button>
                        <?php if ($education_id): ?>
                            <a href="resume-education-manage.php" class="btn-cancel" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Education List -->
            <div class="education-list">
                <h3><i class="fas fa-graduation-cap"></i> All Education Records (<?php echo count($education_records); ?>)</h3>
                
                <?php if (empty($education_records)): ?>
                    <div class="empty-state">
                        <i class="fas fa-book"></i>
                        <p>No education records added yet. Add your education using the form on the left!</p>
                    </div>
                <?php else: ?>
                    <div class="timeline">
                        <?php foreach ($education_records as $education): ?>
                            <div class="timeline-item">
                                <div class="education-header">
                                    <div>
                                        <div class="education-title"><?php echo htmlspecialchars($education['field_of_study']); ?></div>
                                        <div class="institution-name"><?php echo htmlspecialchars($education['institution_name']); ?></div>
                                    </div>
                                    <span class="degree-badge"><?php echo htmlspecialchars($education['degree_level']); ?></span>
                                </div>

                                <div class="education-meta">
                                    <?php if (!empty($education['graduation_date'])): ?>
                                        <div class="education-meta-item">
                                            <i class="fas fa-calendar"></i>
                                            <?php echo date('M Y', strtotime($education['graduation_date'])); ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($education['gpa'])): ?>
                                        <div class="education-meta-item">
                                            <i class="fas fa-star"></i>
                                            GPA: <?php echo htmlspecialchars($education['gpa']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($education['description'])): ?>
                                    <div class="education-description">
                                        <?php echo htmlspecialchars($education['description']); ?>
                                    </div>
                                <?php endif; ?>

                                <div class="education-actions">
                                    <a href="resume-education-manage.php?edit=<?php echo $education['id']; ?>" class="btn-icon btn-edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="resume-education-manage.php?delete=<?php echo $education['id']; ?>" class="btn-icon btn-delete" onclick="return confirm('Delete this education record?');" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
