<?php
require_once 'database.php';
// User Login Form

session_start();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT user_id, username, password, role FROM user WHERE username = ? OR email = ?");
    $stmt->bind_param('ss', $username, $username);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 1) {
        $stmt->bind_result($user_id, $db_username, $db_password, $role);
        $stmt->fetch();
        if ($password === $db_password) {
            // Set session variables
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $db_username;
            $_SESSION['role'] = $role;
            // Redirect based on role
            if ($role === 'reader') {
                header('Location: readerDashboard.php');
                exit();
            } elseif ($role === 'author') {
                header('Location: authorDashboard.php');
                exit();
            } else {
                // For now, just redirect others to menu
                header('Location: menu.php');
                exit();
            }
        } else {
            $message = '<p style="color:#d32f2f;">Invalid password.</p>';
        }
    } else {
        $message = '<p style=\"color:#d32f2f;\">User not found.</p>';
    }
    $stmt->close();
}
?>
<link rel="stylesheet" href="style.css">
<div class="form-container">
    <h2>User Login</h2>
    <?php if (!empty($message)) echo $message; ?>
    <form action="user_login.php" method="POST">
        <label for="username">Username or Email:</label>
        <input type="text" id="username" name="username" required>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        <button type="submit">Login</button>
    </form>
    <div style="margin-top: 18px; text-align: center;">
        <a href="menu.php" class="btn" style="margin-bottom: 10px; display: inline-block;">&larr; Back to Menu</a><br>
        <span>Still don't have an account? <a href="user_register.php" style="color: #ad1457; text-decoration: underline;">Register</a></span>
    </div>
</div> 