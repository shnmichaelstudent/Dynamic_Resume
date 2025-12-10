<?php
require_once 'session_check.php';
require_once 'config.php';
require_once 'functions.php';

// Get all users
$users = getAllUsers();
$total_users = getUserCount();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Management - User System</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stat-number {
            font-size: 36px;
            font-weight: 700;
            color: #667eea;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
            margin-top: 10px;
        }

        .users-table {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .table-header {
            padding: 20px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h3 {
            margin: 0;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #ddd;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        .user-name {
            font-weight: 600;
            color: #333;
        }

        .user-email {
            color: #666;
            font-size: 14px;
        }

        .date-small {
            font-size: 13px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center;">
            <h1 style="color: #667eea; margin: 0;">Users Management</h1>
            <div>
                <a href="dashboard.php" style="margin-right: 15px; color: #667eea; text-decoration: none; font-weight: 600;">← Back to Dashboard</a>
                <a href="logout.php" style="background-color: #dc3545; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: 600;">Logout</a>
            </div>
        </div>
    </div>

    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_users; ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($users); ?></div>
                <div class="stat-label">Registered Accounts</div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="users-table">
            <div class="table-header">
                <h3>📋 All Registered Users</h3>
            </div>
            <?php if (!empty($users)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Full Name</th>
                            <th>Joined Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['id']); ?></td>
                                <td>
                                    <div class="user-name"><?php echo htmlspecialchars($user['username']); ?></div>
                                </td>
                                <td>
                                    <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
                                </td>
                                <td><?php echo htmlspecialchars(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')); ?></td>
                                <td>
                                    <div class="date-small"><?php echo formatDate($user['created_at'], 'M j, Y'); ?></div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="padding: 30px; text-align: center; color: #666;">
                    <p>No users registered yet.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Info -->
        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); margin-top: 30px; margin-bottom: 30px;">
            <h3>ℹ️ System Information</h3>
            <div style="margin-top: 15px; color: #666;">
                <p><strong>Database:</strong> user_system</p>
                <p><strong>Table:</strong> users</p>
                <p><strong>Total Records:</strong> <?php echo $total_users; ?></p>
                <p><strong>Page Generated:</strong> <?php echo date('F j, Y \a\t g:i A'); ?></p>
            </div>
        </div>
    </div>
</body>
</html>
