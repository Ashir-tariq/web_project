<?php
session_start(); // Start session to access $_SESSION['login_error']

$error_message = "";
if (isset($_SESSION['login_error'])) {
    $error_message = $_SESSION['login_error'];
    unset($_SESSION['login_error']); // Clear the error after displaying it once
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="auth_css/login_style.css">
</head>
<body>
<div class="login-container">
    <div class="login-card">
        <h2>Login</h2>

        <?php if (!empty($error_message)): ?>
            <p style="color: red; text-align: center; margin-bottom: 15px;"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <form action="process_login.php" method="POST">
            <input type="text" name="username" placeholder="Email or Name" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="register.php">Register</a></p>
    </div>
</div>
</body>
</html>