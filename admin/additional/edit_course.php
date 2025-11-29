<?php
session_start();
require_once '../../config/database.php'; // Aapki database connection file

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    // header('Location: ../auth/login.php');
    // exit();
    $_SESSION['user_id'] = 1; // Demo admin
    $_SESSION['role'] = 'admin';
}

$course = null;
$message = '';
$message_type = '';
$course_id = $_GET['id'] ?? null;

// Fetch course data if ID is provided
if ($course_id) {
    $sql = "SELECT c.*, u.name AS instructor_name, i.instructor_id 
            FROM courses c
            JOIN instructors i ON c.instructor_id = i.instructor_id
            JOIN users u ON i.user_id = u.user_id
            WHERE c.course_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $course = $result->fetch_assoc();
    } else {
        $message = "Course not found.";
        $message_type = 'error';
    }
    $stmt->close();
} else {
    $message = "No course ID provided.";
    $message_type = 'error';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $course_id) {
    // Validate and sanitize inputs
    $title = htmlspecialchars($_POST['title'] ?? '');
    $description = htmlspecialchars($_POST['description'] ?? '');
    $price = filter_var($_POST['price'] ?? 0, FILTER_VALIDATE_FLOAT);
    $category = htmlspecialchars($_POST['category'] ?? '');
    $instructor_id = filter_var($_POST['instructor_id'] ?? $course['instructor_id'], FILTER_VALIDATE_INT);

    // Error handling for invalid inputs
    if ($price === false || $instructor_id === false) {
        $message = "Invalid input for price or instructor.";
        $message_type = 'error';
    }

    $thumbnail = $course['thumbnail']; // Keep existing thumbnail by default if no new one is uploaded

    // Handle thumbnail upload if a new one is provided
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/thumbnails/'; // Relative path from admin/courses/
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $file_extension = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
        $new_file_name = uniqid('thumb_') . '.' . $file_extension;
        $upload_path = $upload_dir . $new_file_name;

        if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $upload_path)) {
            // Delete old thumbnail if it exists and is not a default/placeholder image
            if ($course['thumbnail'] && file_exists($course['thumbnail']) && strpos($course['thumbnail'], 'placeholder') === false) {
                unlink($course['thumbnail']); // Delete the physical file
            }
            $thumbnail =  'admin/uploads/thumbnails/' . $new_file_name; 
        } else {
            $message = "Failed to upload new thumbnail.";
            $message_type = 'error';
        }
    }

    if ($message_type !== 'error') {
        $sql = "UPDATE courses SET instructor_id = ?, title = ?, description = ?, thumbnail = ?, price = ?, category = ? WHERE course_id = ?";
        $stmt = $conn->prepare($sql);
        // "isssdsi" -> i: int, s: string, s: string, s: string, d: double, s: string, i: int
        $stmt->bind_param("isssdsi", $instructor_id, $title, $description, $thumbnail, $price, $category, $course_id);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Course updated successfully!";
            header('Location: ../manage_courses.php');
            exit();
        } else {
            $message = "Error updating course: " . $conn->error;
            $message_type = 'error';
        }
        $stmt->close();
    }
}

// Fetch instructors for the dropdown in the form (always need this for the form)
$instructors = [];
$instructor_result = $conn->query("SELECT i.instructor_id, u.name FROM instructors i JOIN users u ON i.user_id = u.user_id");
if ($instructor_result && $instructor_result->num_rows > 0) {
    while($row = $instructor_result->fetch_assoc()) {
        $instructors[] = $row;
    }
}

$conn->close(); // Close database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - Admin Panel</title>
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
                    <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li class="active"><a href="manage_courses.php"><i class="fas fa-book-open"></i> Courses</a></li>
                    <li><a href="manage_instructors.php"><i class="fas fa-chalkboard-teacher"></i> Instructors</a></li>
                    <li><a href="manage_users.php"><i class="fas fa-users"></i> Students/Users</a></li>
                    <li><a href="manage_payments.php"><i class="fas fa-dollar-sign"></i> Payments</a></li>
                    <li><a href="manage_reviews.php"><i class="fas fa-star"></i> Reviews</a></li>
                    <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                    <li><a href="../auth/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li> 
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="main-header">
                <h1 class="page-title">Edit Course</h1>
                <div class="user-profile">
                    <span>Admin User</span>
                    <img src="https://via.placeholder.com/40/4CAF50/FFFFFF" alt="Admin Avatar" class="user-avatar">
                </div>
            </header>

            <section class="card form-card">
                <h2>Edit Course: <?php echo htmlspecialchars($course['title'] ?? 'N/A'); ?></h2>
                <?php if ($message): ?>
                    <div class="<?php echo $message_type; ?>-message">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <?php if ($course): ?>
                    <form action="edit_course.php?id=<?php echo htmlspecialchars($course_id); ?>" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="title">Course Title</label>
                            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($course['title']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="description">Course Description</label>
                            <textarea id="description" name="description" required><?php echo htmlspecialchars($course['description']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="instructor">Instructor</label>
                            <select id="instructor" name="instructor_id" required>
                                <option value="">Select Instructor</option>
                                <?php foreach ($instructors as $inst): ?>
                                    <option value="<?php echo htmlspecialchars($inst['instructor_id']); ?>" 
                                            <?php echo ($inst['instructor_id'] == $course['instructor_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($inst['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="category">Category</label>
                            <select id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="Web Development" <?php echo ($course['category'] == 'Web Development') ? 'selected' : ''; ?>>Web Development</option>
                                <option value="Design" <?php echo ($course['category'] == 'Design') ? 'selected' : ''; ?>>Design</option>
                                <option value="Marketing" <?php echo ($course['category'] == 'Marketing') ? 'selected' : ''; ?>>Marketing</option>
                                <option value="Programming" <?php echo ($course['category'] == 'Programming') ? 'selected' : ''; ?>>Programming</option>
                                <option value="Data Science" <?php echo ($course['category'] == 'Data Science') ? 'selected' : ''; ?>>Data Science</option>
                                <option value="Business" <?php echo ($course['category'] == 'Business') ? 'selected' : ''; ?>>Business</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="price">Price ($)</label>
                            <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo htmlspecialchars($course['price']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="thumbnail">Course Thumbnail</label>
                            <input type="file" id="thumbnail" name="thumbnail" accept="image/*">
                            <?php if ($course['thumbnail']): ?>
                                <div class="current-thumbnail-preview">
                                    <p>Current Thumbnail:</p>
                                    <img src="/Learner/<?php echo htmlspecialchars($course['thumbnail']); ?>" alt="Current Thumbnail">
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="form-actions">
                            <a href="../manage_courses.php" class="btn btn-cancel">Cancel</a>
                            <button type="submit" class="btn btn-submit">Update Course</button>
                        </div>
                    </form>
                <?php else: ?>
                    <p>Course details could not be loaded. Please go back to <a href="manage_courses.php">Manage Courses</a>.</p>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>
</html>