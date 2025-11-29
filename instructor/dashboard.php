<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructor Dashboard</title>
    <link rel="stylesheet" href="instructor_css/dash_style.css">
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> </head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3 class="logo"><i class="fas fa-chalkboard-teacher"></i> Instructor Panel</h3>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li class="active"><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="my_courses.php"><i class="fas fa-book"></i> My Courses</a></li>
                    <li><a href="add_courses.php"><i class="fas fa-plus-circle"></i> Add New Course</a></li>
                    <li><a href="add_lecture.php"><i class="fas fa-video"></i> Add Lecture</a></li>
                    <li><a href="edit_courses.php"><i class="fas fa-edit"></i> Edit Course</a></li>
                    <li ><a href="show_income.php"><i class="fas fa-dollar-sign"></i> My Earnings</a></li> 
                    <li><a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li> </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="main-header">
                <h1 class="page-title">Welcome, Instructor!</h1>
                <div class="user-profile">
                    <img src="https://via.placeholder.com/40" alt="User Avatar" class="user-avatar">
                    <span>Ashir (Instructor)</span> </div>
            </header>

            <section class="dashboard-overview">
                <div class="overview-card">
                    <div class="card-icon"><i class="fas fa-book-open"></i></div>
                    <div class="card-info">
                        <h3>Total Courses</h3>
                        <p class="count">12</p> </div>
                </div>
                <div class="overview-card">
                    <div class="card-icon"><i class="fas fa-users"></i></div>
                    <div class="card-info">
                        <h3>Total Students</h3>
                        <p class="count">345</p> </div>
                </div>
                <div class="overview-card">
                    <div class="card-icon"><i class="fas fa-graduation-cap"></i></div>
                    <div class="card-info">
                        <h3>Courses Active</h3>
                        <p class="count">9</p> </div>
                </div>
                <div class="overview-card">
                    <div class="card-icon"><i class="fas fa-comments"></i></div>
                    <div class="card-info">
                        <h3>New Messages</h3>
                        <p class="count">5</p> </div>
                </div>
            </section>

            <section class="recent-activity">
                <h2>Recent Activities</h2>
                <div class="activity-list">
                    <div class="activity-item">
                        <span class="activity-icon"><i class="fas fa-check-circle"></i></span>
                        <p>You added a new lecture to **"Web Development Basics"**</p>
                        <span class="activity-time">2 hours ago</span>
                    </div>
                    <div class="activity-item">
                        <span class="activity-icon"><i class="fas fa-user-plus"></i></span>
                        <p>**John Doe** enrolled in **"Advanced PHP"**</p>
                        <span class="activity-time">5 hours ago</span>
                    </div>
                    <div class="activity-item">
                        <span class="activity-icon"><i class="fas fa-edit"></i></span>
                        <p>You updated **"Database Management"** course details</p>
                        <span class="activity-time">1 day ago</span>
                    </div>
                    <div class="activity-item">
                        <span class="activity-icon"><i class="fas fa-comment-alt"></i></span>
                        <p>New comment on **"JavaScript Fundamentals"**</p>
                        <span class="activity-time">2 days ago</span>
                    </div>
                </div>
            </section>

            <section class="my-courses-summary">
                <h2>My Courses</h2>
                <div class="course-list-summary">
                    <div class="course-card-summary">
                        <h3>Web Development Basics</h3>
                        <p>Students: 75 | Lectures: 15</p>
                        <a href="edit_course.php?id=1" class="btn-small">Manage Course</a>
                    </div>
                    <div class="course-card-summary">
                        <h3>Advanced PHP</h3>
                        <p>Students: 40 | Lectures: 10</p>
                        <a href="edit_course.php?id=2" class="btn-small">Manage Course</a>
                    </div>
                    <div class="course-card-summary">
                        <h3>Database Management</h3>
                        <p>Students: 50 | Lectures: 8</p>
                        <a href="edit_course.php?id=3" class="btn-small">Manage Course</a>
                    </div>
                </div>
                <a href="my_courses.php" class="btn-view-all">View All My Courses <i class="fas fa-arrow-right"></i></a>
            </section>

        </main>
    </div>
</body>
</html>