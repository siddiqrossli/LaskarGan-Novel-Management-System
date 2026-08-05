<?php
require_once 'database.php';
// User Registration Form

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = isset($_POST['role']) ? $_POST['role'] : 'reader';

    // Basic validation
    if ($password !== $confirm_password) {
        $message = '<p style="color:#d32f2f;">Passwords do not match.</p>';
    } else {
        // Check if username or email already exists
        $stmt = $conn->prepare("SELECT user_id FROM user WHERE username = ? OR email = ?");
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $message = '<p style="color:#d32f2f;">Username or email already exists.</p>';
        } else {
            // Set prefix based on role
            if ($role === 'author') {
                $prefix = 'AU';
            } else {
                $prefix = 'RE';
            }
            // Generate custom user_id (robust, skips used IDs)
            $max_attempts = 10000; // safety limit
            $new_id_num = 1;
            do {
                $user_id = $prefix . str_pad($new_id_num, 3, '0', STR_PAD_LEFT);
                $stmt_check = $conn->prepare("SELECT user_id FROM user WHERE user_id = ?");
                $stmt_check->bind_param('s', $user_id);
                $stmt_check->execute();
                $stmt_check->store_result();
                $exists = $stmt_check->num_rows > 0;
                $stmt_check->close();
                if (!$exists) break;
                $new_id_num++;
            } while ($new_id_num < $max_attempts);
            // Store password as plain text (not recommended for production)
            $hashed_password = $password;
            // Insert user
            $stmt = $conn->prepare("INSERT INTO user (user_id, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param('sssss', $user_id, $username, $email, $hashed_password, $role);
            if ($stmt->execute()) {
                $message = '<p style="color:#388e3c;">Registration successful! You can now <a href="user_login.php">login</a>.</p>';
            } else {
                $message = '<p style="color:#d32f2f;">Registration failed. Please try again.</p>';
            }
        }
        $stmt->close();
    }
}
?>
<link rel="stylesheet" href="style.css">
<div class="form-container">
    <h2>User Registration</h2>
    <?php if (!empty($message)) echo $message; ?>
    <form action="user_register.php" method="POST">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>
        <label for="role">Role:</label>
        <select id="role" name="role" required>
            <option value="author">Author</option>
            <option value="reader">Reader</option>
        </select>
        <button type="submit">Register</button>
    </form>
    <div style="margin-top: 18px; text-align: center;">
        <a href="menu.php" class="btn" style="margin-bottom: 10px; display: inline-block;">&larr; Back to Menu</a><br>
        <span>Already have an account? <a href="user_login.php" style="color: #ad1457; text-decoration: underline;">Login</a></span>
    </div>
</div> 