<?php
// Start the session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- Basic Authentication Check ---
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'student') {
    header("location: ../auth/login.php");
    exit();
}

// Include database connection (adjust path if db_connect.php is elsewhere)
require_once '../config/database.php';

// Fetch user data from session
$user_name = $_SESSION["name"];
$user_email = $_SESSION["email"];
$user_id = $_SESSION["user_id"];

// --- Mock Data for All Enrolled Courses (Replace with actual database fetches) ---
// In a real application, you would run a SELECT query JOINing users and courses tables 
// based on the $user_id.

$all_enrolled_courses = [
    // Completed Course
    ['id' => 101, 'title' => 'Introduction to Web Development', 'progress' => 100, 'instructor' => 'Jane Doe', 'img' => 'https://via.placeholder.com/150/4A90E2/FFFFFF?text=WebDev'],
    // In-Progress Courses
    ['id' => 102, 'title' => 'Advanced Python Programming', 'progress' => 50, 'instructor' => 'John Smith', 'img' => 'https://via.placeholder.com/150/50BFEA/FFFFFF?text=Python'],
    ['id' => 103, 'title' => 'Data Science Fundamentals', 'progress' => 20, 'instructor' => 'Alice Johnson', 'img' => 'https://via.placeholder.com/150/FFC107/FFFFFF?text=DataSci'],
    ['id' => 104, 'title' => 'Creative Writing Workshop', 'progress' => 90, 'instructor' => 'Emily White', 'img' => 'https://via.placeholder.com/150/8A4A90/FFFFFF?text=Writing'],
    // Not Started Course
    ['id' => 105, 'title' => 'Digital Marketing Strategy', 'progress' => 0, 'instructor' => 'Mark Benson', 'img' => 'https://via.placeholder.com/150/2E8B57/FFFFFF?text=Digital'],
    // More In-Progress
    ['id' => 106, 'title' => 'SQL for Data Analysis', 'progress' => 75, 'instructor' => 'Sara Lee', 'img' => 'https://via.placeholder.com/150/FF6347/FFFFFF?text=SQL'],
];

// --- Apply Sorting/Filtering Logic (Optional but good for a full page) ---
$sort_by = $_GET['sort'] ?? 'title_asc';

if ($sort_by === 'progress_desc') {
    usort($all_enrolled_courses, function($a, $b) {
        return $b['progress'] <=> $a['progress'];
    });
} elseif ($sort_by === 'progress_asc') {
    usort($all_enrolled_courses, function($a, $b) {
        return $a['progress'] <=> $b['progress'];
    });
}
// Default is title_asc (alphabetical), which PHP does naturally if no sort is applied.

