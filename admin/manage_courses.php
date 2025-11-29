<?php
session_start();
require_once '../config/database.php'; // Correct path to database.php

// --- Authentication Check (DEMO VERSION) ---
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    // For demonstration, manually set session for an admin user
    $_SESSION['user_id'] = 1;
    $_SESSION['role'] = 'admin';
    $_SESSION['username'] = 'Admin User'; // Just for display
}

// --- Handle Course Deletion ---
if (isset($_GET['delete_course_id'])) {
    $course_id_to_delete = $_GET['delete_course_id'];
    $delete_sql = "DELETE FROM courses WHERE course_id = ?";
    $stmt = $conn->prepare($delete_sql);
    
    if ($stmt) {
        $stmt->bind_param("i", $course_id_to_delete);
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Course deleted successfully!";
        } else {
            $_SESSION['error_message'] = "Error deleting course: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $_SESSION['error_message'] = "Failed to prepare delete statement: " . $conn->error;
    }
    header('Location: manage_courses.php'); // Redirect to prevent re-deletion on refresh
    exit();
}

// --- Server-side Search and Filter Logic ---
$search_term = $_GET['search'] ?? '';
$category_filter = $_GET['category'] ?? '';

$sql = "SELECT c.*, u.name AS instructor_name
        FROM courses c
        JOIN instructors i ON c.instructor_id = i.instructor_id
        JOIN users u ON i.user_id = u.user_id
        WHERE 1=1"; // Start with a true condition to easily append WHERE clauses

$params = [];
$types = "";

if (!empty($search_term)) {
    $sql .= " AND (c.title LIKE ? OR u.name LIKE ?)";
    $params[] = '%' . $search_term . '%';
    $params[] = '%' . $search_term . '%';
    $types .= "ss"; // two strings
}

if (!empty($category_filter)) {
    $sql .= " AND c.category = ?";
    $params[] = $category_filter;
    $types .= "s"; // one string
}

$sql .= " ORDER BY c.created_at DESC";

