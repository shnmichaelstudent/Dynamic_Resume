<?php
require_once 'session_check.php';
require_once 'config.php';
require_once 'functions.php';

$user = getUserById($_SESSION['user_id']);
$error = '';
$success = '';

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Handle form submission for profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_profile') {
    $first_name = sanitize($_POST['first_name'] ?? '');
    $last_name = sanitize($_POST['last_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');

    $result = updateUserProfile($_SESSION['user_id'], [
        'first_name' => $first_name,
        'last_name' => $last_name,
        'email' => $email
    ]);

    if ($result['success']) {
        $success = $result['message'];
        // Refresh user data
        $user = getUserById($_SESSION['user_id']);
        // Update session email
        $_SESSION['email'] = $user['email'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['last_name'] = $user['last_name'];
    } else {
        $error = $result['message'];
    }
}

// Handle form submission for password change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'change_password') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($new_password !== $confirm_password) {
        $error = 'New passwords do not match.';
    } else {
        $result = changePassword($_SESSION['user_id'], $current_password, $new_password);
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - User System</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .profile-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 30px;
        }

        .profile-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .profile-section h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 20px;
        }

        @media (max-width: 768px) {
            .profile-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center;">
            <h1 style="color: #667eea; margin: 0;">Edit Profile</h1>
            <div>
                <a href="dashboard.php" style="margin-right: 15px; color: #667eea; text-decoration: none; font-weight: 600;">← Back to Dashboard</a>
                <a href="logout.php" style="background-color: #dc3545; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: 600;">Logout</a>
            </div>
        </div>
    </div>

    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <div class="profile-container">
            <!-- Update Profile Section -->
            <div class="profile-section">
                <h3>📝 Update Profile</h3>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="update_profile">

                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Update Profile</button>
                </form>
            </div>

            <!-- Change Password Section -->
            <div class="profile-section">
                <h3>🔐 Change Password</h3>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="change_password">

                    <div class="form-group">
                        <label for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" required>
                    </div>

                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" required>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Change Password</button>
                </form>
            </div>
        </div>

        <!-- Account Information Section -->
        <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); margin-top: 30px;">
            <h3>ℹ️ Account Information</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
                <div style="padding: 15px; background-color: #f8f9fa; border-radius: 5px;">
                    <p style="color: #666; font-size: 12px; margin-bottom: 5px;">USER ID</p>
                    <p style="color: #333; font-weight: 600; font-size: 16px;"><?php echo htmlspecialchars($user['id']); ?></p>
                </div>
                <div style="padding: 15px; background-color: #f8f9fa; border-radius: 5px;">
                    <p style="color: #666; font-size: 12px; margin-bottom: 5px;">USERNAME</p>
                    <p style="color: #333; font-weight: 600; font-size: 16px;"><?php echo htmlspecialchars($user['username']); ?></p>
                </div>
                <div style="padding: 15px; background-color: #f8f9fa; border-radius: 5px;">
                    <p style="color: #666; font-size: 12px; margin-bottom: 5px;">MEMBER SINCE</p>
                    <p style="color: #333; font-weight: 600; font-size: 16px;"><?php echo formatDate($user['created_at'], 'M j, Y'); ?></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
