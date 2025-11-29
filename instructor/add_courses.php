<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Course - Instructor Panel</title>
    <link rel="stylesheet" href="instructor_css/add_courses_style.css"> 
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
                    <li><a href="my_courses.php"><i class="fas fa-book"></i> My Courses</a></li>
                    <li class="active"><a href="add_course.php"><i class="fas fa-plus-circle"></i> Add New Course</a></li>
                    <li><a href="add_lecture.php"><i class="fas fa-video"></i> Add Lecture</a></li>
                    <li><a href="edit_courses.php"><i class="fas fa-edit"></i> Edit Course</a></li>
                    <li ><a href="show_income.php"><i class="fas fa-dollar-sign"></i> My Earnings</a></li> 
                    <li><a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li> 
                </ul>
            </nav>
        </aside>

        
        <main class="main-content">
            <header class="main-header">
                <h1 class="page-title">Create New Course</h1>
                <div class="user-profile">
                    <img src="https://via.placeholder.com/40" alt="User Avatar" class="user-avatar">
                    <span>Ashir (Instructor)</span>
                </div>
            </header>

            <section class="form-section">
                <h2>Course Details</h2>
                
                <form action="process_add_course.php" method="POST" enctype="multipart/form-data" class="course-form">
                    
                    <div class="form-group">
                        <label for="course_title">Course Title <span class="required">*</span></label>
                        <input type="text" id="course_title" name="course_title" required placeholder="e.g., Advanced Web Development with PHP">
                    </div>

                    <div class="form-group">
                        <label for="course_category">Category <span class="required">*</span></label>
                        <select id="course_category" name="course_category" required>
                            <option value="">-- Select Category --</option>
                            <option value="web_dev">Web Development</option>
                            <option value="data_sci">Data Science</option>
                            <option value="mobile_dev">Mobile App Development</option>
                            <option value="design">Graphic Design</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="course_level">Difficulty Level <span class="required">*</span></label>
                        <select id="course_level" name="course_level" required>
                            <option value="">-- Select Level --</option>
                            <option value="beginner">Beginner</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="advanced">Advanced</option>
                            <option value="all">All Levels</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="course_price">Price (PKR) <span class="required">*</span></label>
                        <input type="number" id="course_price" name="course_price" required min="0" placeholder="e.g., 5000">
                    </div>

                    <div class="form-group">
                        <label for="course_prereq">Prerequisites (What students should know)</label>
                        <textarea id="course_prereq" name="course_prereq" rows="3" placeholder="List skills or knowledge needed before taking this course..."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="course_desc">Course Description <span class="required">*</span></label>
                        <textarea id="course_desc" name="course_desc" rows="6" required placeholder="A detailed description covering the topics and learning outcomes."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="course_thumbnail">Course Thumbnail Image <span class="required">*</span></label>
                        <input type="file" id="course_thumbnail" name="course_thumbnail" accept="image/*" required>
                        <p class="file-note">Upload a clear image for your course cover (Max 2MB).</p>
                    </div>

                    <div class="form-group button-group">
                        <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Save Course</button>
                        <button type="reset" class="btn-cancel"><i class="fas fa-undo"></i> Reset Form</button>
                    </div>
                </form>
                </section>
        </main>
    </div>
</body>
</html>