// Prepare and execute the statement
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    $_SESSION['error_message'] = "Database error: " . $conn->error;
    $courses = []; // No courses if query preparation fails
} else {
    if (!empty($params)) {
        // Use call_user_func_array for bind_param if PHP version is older or for dynamic number of params
        // For PHP 5.6+, `...$params` is fine.
        $stmt->bind_param($types, ...$params);
    }
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $courses = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $courses[] = $row;
            }
        }
    } else {
        $_SESSION['error_message'] = "Error fetching courses: " . $stmt->error;
        $courses = [];
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses - Admin Panel</title>
    <link rel="stylesheet" href="admin_css/manage_courses_style.css"> 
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
                <h1 class="page-title">Course Management</h1>
                <div class="user-profile">
                    <span><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin User'); ?></span>
                    <img src="https://via.placeholder.com/40/4CAF50/FFFFFF" alt="Admin Avatar" class="user-avatar">
                </div>
            </header>

            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="success-message">
                    <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="error-message">
                    <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                </div>
            <?php endif; ?>

            <section class="top-actions-card card">
                <form action="manage_courses.php" method="GET" class="search-and-filter course-search-filter">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="courseSearch" name="search" placeholder="Search by course title or instructor..." value="<?php echo htmlspecialchars($search_term); ?>">
                    </div>
                    <select class="filter-select" id="categoryFilter" name="category" onchange="this.form.submit()">
                        <option value="">Filter by Category</option>
                        <option value="Web Development" <?php echo ($category_filter === 'Web Development' ? 'selected' : ''); ?>>Web Development</option>
                        <option value="Design" <?php echo ($category_filter === 'Design' ? 'selected' : ''); ?>>Design</option>
                        <option value="Marketing" <?php echo ($category_filter === 'Marketing' ? 'selected' : ''); ?>>Marketing</option>
                        <option value="Programming" <?php echo ($category_filter === 'Programming' ? 'selected' : ''); ?>>Programming</option>
                        <option value="Data Science" <?php echo ($category_filter === 'Data Science' ? 'selected' : ''); ?>>Data Science</option>
                        <option value="Business" <?php echo ($category_filter === 'Business' ? 'selected' : ''); ?>>Business</option>
                    </select>
                    <button type="submit" class="btn btn-primary" style="display:none;">Apply Filters</button>
                    <a href="additional/add_course.php" class="btn btn-add-primary"><i class="fas fa-plus"></i> Create New Course</a>
                </form>
            </section>
            
            <section class="card data-table-card courses-table">
                <h2>All Courses (<?php echo count($courses); ?> Total)</h2>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Course Title</th>
                                <th>Instructor</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($courses)): ?>
                                <?php foreach ($courses as $course): ?>
                                    <tr>                                     
                                        <td data-label="Image" class="course-image-cell">
                                         <img src="/Learner/<?php echo htmlspecialchars($course['thumbnail']); ?>" alt="Course Thumbnail" class="course-thumbnail">
                                        </td>
                                        <td data-label="Course Title">
                                            <strong><?php echo htmlspecialchars($course['title']); ?></strong><br>
                                            <span class="course-short-desc"><?php echo htmlspecialchars(substr($course['description'], 0, 50)) . (strlen($course['description']) > 50 ? '...' : ''); ?></span>
                                        </td>
                                        <td data-label="Instructor"><?php echo htmlspecialchars($course['instructor_name']); ?></td>
                                        <td data-label="Category"><?php echo htmlspecialchars($course['category']); ?></td>
                                        <td data-label="Price" class="text-success">$<?php echo htmlspecialchars(number_format($course['price'], 2)); ?></td>
                                        <td data-label="Actions" class="action-buttons-cell">
                                            <button class="btn-action details" data-course-id="<?php echo $course['course_id']; ?>">
                                                <i class="fas fa-eye"></i> Details
                                            </button>
                                            <a href="additional/edit_course.php?id=<?php echo $course['course_id']; ?>" class="btn-action edit">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <button class="btn-action remove delete-course-btn" data-course-id="<?php echo $course['course_id']; ?>">
                                                <i class="fas fa-trash"></i> Remove
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 20px;">No courses found. <?php if (!empty($search_term) || !empty($category_filter)) echo "Please adjust your search and filters."; ?></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>

    <div id="courseDetailsModal" class="modal-overlay">
        <div class="modal-content">
            <button class="modal-close-btn">&times;</button>
            <h3>Course Details</h3>
            <div class="modal-body">
                </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Optional: Submit form on pressing Enter in search box
            const courseSearchInput = document.getElementById('courseSearch');
            courseSearchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault(); // Prevent default form submission via JS for search field
                    this.form.submit();
                }
            });

            // --- Course Details Modal ---
            const detailsModal = document.getElementById('courseDetailsModal');
            const modalCloseBtn = detailsModal.querySelector('.modal-close-btn');
            const modalBody = detailsModal.querySelector('.modal-body');

            document.querySelectorAll('.btn-action.details').forEach(button => {
                button.addEventListener('click', function() {
                    const courseId = this.dataset.courseId;
                    fetchCourseDetails(courseId);
                });
            });

            modalCloseBtn.addEventListener('click', function() {
                detailsModal.classList.remove('active');
            });

            detailsModal.addEventListener('click', function(event) {
                if (event.target === detailsModal) {
                    detailsModal.classList.remove('active');
                }
            });

            function fetchCourseDetails(courseId) {
                const coursesData = <?php echo json_encode($courses); ?>; // PHP array converted to JS array
                const course = coursesData.find(c => c.course_id == courseId);

                if (course) {
                    modalBody.innerHTML = `
                        <div class="course-detail-item">
                            <strong>ID:</strong> <span>${course.course_id}</span>
                        </div>
                        <div class="course-detail-item">
                            <strong>Title:</strong> <span>${course.title}</span>
                        </div>
                        <div class="course-detail-item">
                            <strong>Instructor:</strong> <span>${course.instructor_name}</span>
                        </div>
                        <div class="course-detail-item">
                            <strong>Category:</strong> <span>${course.category}</span>
                        </div>
                        <div class="course-detail-item">
                            <strong>Price:</strong> <span>$${parseFloat(course.price).toFixed(2)}</span>
                        </div>
                        <div class="course-detail-item">
                            <strong>Created At:</strong> <span>${new Date(course.created_at).toLocaleString()}</span>
                        </div>
                        ${course.thumbnail && course.thumbnail !== '' ? `<img src="/Learner/${course.thumbnail}" alt="Course Thumbnail" class="course-thumbnail-preview">` : '<img src="https://via.placeholder.com/200x120/CCCCCC/FFFFFF?text=No+Img" alt="No Thumbnail" class="course-thumbnail-preview">'}
                        <div class="course-description">
                            <strong>Description:</strong>
                            <p>${course.description}</p>
                        </div>
                    `;
                    detailsModal.classList.add('active');
                } else {
                    alert('Course details not found!');
                }
            }
            
            // Removed getCourseStatusClass as status column is not used.

            // --- Delete Course Confirmation ---
            document.querySelectorAll('.delete-course-btn').forEach(button => {
                button.addEventListener('click', function(event) {
                    const courseId = this.dataset.courseId;
                    if (confirm('Are you sure you want to delete this course? This action cannot be undone.')) {
                        window.location.href = 'manage_courses.php?delete_course_id=' + courseId;
                    }
                });
            });
        });
    </script>
</body>
</html>

<?php
// Close database connection after all operations and HTML output
if ($conn) {
    $conn->close();
}
?>