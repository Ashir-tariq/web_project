<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - Instructor Panel</title>
    <link rel="stylesheet" href="instructor_css/my_courses_style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> 
</head>
<body>
    <div class="dashboard-container">
        
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3 class="logo"><i class="fas fa-chalkboard-teacher"></i> Instructor Panel</h3>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li class="active"><a href="my_courses.php"><i class="fas fa-book"></i> My Courses</a></li>
                    <li><a href="add_courses.php"><i class="fas fa-plus-circle"></i> Add New Course</a></li>
                    <li><a href="add_lecture.php"><i class="fas fa-video"></i> Add Lecture</a></li>
                    <li><a href="edit_courses.php"><i class="fas fa-edit"></i> Edit Course</a></li>
                    <li ><a href="show_income.php"><i class="fas fa-dollar-sign"></i> My Earnings</a></li> 
                    <li><a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li> 
                </ul>
            </nav>
        </aside>

        
        <main class="main-content">
            <header class="main-header">
                <h1 class="page-title">My Course Management</h1>
                <div class="user-profile">
                    <img src="https://via.placeholder.com/40" alt="User Avatar" class="user-avatar">
                    <span>Ashir (Instructor)</span>
                </div>
            </header>

            <section class="course-list-management">
                <div class="course-controls">
                    <h2>Your Active Courses (9)</h2>
                    <a href="add_course.php" class="btn-submit"><i class="fas fa-plus"></i> Create New Course</a>
                </div>

                <div class="courses-grid">
                    
                    <div class="course-card">
                        <div class="course-thumbnail" style="background-image: url('https://via.placeholder.com/300x150?text=Advanced+PHP');"></div>
                        <div class="course-info">
                            <h3>Advanced PHP & MySQL</h3>
                            <p class="course-stats"><i class="fas fa-users"></i> 40 Students | <i class="fas fa-video"></i> 10 Lectures</p>
                            <p class="course-status status-published">Published</p>
                            <div class="course-actions">
                                <a href="edit_course.php?id=1" class="btn-manage btn-edit"><i class="fas fa-edit"></i> Edit Details</a>
                                <a href="add_lecture.php?id=1" class="btn-manage btn-lecture"><i class="fas fa-plus"></i> Add Lecture</a>
                            </div>
                        </div>
                    </div>

                    <div class="course-card">
                        <div class="course-thumbnail" style="background-image: url('https://via.placeholder.com/300x150?text=Web+Basics');"></div>
                        <div class="course-info">
                            <h3>Web Development Basics</h3>
                            <p class="course-stats"><i class="fas fa-users"></i> 75 Students | <i class="fas fa-video"></i> 15 Lectures</p>
                            <p class="course-status status-published">Published</p>
                            <div class="course-actions">
                                <a href="edit_course.php?id=2" class="btn-manage btn-edit"><i class="fas fa-edit"></i> Edit Details</a>
                                <a href="add_lecture.php?id=2" class="btn-manage btn-lecture"><i class="fas fa-plus"></i> Add Lecture</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="course-card">
                        <div class="course-thumbnail" style="background-image: url('https://via.placeholder.com/300x150?text=Design+Fund');"></div>
                        <div class="course-info">
                            <h3>Graphic Design Fundamentals</h3>
                            <p class="course-stats"><i class="fas fa-users"></i> 25 Students | <i class="fas fa-video"></i> 8 Lectures</p>
                            <p class="course-status status-draft">Draft</p>
                            <div class="course-actions">
                                <a href="edit_course.php?id=3" class="btn-manage btn-edit"><i class="fas fa-edit"></i> Edit Details</a>
                                <a href="add_lecture.php?id=3" class="btn-manage btn-lecture"><i class="fas fa-plus"></i> Add Lecture</a>
                            </div>
                        </div>
                    </div>

                    <div class="course-card">
                        <div class="course-thumbnail" style="background-image: url('https://via.placeholder.com/300x150?text=Databases');"></div>
                        <div class="course-info">
                            <h3>Database Management</h3>
                            <p class="course-stats"><i class="fas fa-users"></i> 50 Students | <i class="fas fa-video"></i> 8 Lectures</p>
                            <p class="course-status status-published">Published</p>
                            <div class="course-actions">
                                <a href="edit_course.php?id=4" class="btn-manage btn-edit"><i class="fas fa-edit"></i> Edit Details</a>
                                <a href="add_lecture.php?id=4" class="btn-manage btn-lecture"><i class="fas fa-plus"></i> Add Lecture</a>
                            </div>
                        </div>
                    </div>

                </div>
            </section>
        </main>
    </div>
</body>
</html>