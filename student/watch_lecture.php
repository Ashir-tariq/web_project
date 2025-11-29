<?php
// watch_lecture.php (Simplified - No automatic progress tracking)

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- Authentication Check ---
// Ensures only logged-in students can access this page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'student') {
    header("location: ../auth/login.php");
    exit();
}

require_once '../config/database.php'; 

// 1. Sanitize and validate lesson ID
$lesson_id = $_GET['lesson_id'] ?? 103; // Default to a mock ID for testing
$lesson_id = (int)$lesson_id;

// --- MOCK DATA SECTION (REPLACE WITH REAL DB QUERIES) ---
// ******************************************************
// NOTE: In a real system, these arrays would be populated by querying your database
// using $lesson_id.
// ******************************************************

// Fetch current lesson details from 'lessons' table based on $lesson_id
// Example Query: SELECT id, course_id, title, video_url, lesson_order FROM lessons WHERE id = ?
$current_lesson = [
    'id' => $lesson_id,
    'course_id' => 201, 
    'title' => 'Lecture 3: Understanding PHP Sessions & Cookies',
    'video_url' => 'http://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4', 
    'description' => 'This lecture covers the fundamental concepts of PHP session management, including starting a session, setting and getting session variables, and destroying the session safely.'
];

// Fetch course title from 'courses' table based on $current_lesson['course_id']
// Example Query: SELECT title FROM courses WHERE course_id = ?
$course_title = "Backend Development with PHP"; 

// Fetch all lessons for the sidebar navigation, linked to $current_lesson['course_id']
// Example Query: SELECT id, title, type, lesson_order FROM lessons WHERE course_id = ? ORDER BY lesson_order
$course_lessons = [
    ['id' => 101, 'title' => 'Module 1: Introduction to Web', 'type' => 'video'],
    ['id' => 102, 'title' => 'Lecture 2: HTML & CSS Review', 'type' => 'video'],
    ['id' => 103, 'title' => 'Lecture 3: PHP Sessions & Cookies', 'type' => 'video'], // Current lesson
    ['id' => 104, 'title' => 'Lecture 4: Database Connection', 'type' => 'video'],
    ['id' => 105, 'title' => 'Quiz 1: Core Concepts', 'type' => 'quiz'],
    ['id' => 106, 'title' => 'Project: Simple Login System', 'type' => 'project'],
];
// --- END MOCK DATA SECTION ---

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Watch: <?php echo htmlspecialchars($current_lesson['title']); ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> 
    
    <link rel="stylesheet" href="../admin_css/admin_base.css"> 
    <link rel="stylesheet" href="student_css/watch_lecture_style.css"> 
    
</head>
<body>
    
    <div class="lecture-page-container">

        <aside class="lesson-sidebar">
            <div class="sidebar-header">
                Course: <?php echo htmlspecialchars($course_title); ?>
            </div>
            <ul class="lesson-list">
                <?php foreach ($course_lessons as $lesson): ?>
                    <?php 
                        // Highlight the current lesson in the sidebar
                        $is_current = ($lesson['id'] == $current_lesson['id']) ? 'current' : '';
                        
                        // Determine icon based on lesson type
                        $icon_class = 'fas fa-video';
                        if ($lesson['type'] === 'quiz') $icon_class = 'fas fa-question-circle';
                        if ($lesson['type'] === 'project') $icon_class = 'fas fa-scroll';
                    ?>
                    <li class="<?php echo $is_current; ?>">
                        <a href="watch_lecture.php?lesson_id=<?php echo $lesson['id']; ?>">
                            <span class="lesson-icon"><i class="<?php echo $icon_class; ?>"></i></span>
                            <span class="lesson-title"><?php echo htmlspecialchars($lesson['title']); ?></span>
                            </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </aside>

        <main class="video-main-area">
            
            <div class="video-player-container">
                <video id="courseVideo" controls preload="auto" poster="https://via.placeholder.com/1280x720/4A90E2/FFFFFF?text=<?php echo urlencode($current_lesson['title']); ?>">
                    <source src="<?php echo htmlspecialchars($current_lesson['video_url']); ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>

            <div class="lesson-details-card">
                <a href="my_courses.php" class="course-title-link"><i class="fas fa-arrow-left"></i> Back to <?php echo htmlspecialchars($course_title); ?></a>
                <h1><?php echo htmlspecialchars($current_lesson['title']); ?></h1>
                <p class="light-text-color">
                    <?php echo htmlspecialchars($current_lesson['description']); ?>
                </p>
                </div>
            
        </main>
    </div>
    
    </body>
</html>