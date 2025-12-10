<?php
require_once 'session_check.php';
require_once 'config.php';
require_once 'functions.php';

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';
$certification_id = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$edit_certification = null;

// Handle delete
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $sql = "DELETE FROM certifications WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $delete_id, $user_id);
    if ($stmt->execute()) {
        $success = "Certification deleted successfully!";
    }
    $stmt->close();
    header("Location: resume-certifications-manage.php?success=1");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $certification_name = sanitize($_POST['certification_name'] ?? '');
    $issuer = sanitize($_POST['issuer'] ?? '');
    $issue_date = sanitize($_POST['issue_date'] ?? '');
    $expiration_date = sanitize($_POST['expiration_date'] ?? '');
    $credential_id = sanitize($_POST['credential_id'] ?? '');
    $credential_url = sanitize($_POST['credential_url'] ?? '');
    $description = sanitize($_POST['description'] ?? '');

    if (empty($certification_name) || empty($issuer)) {
        $error = "Certification name and issuer are required.";
    } else {
        if ($certification_id) {
            // Update
            $sql = "UPDATE certifications SET certification_name=?, issuer=?, issue_date=?, expiration_date=?, credential_id=?, credential_url=?, description=? WHERE id=? AND user_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssssii", $certification_name, $issuer, $issue_date, $expiration_date, $credential_id, $credential_url, $description, $certification_id, $user_id);
        } else {
            // Insert
            $sql = "INSERT INTO certifications (user_id, certification_name, issuer, issue_date, expiration_date, credential_id, credential_url, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("isssssss", $user_id, $certification_name, $issuer, $issue_date, $expiration_date, $credential_id, $credential_url, $description);
        }

        if ($stmt->execute()) {
            $success = $certification_id ? "Certification updated successfully!" : "Certification added successfully!";
            $certification_id = null;
        } else {
            $error = "Error saving certification: " . $conn->error;
        }
        $stmt->close();
    }
}

