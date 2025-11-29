<?php
error_reporting(E_ALL);
ini_set('display_errors', 1); // These are good for debugging, keep them for now.
session_start();

// Include database connection
// Make sure this path is correct relative to process_login.php
// If process_login.php is in 'auth' and database.php is in 'config' (sibling of 'auth')
// then '../config/database.php' is correct.
include '../config/database.php';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieve and sanitize input
    // Using htmlspecialchars to prevent XSS, though not strictly needed before DB query for security
    // trim() removes whitespace from the beginning and end
    $identifier = trim($_POST['username']); // Changed variable name for clarity
    $plain_password = trim($_POST['password']); // Changed variable name for clarity

    // Validate input (basic check)
    if (empty($identifier) || empty($plain_password)) {
        // You should redirect back to login page with an error message
        $_SESSION['login_error'] = "Please enter both email/name and password.";
        header("Location: login.php"); // Assuming your login form is in login.php
        exit();
    }

    // Prepare Statement: Select user details based on email or name
    // Select all columns needed for session and password verification
    $stmt = $conn->prepare("SELECT user_id, name, email, password, role FROM users WHERE email=? OR name=? LIMIT 1");

    // Check if prepare() failed
    if ($stmt === false) {
        error_log("Prepare failed: " . $conn->error);
        $_SESSION['login_error'] = "Database error. Please try again later.";
        header("Location: login.php");
        exit();
    }

    $stmt->bind_param("ss", $identifier, $identifier);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if a user was found
    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // **CRITICAL FIX: Use password_verify() for hashed passwords**
        if (password_verify($plain_password, $row['password'])) {
            // Password is correct, set session variables
            $_SESSION['loggedin'] = true; // A generic logged-in flag
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['email'] = $row['email']; // Good to store email too
            $_SESSION['role'] = $row['role'];   // Good to store role

            // Redirect to dashboard
            header("Location: ../student/student_dashboard.php");
            exit();

        } else {
            // Password does not match
            $_SESSION['login_error'] = "Invalid email/name or password.";
            header("Location: login.php");
            exit();
        }

    } else {
        // User not found
        $_SESSION['login_error'] = "Invalid email/name or password.";
        header("Location: login.php");
        exit();
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();

} else {
    // If someone tries to access process_login.php directly without POST request
    header("Location: login.php");
    exit();
}
?>