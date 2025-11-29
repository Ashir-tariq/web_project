<?php
session_start();
require_once '../../config/database.php'; // Correct path to database.php

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    // If not logged in as admin, redirect. For development, you can keep the demo admin.
    // header('Location: ../auth/login.php');
    // exit();
    $_SESSION['user_id'] = 1; // Demo admin for testing
    $_SESSION['role'] = 'admin';
}

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Sanitize and validate basic inputs
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = filter_var($_POST['price'] ?? 0, FILTER_VALIDATE_FLOAT);
    $category = trim($_POST['category'] ?? '');

    // 2. Handle Instructor ID from the form
    // This is the main fix for the NULL instructor_id issue
    $instructor_id = filter_var($_POST['instructor_id'] ?? null, FILTER_VALIDATE_INT);

    // Basic validation for instructor_id
    if ($instructor_id === false || $instructor_id === null) {
        $message = "Please select a valid instructor for the course.";
        $message_type = 'error';
    }

    $thumbnail = ''; // Default empty thumbnail path for the database

    // 3. Handle thumbnail upload
    if ($message_type !== 'error' && isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
        // Define the physical directory relative to add_course.php
        $physical_upload_dir = '../uploads/thumbnails/'; // This is: Learner/admin/uploads/thumbnails/

        // Ensure the upload directory exists
        if (!is_dir($physical_upload_dir)) {
            mkdir($physical_upload_dir, 0777, true); // Create recursively with read/write permissions
        }

        $file_extension = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
        $new_file_name = uniqid('thumb_') . '.' . $file_extension;
        $physical_upload_path = $physical_upload_dir . $new_file_name;

        if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $physical_upload_path)) {
            // Store the path in the database.
            // THIS IS THE BEST PRACTICE: Store path relative to your web root (Learner/).
            // From Learner/admin/additional/add_course.php, the 'uploads' folder is at Learner/admin/uploads/
            // So, relative to the Learner/ root, it's 'admin/uploads/thumbnails/'
            $thumbnail = 'admin/uploads/thumbnails/' . $new_file_name; 
            // Example: database will store "admin/uploads/thumbnails/thumb_123.jpg"
            // This path is easy to use from any page by just prefixing with the web root path.
            
        } else {
            $message = "Failed to upload thumbnail. Please check server permissions.";
            $message_type = 'error';
        }
    }
    // If no thumbnail was uploaded, $thumbnail remains empty, which is fine if NULL is allowed in DB.
    // If a thumbnail is required, add a check here.

    // 4. Insert course into database
    if ($message_type !== 'error') { // Only proceed if no errors so far
        $sql = "INSERT INTO courses (instructor_id, title, description, thumbnail, price, category) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        // "isssds" -> i: int (instructor_id), s: string (title), s: string (description),
        //             s: string (thumbnail), d: double (price), s: string (category)
        $stmt->bind_param("isssds", $instructor_id, $title, $description, $thumbnail, $price, $category);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Course added successfully!";
            // Redirect to manage_courses.php (which is one level up from 'additional')
            header('Location: ../manage_courses.php');
            exit();
        } else {
            $message = "Error adding course: " . $conn->error;
            $message_type = 'error';
        }
        $stmt->close();
    }
}

// Fetch instructors for the dropdown in the form (this part was already good)
$instructors = [];
$instructor_result = $conn->query("SELECT i.instructor_id, u.name FROM instructors i JOIN users u ON i.user_id = u.user_id ORDER BY u.name ASC"); // Added ORDER BY for better UI
if ($instructor_result && $instructor_result->num_rows > 0) {
    while($row = $instructor_result->fetch_assoc()) {
        $instructors[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Course - Admin Panel</title>
    <link rel="stylesheet" href="../admin_css/manage_courses_style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> 
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3 class="logo"><i class="fas fa-crown"></i> Admin Panel</h3>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="../dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li class="active"><a href="../manage_courses.php"><i class="fas fa-book-open"></i> Courses</a></li> <li><a href="../manage_instructors.php"><i class="fas fa-chalkboard-teacher"></i> Instructors</a></li> <li><a href="../manage_users.php"><i class="fas fa-users"></i> Students/Users</a></li> <li><a href="../manage_payments.php"><i class="fas fa-dollar-sign"></i> Payments</a></li> <li><a href="../manage_reviews.php"><i class="fas fa-star"></i> Reviews</a></li> <li><a href="../settings.php"><i class="fas fa-cog"></i> Settings</a></li> <li><a href="../../auth/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li> </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="main-header">
                <h1 class="page-title">Add New Course</h1>
                <div class="user-profile">
                    <span>Admin User</span>
                    <img src="https://via.placeholder.com/40/4CAF50/FFFFFF" alt="Admin Avatar" class="user-avatar">
                </div>
            </header>

            <section class="card form-card">
                <h2>Create a New Courses</h2>
                <?php if ($message): ?>
                    <div class="<?php echo $message_type; ?>-message">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                <form action="add_course.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="title">Course Title</label>
                        <input type="text" id="title" name="title" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Course Description</label>
                        <textarea id="description" name="description" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="instructor">Instructor</label>
                        <select id="instructor" name="instructor_id" required>
                            <option value="">Select Instructor</option>
                            <?php foreach ($instructors as $inst): ?>
                                <option value="<?php echo htmlspecialchars($inst['instructor_id']); ?>"><?php echo htmlspecialchars($inst['name']); ?></option>
                            <?php endforeach; ?>
                            <?php if (empty($instructors)): ?>
                                <option value="1">Demo Instructor (No instructors in DB)</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Web Development">Web Development</option>
                            <option value="Design">Design</option>
                            <option value="Marketing">Marketing</option>
                            <option value="Programming">Programming</option>
                            <option value="Data Science">Data Science</option>
                            <option value="Business">Business</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="price">Price ($)</label>
                        <input type="number" id="price" name="price" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label for="thumbnail">Course Thumbnail</label>
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/*">
                    </div>
                    <div class="form-actions">
                        <a href="../manage_courses.php" class="btn btn-cancel">Cancel</a>
                        <button type="submit" class="btn btn-submit">Add Course</button>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>
</html>