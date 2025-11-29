<?php
// settings.php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- Authentication Check ---
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'student') {
    header("location: ../auth/login.php");
    exit();
}

require_once '../config/database.php'; 

// Fetch user data from session
$user_id = $_SESSION["user_id"];
$user_name = $_SESSION["name"];
$user_email = $_SESSION["email"];

// Initialize messages and errors
$profile_update_success = $password_update_success = '';
$profile_update_err = $password_update_err = '';

// --- Handle Profile Update (Name & Email) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $new_name = trim($_POST["name"]);
    $new_email = trim($_POST["email"]);

    // Basic validation
    if (empty($new_name)) {
        $profile_update_err = "Name cannot be empty.";
    } elseif (empty($new_email)) {
        $profile_update_err = "Email cannot be empty.";
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $profile_update_err = "Invalid email format.";
    } else {
        // Check if new email already exists for another user
        $sql = "SELECT id FROM users WHERE email = ? AND id != ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("si", $new_email, $user_id);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $profile_update_err = "This email is already taken by another user.";
            }
            $stmt->close();
        } else {
            $profile_update_err = "Oops! Something went wrong with email validation. Please try again later.";
        }
    }

    // If no errors, update profile
    if (empty($profile_update_err)) {
        $sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssi", $new_name, $new_email, $user_id);
            if ($stmt->execute()) {
                // Update session variables
                $_SESSION["name"] = $new_name;
                $_SESSION["email"] = $new_email;
                $profile_update_success = "Profile updated successfully!";
                // Refresh page to show new values in form
                header("Location: settings.php?status=profile_success");
                exit();
            } else {
                $profile_update_err = "Error updating profile. Please try again.";
            }
            $stmt->close();
        }
    }
}

// --- Handle Password Update ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_password'])) {
    $current_password = $_POST["current_password"];
    $new_password = $_POST["new_password"];
    $confirm_password = $_POST["confirm_password"];

    // Validate current password
    $sql = "SELECT password FROM users WHERE id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows == 1) {
            $stmt->bind_result($hashed_password);
            $stmt->fetch();
            if (!password_verify($current_password, $hashed_password)) {
                $password_update_err = "Current password is not correct.";
            }
        } else {
            $password_update_err = "User not found.";
        }
        $stmt->close();
    } else {
        $password_update_err = "Oops! Something went wrong. Please try again later.";
    }

    // Validate new password
    if (empty($new_password)) {
        $password_update_err = "New password cannot be empty.";
    } elseif (strlen($new_password) < 6) {
        $password_update_err = "Password must have at least 6 characters.";
    } elseif ($new_password !== $confirm_password) {
        $password_update_err = "New password and confirmation do not match.";
    }

    // If no errors, update password
    if (empty($password_update_err)) {
        $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password = ? WHERE id = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("si", $hashed_new_password, $user_id);
            if ($stmt->execute()) {
                $password_update_success = "Password updated successfully!";
                // Refresh page to clear form
                header("Location: settings.php?status=password_success");
                exit();
            } else {
                $password_update_err = "Error updating password. Please try again.";
            }
            $stmt->close();
        }
    }
}