// Close database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - Student Portal</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> 
    
    <link rel="stylesheet" href="../admin_css/admin_base.css"> 
    <link rel="stylesheet" href="student_css/my_courses_style.css"> 
    <style>
        /* Add specific styles needed for this page layout */
        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }

        .course-card {
            padding: 0; /* Remove default card padding */
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .course-card:hover {
            transform: translateY(-5px); /* Lift animation on hover */
            box-shadow: 0 10px 20px rgba(74, 144, 226, 0.2);
        }

        .course-card-body {
            padding: 20px;
        }
        
        .course-card-header img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .course-card-body h4 {
            font-size: 1.25em;
            margin: 0 0 5px 0;
            color: var(--secondary-color);
        }
        
        .course-card-body p.instructor {
            font-size: 0.9em;
            color: var(--light-text-color);
            margin-bottom: 15px;
        }
        
        /* Redefine progress bar for better visibility on cards */
        .progress-bar-container {
            height: 10px;
            margin-bottom: 20px;
        }
        
        /* Filter/Sort Bar */
        .filter-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 25px;
            background-color: var(--card-background);
            border-radius: 10px;
            box-shadow: var(--shadow-light);
            margin-bottom: 30px;
        }
        
        .filter-bar label {
            font-weight: 500;
            margin-right: 10px;
            color: var(--secondary-color);
        }
        
        .filter-bar select {
            padding: 8px 12px;
            border-radius: 6px;
            border: 1px solid var(--border-color);
            font-size: 1em;
            cursor: pointer;
            transition: border-color 0.3s;
        }
        .filter-bar select:focus {
             outline: none;
             border-color: var(--primary-color);
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 0.8em;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .status-completed {
            background-color: var(--success-color);
            color: white;
        }
        
        .status-in-progress {
            background-color: var(--warning-color);
            color: var(--secondary-color);
        }
        
        .status-not-started {
            background-color: #e0e0e0;
            color: var(--light-text-color);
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
                    <li class='active'><a href="my_courses.php"><i class="fas fa-book-open"></i> My Courses</a></li>
                    <li><a href="watch_lecture.php"><i class="fas fa-video"></i> Lectures</a></li>
                    <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                    <li><a href="../auth/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li> 
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="main-header">
                <h1 class="page-title"><i class="fas fa-book-open"></i> My Courses</h1>
                <div class="user-profile">
                    <span><?php echo htmlspecialchars($user_email); ?></span>
                    <img src="https://via.placeholder.com/40/4A90E2/FFFFFF?text=S" alt="User Avatar" class="user-avatar">
                </div>
            </header>

            <div class="filter-bar">
                <form method="GET" action="my_courses.php" id="sortForm">
                    <label for="sort_by">Sort By:</label>
                    <select name="sort" id="sort_by" onchange="document.getElementById('sortForm').submit();">
                        <option value="title_asc" <?php if($sort_by === 'title_asc') echo 'selected'; ?>>Title (A-Z)</option>
                        <option value="progress_desc" <?php if($sort_by === 'progress_desc') echo 'selected'; ?>>Progress (High to Low)</option>
                        <option value="progress_asc" <?php if($sort_by === 'progress_asc') echo 'selected'; ?>>Progress (Low to High)</option>
                    </select>
                </form>
                <div>
                    <span style="font-weight: 500; color: var(--secondary-color);"><?php echo count($all_enrolled_courses); ?></span> Courses Enrolled
                </div>
            </div>

            <div class="course-grid">
                <?php foreach ($all_enrolled_courses as $course): ?>
                    <?php
                        // Determine status and badge class
                        if ($course['progress'] == 100) {
                            $status = 'Completed';
                            $status_class = 'status-completed';
                        } elseif ($course['progress'] > 0) {
                            $status = 'In Progress';
                            $status_class = 'status-in-progress';
                        } else {
                            $status = 'Not Started';
                            $status_class = 'status-not-started';
                        }
                    ?>
                    <div class="card course-card animate__animated animate__fadeInUp">
                        <div class="course-card-header">
                            <img src="<?php echo htmlspecialchars($course['img']); ?>" alt="Course Image">
                        </div>
                        <div class="course-card-body">
                            <span class="status-badge <?php echo $status_class; ?>"><?php echo $status; ?></span>
                            <h4><?php echo htmlspecialchars($course['title']); ?></h4>
                            <p class="instructor">Instructor: <?php echo htmlspecialchars($course['instructor']); ?></p>

                            <div class="progress-bar-container">
                                <div class="progress-bar" style="width: <?php echo $course['progress']; ?>%;"></div>
                                <span class="progress-text"><?php echo $course['progress']; ?>%</span>
                            </div>

                            <a href="watch_lecture.php?course_id=<?php echo $course['id']; ?>" class="btn-primary" style="width: 100%; display: flex; justify-content: center; margin-top: 0;">
                                <?php if ($course['progress'] == 100): ?>
                                    <i class="fas fa-eye"></i> View Certificate
                                <?php elseif ($course['progress'] > 0): ?>
                                    <i class="fas fa-play-circle"></i> Continue Learning
                                <?php else: ?>
                                    <i class="fas fa-plus-circle"></i> Start Course
                                <?php endif; ?>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </main>
    </div>

</body>
</html>