// Fetch certification for editing
if ($certification_id) {
    $sql = "SELECT * FROM certifications WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $certification_id, $user_id);
    $stmt->execute();
    $edit_certification = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Fetch all certifications
$sql = "SELECT * FROM certifications WHERE user_id = ? ORDER BY issue_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$certifications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Certifications - Resume Admin</title>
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

        .certifications-list {
            background: var(--white);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .certifications-list h3 {
            background: var(--light);
            padding: 15px 20px;
            margin: 0;
            color: var(--dark);
            font-size: 16px;
            border-bottom: 1px solid #ddd;
        }

        .cert-item {
            padding: 20px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .cert-item:last-child {
            border-bottom: none;
        }

        .cert-info {
            flex: 1;
        }

        .cert-name {
            font-weight: 700;
            font-size: 16px;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .issuer-name {
            font-weight: 600;
            color: var(--secondary);
            font-size: 14px;
            margin-bottom: 10px;
        }

        .cert-meta {
            display: flex;
            gap: 15px;
            font-size: 12px;
            color: #999;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }

        .cert-meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            margin-right: 5px;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-expired {
            background: #f8d7da;
            color: #721c24;
        }

        .cert-description {
            font-size: 13px;
            color: #666;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .cert-links {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }

        .cert-link {
            font-size: 12px;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .cert-link:hover {
            text-decoration: underline;
        }

        .cert-actions {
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

            .cert-item {
                flex-direction: column;
            }

            .cert-actions {
                width: 100%;
                margin-top: 10px;
            }

            .cert-links {
                flex-direction: column;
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
            <h1>🏆 Certifications Management</h1>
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
                <h3><?php echo $certification_id ? 'Edit' : 'Add'; ?> Certification</h3>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="certification_name">Certification Name *</label>
                        <input type="text" id="certification_name" name="certification_name" placeholder="e.g., AWS Certified Solutions Architect" value="<?php echo isset($edit_certification) ? htmlspecialchars($edit_certification['certification_name']) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="issuer">Issuer/Organization *</label>
                        <input type="text" id="issuer" name="issuer" placeholder="e.g., Amazon Web Services" value="<?php echo isset($edit_certification) ? htmlspecialchars($edit_certification['issuer']) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="issue_date">Issue Date</label>
                        <input type="date" id="issue_date" name="issue_date" value="<?php echo isset($edit_certification) && !empty($edit_certification['issue_date']) ? htmlspecialchars($edit_certification['issue_date']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="expiration_date">Expiration Date</label>
                        <input type="date" id="expiration_date" name="expiration_date" value="<?php echo isset($edit_certification) && !empty($edit_certification['expiration_date']) ? htmlspecialchars($edit_certification['expiration_date']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="credential_id">Credential ID</label>
                        <input type="text" id="credential_id" name="credential_id" value="<?php echo isset($edit_certification) ? htmlspecialchars($edit_certification['credential_id']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="credential_url">Credential URL</label>
                        <input type="url" id="credential_url" name="credential_url" value="<?php echo isset($edit_certification) ? htmlspecialchars($edit_certification['credential_url']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" placeholder="Additional details about the certification"><?php echo isset($edit_certification) ? htmlspecialchars($edit_certification['description']) : ''; ?></textarea>
                    </div>

                    <div class="form-buttons">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> <?php echo $certification_id ? 'Update' : 'Add'; ?> Certification
                        </button>
                        <?php if ($certification_id): ?>
                            <a href="resume-certifications-manage.php" class="btn-cancel" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Certifications List -->
            <div class="certifications-list">
                <h3><i class="fas fa-award"></i> All Certifications (<?php echo count($certifications); ?>)</h3>
                
                <?php if (empty($certifications)): ?>
                    <div class="empty-state">
                        <i class="fas fa-certificate"></i>
                        <p>No certifications added yet. Add your first certification using the form on the left!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($certifications as $cert): ?>
                        <div class="cert-item">
                            <div class="cert-info">
                                <div class="cert-name"><?php echo htmlspecialchars($cert['certification_name']); ?></div>
                                <div class="issuer-name">
                                    <i class="fas fa-institution"></i> <?php echo htmlspecialchars($cert['issuer']); ?>
                                </div>

                                <div class="cert-meta">
                                    <?php if (!empty($cert['issue_date'])): ?>
                                        <div class="cert-meta-item">
                                            <i class="fas fa-calendar-check"></i>
                                            Issued: <?php echo date('M Y', strtotime($cert['issue_date'])); ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($cert['expiration_date'])): ?>
                                        <div class="cert-meta-item">
                                            <i class="fas fa-calendar-times"></i>
                                            Expires: <?php echo date('M Y', strtotime($cert['expiration_date'])); ?>
                                            <?php 
                                            $expired = strtotime($cert['expiration_date']) < time();
                                            echo $expired ? '<span class="status-badge status-expired">Expired</span>' : '<span class="status-badge status-active">Active</span>';
                                            ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($cert['credential_id'])): ?>
                                    <div class="cert-meta">
                                        <div class="cert-meta-item">
                                            ID: <?php echo htmlspecialchars($cert['credential_id']); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($cert['description'])): ?>
                                    <div class="cert-description">
                                        <?php echo htmlspecialchars($cert['description']); ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($cert['credential_url'])): ?>
                                    <div class="cert-links">
                                        <a href="<?php echo htmlspecialchars($cert['credential_url']); ?>" target="_blank" class="cert-link">
                                            <i class="fas fa-external-link-alt"></i> View Credential
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="cert-actions">
                                <a href="resume-certifications-manage.php?edit=<?php echo $cert['id']; ?>" class="btn-icon btn-edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="resume-certifications-manage.php?delete=<?php echo $cert['id']; ?>" class="btn-icon btn-delete" onclick="return confirm('Delete this certification?');" title="Delete">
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