// Display success messages if redirected
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'profile_success') {
        $profile_update_success = "Profile updated successfully!";
    } elseif ($_GET['status'] == 'password_success') {
        $password_update_success = "Password updated successfully!";
    }
}


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Student Portal</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> 
    
    <link rel="stylesheet" href="../admin_css/admin_base.css"> 
    <link rel="stylesheet" href="student_css/settings_style.css"> 
    
    <style>
        /* Specific styles for the Settings Page layout */
        .settings-container {
            padding: 30px;
            background-color: var(--background-color);
        }

        .settings-section {
            background-color: var(--card-background);
            border-radius: 12px;
            box-shadow: var(--shadow-light);
            padding: 30px;
            margin-bottom: 30px;
            border: 1px solid var(--border-color);
        }

        .settings-section h2 {
            font-size: 1.6em;
            color: var(--secondary-color);
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .settings-form .form-group {
            margin-bottom: 20px;
        }

        .settings-form label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-color);
            font-size: 1.05em;
        }

        .settings-form input[type="text"],
        .settings-form input[type="email"],
        .settings-form input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 1em;
            box-sizing: border-box; /* Include padding in width */
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .settings-form input[type="text"]:focus,
        .settings-form input[type="email"]:focus,
        .settings-form input[type="password"]:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.2);
            outline: none;
        }

        .settings-form .btn-primary {
            padding: 12px 25px;
            font-size: 1.1em;
            border-radius: 8px;
            margin-top: 10px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success i, .alert-danger i {
            font-size: 1.2em;
        }

    </style>
</head>
<body>
    
    <div class="dashboard-container">
        
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3 class="logo"><i class="fas fa-graduation-cap"></i> Student Portal</h3>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="student_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="my_courses.php"><i class="fas fa-book-open"></i> My Courses</a></li>
                    <li><a href="watch_lecture.php"><i class="fas fa-video"></i> Lectures</a></li>
                    <li class='active'><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                    <li><a href="../auth/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></a></li> 
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="main-header">
                <h1 class="page-title"><i class="fas fa-cog"></i> Settings</h1>
                <div class="user-profile">
                    <span><?php echo htmlspecialchars($user_email); ?></span>
                    <img src="https://via.placeholder.com/40/4A90E2/FFFFFF?text=S" alt="User Avatar" class="user-avatar">
                </div>
            </header>

            <div class="settings-container">

                <section class="settings-section">
                    <h2><i class="fas fa-user-circle"></i> Profile Information</h2>
                    <?php if (!empty($profile_update_success)): ?>
                        <div class="alert-success"><i class="fas fa-check-circle"></i> <?php echo $profile_update_success; ?></div>
                    <?php endif; ?>
                    <?php if (!empty($profile_update_err)): ?>
                        <div class="alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $profile_update_err; ?></div>
                    <?php endif; ?>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="settings-form">
                        <div class="form-group">
                            <label for="name">Full Name:</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_SESSION["name"]); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address:</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_SESSION["email"]); ?>" required>
                        </div>
                        <button type="submit" name="update_profile" class="btn-primary"><i class="fas fa-save"></i> Save Profile</button>
                    </form>
                </section>

                <section class="settings-section">
                    <h2><i class="fas fa-lock"></i> Change Password</h2>
                    <?php if (!empty($password_update_success)): ?>
                        <div class="alert-success"><i class="fas fa-check-circle"></i> <?php echo $password_update_success; ?></div>
                    <?php endif; ?>
                    <?php if (!empty($password_update_err)): ?>
                        <div class="alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $password_update_err; ?></div>
                    <?php endif; ?>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="settings-form">
                        <div class="form-group">
                            <label for="current_password">Current Password:</label>
                            <input type="password" id="current_password" name="current_password" required>
                        </div>
                        <div class="form-group">
                            <label for="new_password">New Password:</label>
                            <input type="password" id="new_password" name="new_password" required>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password:</label>
                            <input type="password" id="confirm_password" name="confirm_password" required>
                        </div>
                        <button type="submit" name="update_password" class="btn-primary"><i class="fas fa-key"></i> Change Password</button>
                    </form>
                </section>

                <section class="settings-section">
                    <h2><i class="fas fa-bell"></i> Notification Preferences</h2>
                    <form class="settings-form">
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="email_notifications" checked> Receive email notifications for new courses and updates
                            </label>
                        </div>
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="forum_notifications"> Notify me of new replies in forums
                            </label>
                        </div>
                        <button type="submit" class="btn-primary" disabled><i class="fas fa-save"></i> Save Preferences (Demo)</button>
                    </form>
                </section>

            </div>

        </main>
    </div>

</body>
</html>