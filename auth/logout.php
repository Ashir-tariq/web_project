<?php
// Start the session if it's not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. Unset all of the session variables
$_SESSION = array();

// 2. Destroy the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Destroy the session data on the server
session_destroy();

// The user is not immediately redirected, allowing the message below to display for 2 seconds.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out...</title>
    <link rel="stylesheet" href="auth_css/logout_style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> 
</head>
<body>
    <div class="logout-container">
        <div class="logout-box">
            <i class="fas fa-sign-out-alt"></i>
            <h1>Logging You Out</h1>
            <p>Your session is being safely terminated. You will be redirected shortly.</p>
            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>
        </div>
    </div>

    <script>
        // Redirect to the login page after 2 seconds (matches the progress bar animation)
        // NOTE: Adjust the path ('../login.php') based on where your login file is located.
        setTimeout(function() {
            window.location.href = 'login.php'; 
        }, 2000); 
    </script>
</body>
</html>