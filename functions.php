<?php
// functions.php - Reusable helper functions

// Include config at the top to ensure $conn is available globally
require_once 'config.php';

/**
 * Get a database connection
 * @return mysqli Connection object
 */
function getDbConnection() {
    global $conn;
    return $conn;
}

/**
 * Sanitize user input to prevent XSS
 * @param string $input User input
 * @return string Sanitized input
 */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email format
 * @param string $email Email address
 * @return boolean True if valid, false otherwise
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Check if username exists in database
 * @param string $username Username to check
 * @return boolean True if exists, false otherwise
 */
function usernameExists($username) {
    global $conn;
    $sql = "SELECT id FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $exists = $result->num_rows > 0;
    $stmt->close();
    return $exists;
}

/**
 * Check if email exists in database
 * @param string $email Email to check
 * @return boolean True if exists, false otherwise
 */
function emailExists($email) {
    global $conn;
    $sql = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $exists = $result->num_rows > 0;
    $stmt->close();
    return $exists;
}

/**
 * Get user by ID
 * @param int $userId User ID
 * @return array|null User data or null if not found
 */
function getUserById($userId) {
    global $conn;
    $sql = "SELECT id, username, email, first_name, last_name, created_at, updated_at FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    return $user;
}

/**
 * Get user by username
 * @param string $username Username
 * @return array|null User data or null if not found
 */
function getUserByUsername($username) {
    global $conn;
    $sql = "SELECT id, username, email, first_name, last_name, password, created_at FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    return $user;
}

/**
 * Create a new user account
 * @param string $username Username
 * @param string $email Email address
 * @param string $password Password (will be hashed)
 * @param string $firstName First name
 * @param string $lastName Last name
 * @return array Array with 'success' and 'message' keys
 */
function createUser($username, $email, $password, $firstName = '', $lastName = '') {
    global $conn;
    
    // Validate input
    if (empty($username) || empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'Username, email, and password are required.'];
    }

    if (strlen($username) < 3) {
        return ['success' => false, 'message' => 'Username must be at least 3 characters long.'];
    }

    if (!isValidEmail($email)) {
        return ['success' => false, 'message' => 'Please enter a valid email address.'];
    }

    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'Password must be at least 6 characters long.'];
    }

    if (usernameExists($username)) {
        return ['success' => false, 'message' => 'Username already exists.'];
    }

    if (emailExists($email)) {
        return ['success' => false, 'message' => 'Email already exists.'];
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $sql = "INSERT INTO users (username, email, password, first_name, last_name) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $username, $email, $hashedPassword, $firstName, $lastName);

    if ($stmt->execute()) {
        $stmt->close();
        return ['success' => true, 'message' => 'User created successfully.', 'user_id' => $conn->insert_id];
    } else {
        $stmt->close();
        return ['success' => false, 'message' => 'Error creating user: ' . $conn->error];
    }
}

/**
 * Update user profile
 * @param int $userId User ID
 * @param array $data Array with 'first_name', 'last_name', 'email' keys
 * @return array Array with 'success' and 'message' keys
 */
function updateUserProfile($userId, $data) {
    global $conn;

    $firstName = $data['first_name'] ?? '';
    $lastName = $data['last_name'] ?? '';
    $email = $data['email'] ?? '';

    if (!isValidEmail($email)) {
        return ['success' => false, 'message' => 'Invalid email address.'];
    }

    // Check if email is already used by another user
    $sql = "SELECT id FROM users WHERE email = ? AND id != ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $email, $userId);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $stmt->close();
        return ['success' => false, 'message' => 'Email is already in use.'];
    }
    $stmt->close();

    // Update user
    $sql = "UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $firstName, $lastName, $email, $userId);

    if ($stmt->execute()) {
        $stmt->close();
        return ['success' => true, 'message' => 'Profile updated successfully.'];
    } else {
        $stmt->close();
        return ['success' => false, 'message' => 'Error updating profile: ' . $conn->error];
    }
}

/**
 * Change user password
 * @param int $userId User ID
 * @param string $currentPassword Current password
 * @param string $newPassword New password
 * @return array Array with 'success' and 'message' keys
 */
function changePassword($userId, $currentPassword, $newPassword) {
    global $conn;

    if (strlen($newPassword) < 6) {
        return ['success' => false, 'message' => 'New password must be at least 6 characters long.'];
    }

    // Get user's current password hash
    $sql = "SELECT password FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if (!$user) {
        return ['success' => false, 'message' => 'User not found.'];
    }

    // Verify current password
    if (!password_verify($currentPassword, $user['password'])) {
        return ['success' => false, 'message' => 'Current password is incorrect.'];
    }

    // Hash new password
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    // Update password
    $sql = "UPDATE users SET password = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $hashedPassword, $userId);

    if ($stmt->execute()) {
        $stmt->close();
        return ['success' => true, 'message' => 'Password changed successfully.'];
    } else {
        $stmt->close();
        return ['success' => false, 'message' => 'Error changing password: ' . $conn->error];
    }
}

/**
 * Get all users (for admin purposes)
 * @return array Array of user objects
 */
function getAllUsers() {
    global $conn;
    $sql = "SELECT id, username, email, first_name, last_name, created_at FROM users ORDER BY created_at DESC";
    $result = $conn->query($sql);
    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    return $users;
}

/**
 * Delete user account
 * @param int $userId User ID
 * @return array Array with 'success' and 'message' keys
 */
function deleteUser($userId) {
    global $conn;
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);

    if ($stmt->execute()) {
        $stmt->close();
        return ['success' => true, 'message' => 'User deleted successfully.'];
    } else {
        $stmt->close();
        return ['success' => false, 'message' => 'Error deleting user: ' . $conn->error];
    }
}

/**
 * Check if user is logged in
 * @return boolean True if logged in, false otherwise
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Redirect user based on login status
 * @param string $loggedInPage Page to redirect if logged in
 * @param string $loggedOutPage Page to redirect if not logged in
 */
function redirectBasedOnAuth($loggedInPage, $loggedOutPage) {
    if (isLoggedIn()) {
        header("Location: " . $loggedInPage);
    } else {
        header("Location: " . $loggedOutPage);
    }
    exit();
}

/**
 * Format date for display
 * @param string $date Date string from database
 * @param string $format Date format (default: 'F j, Y g:i A')
 * @return string Formatted date
 */
function formatDate($date, $format = 'F j, Y g:i A') {
    return date($format, strtotime($date));
}

/**
 * Generate a random string for tokens
 * @param int $length Length of the token
 * @return string Random token
 */
function generateToken($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Log user action
 * @param int $userId User ID
 * @param string $action Action description
 * @param string $details Additional details
 */
function logUserAction($userId, $action, $details = '') {
    // This function can be expanded to log user actions to a database table
    // For now, it's a placeholder for future implementation
    error_log("User $userId - Action: $action - Details: $details");
}

/**
 * Get user count from database
 * @return int Total number of users
 */
function getUserCount() {
    global $conn;
    $result = $conn->query("SELECT COUNT(*) as count FROM users");
    $row = $result->fetch_assoc();
    return $row['count'];
}

/**
 * Search users by username or email
 * @param string $query Search query
 * @return array Array of matching users
 */
function searchUsers($query) {
    global $conn;
    $searchTerm = '%' . $query . '%';
    $sql = "SELECT id, username, email, first_name, last_name FROM users WHERE username LIKE ? OR email LIKE ? ORDER BY username ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    $stmt->close();
    return $users;
}
?>
