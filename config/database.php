<?php
// Database Configuration
$host     = "127.0.0.1:3307";        // Usually localhost
$db_name  = "learner_database";    // Replace with your database name
$db_user  = "root";             // Replace with your DB username
$db_pass  = "";                 // Replace with your DB password

// Create Connection
$conn = mysqli_connect($host, $db_user, $db_pass, $db_name);

// Check Connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: set charset
mysqli_set_charset($conn, "utf8");
?>
