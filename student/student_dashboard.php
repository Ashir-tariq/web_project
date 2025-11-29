<?php
// Start the session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- Basic Authentication Check ---
// Assuming 'loggedin' and 'role' are set during login/registration
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'student') {
    header("location: ../auth/login.php"); // Redirect to login page if not logged in or not a student
    exit();
}

// Include database connection (adjust path if db_connect.php is elsewhere)
require_once '../config/database.php';

// Fetch user data from session
$user_id = $_SESSION["user_id"];
$user_name = $_SESSION["name"];
$user_email = $_SESSION["email"];
$user_role = $_SESSION["role"];

// --- Mock Data for Dashboard (Replace with actual database fetches) ---
// In a real application, you'd fetch this from your database
$total_courses_enrolled = 7;
$courses_completed = 3;
$progress_percentage = ($total_courses_enrolled > 0) ? round(($courses_completed / $total_courses_enrolled) * 100) : 0;

$recent_courses = [
    ['id' => 101, 'title' => 'Introduction to Web Development', 'progress' => 75, 'instructor' => 'Jane Doe', 'img' => 'https://via.placeholder.com/150/4A90E2/FFFFFF?text=WebDev'],
    ['id' => 102, 'title' => 'Advanced Python Programming', 'progress' => 50, 'instructor' => 'John Smith', 'img' => 'https://via.placeholder.com/150/50BFEA/FFFFFF?text=Python'],
    ['id' => 103, 'title' => 'Data Science Fundamentals', 'progress' => 20, 'instructor' => 'Alice Johnson', 'img' => 'https://via.placeholder.com/150/FFC107/FFFFFF?text=DataSci'],
    ['id' => 104, 'title' => 'Creative Writing Workshop', 'progress' => 90, 'instructor' => 'Emily White', 'img' => 'https://via.placeholder.com/150/8A4A90/FFFFFF?text=Writing']
];

$upcoming_deadlines = [
    ['task' => 'Assignment 3: Web Dev Project', 'course' => 'Introduction to Web Development', 'due_date' => '2023-11-15'],
    ['task' => 'Quiz: Python Functions', 'course' => 'Advanced Python Programming', 'due_date' => '2023-11-20'],
    ['task' => 'Final Exam: Data Science', 'course' => 'Data Science Fundamentals', 'due_date' => '2023-12-01']
];

// Close database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> 
    
    <link rel="stylesheet" href="../admin_css/admin_base.css"> 
    <link rel="stylesheet" href="student_css/student_dash_style.css"> 
</head>
<body>
    
    <div class="dashboard-container">
        
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3 class="logo"><i class="fas fa-graduation-cap"></i> Student Portal</h3>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li class='active'><a href="student_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="my_courses.php"><i class="fas fa-book-open"></i> My Courses</a></li>
                    <li><a href="watch_lecture.php"><i class="fas fa-video"></i> Lectures</a></li>
                    <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                    <li><a href="../auth/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li> 
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="main-header">
                <h1 class="page-title">Hello, <?php echo htmlspecialchars($user_name); ?>!</h1>
                <div class="user-profile">
                    <span><?php echo htmlspecialchars($user_email); ?></span>
                    <img src="https://via.placeholder.com/40/4A90E2/FFFFFF?text=S" alt="User Avatar" class="user-avatar">
                </div>
            </header>

            <div class="overview-cards">
                <div class="card overview-card animate__animated animate__fadeInUp">
                    <div class="card-icon"><i class="fas fa-book-reader"></i></div>
                    <div class="card-info">
                        <h3>Enrolled Courses</h3>
                        <p class="card-value"><?php echo $total_courses_enrolled; ?></p>
                    </div>
                </div>
                <div class="card overview-card animate__animated animate__fadeInUp animate__delay-0-2s">
                    <div class="card-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="card-info">
                        <h3>Courses Completed</h3>
                        <p class="card-value"><?php echo $courses_completed; ?></p>
                    </div>
                </div>
                <div class="card overview-card animate__animated animate__fadeInUp animate__delay-0-4s">
                    <div class="card-icon"><i class="fas fa-chart-line"></i></div>
                    <div class="card-info">
                        <h3>Overall Progress</h3>
                        <p class="card-value"><?php echo $progress_percentage; ?>%</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-sections">
                
                <section class="card recent-courses animate__animated animate__fadeInLeft">
                    <h2><i class="fas fa-history"></i> Your Recent Courses</h2>
                    <div class="course-list">
                        <?php foreach ($recent_courses as $course): ?>
                            <div class="course-item">
                                <img src="<?php echo htmlspecialchars($course['img']); ?>" alt="<?php echo htmlspecialchars($course['title']); ?>" class="course-thumbnail">
                                <div class="course-details">
                                    <h4><?php echo htmlspecialchars($course['title']); ?></h4>
                                    <p class="instructor-name">by <?php echo htmlspecialchars($course['instructor']); ?></p>
                                    <div class="progress-bar-container">
                                        <div class="progress-bar" style="width: <?php echo $course['progress']; ?>%;"></div>
                                        <span class="progress-text"><?php echo $course['progress']; ?>% Complete</span>
                                    </div>
                                    <a href="watch_lecture.php?course_id=<?php echo $course['id']; ?>" class="btn-continue"><i class="fas fa-play-circle"></i> Continue Learning</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <a href="my_courses.php" class="view-all-link">View All Courses <i class="fas fa-arrow-right"></i></a>
                </section>

                <section class="card upcoming-deadlines animate__animated animate__fadeInRight">
                    <h2><i class="fas fa-calendar-alt"></i> Upcoming Deadlines</h2>
                    <ul class="deadline-list">
                        <?php foreach ($upcoming_deadlines as $deadline): ?>
                            <li>
                                <div class="deadline-info">
                                    <i class="fas fa-clipboard-list deadline-icon"></i>
                                    <div>
                                        <h4><?php echo htmlspecialchars($deadline['task']); ?></h4>
                                        <p><?php echo htmlspecialchars($deadline['course']); ?></p>
                                    </div>
                                </div>
                                <span class="deadline-date"><i class="far fa-calendar-check"></i> <?php echo date('M d, Y', strtotime($deadline['due_date'])); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="#" class="view-all-link">View Full Calendar <i class="fas fa-arrow-right"></i></a>
                </section>

            </div>

        </main>
    </div>

</body>
</html>