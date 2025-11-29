<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Lecture - Instructor Panel</title>
    <link rel="stylesheet" href="instructor_css/add_lecture_style.css"> 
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
                    <li><a href="add_courses.php"><i class="fas fa-plus-circle"></i> Add New Course</a></li>
                    <li class="active"><a href="add_lecture.php"><i class="fas fa-video"></i> Add Lecture</a></li>
                    <li><a href="edit_courses.php"><i class="fas fa-edit"></i> Edit Course</a></li>
                    <li ><a href="show_income.php"><i class="fas fa-dollar-sign"></i> My Earnings</a></li> 
                    <li><a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li> 
                </ul>
            </nav>
        </aside>

        
        <main class="main-content">
            <header class="main-header">
                <h1 class="page-title">Add New Lecture</h1>
                <div class="user-profile">
                    <img src="https://via.placeholder.com/40" alt="User Avatar" class="user-avatar">
                    <span>Ashir (Instructor)</span>
                </div>
            </header>

            <section class="form-section">
                <h2>Add Video Lecture to Course: Advanced PHP & MySQL</h2>
                
                <form action="process_add_lecture.php" method="POST" enctype="multipart/form-data" class="course-form">
                    
                    <input type="hidden" name="course_id" value="123">

                    <div class="form-group">
                        <label for="lecture_title">Lecture Title <span class="required">*</span></label>
                        <input type="text" id="lecture_title" name="lecture_title" required 
                               placeholder="e.g., Lecture 1: Introduction to OOP in PHP">
                    </div>

                    <div class="form-group">
                        <label for="lecture_section">Section/Module <span class="required">*</span></label>
                        <select id="lecture_section" name="lecture_section" required>
                            <option value="">-- Select or Create Section --</option>
                            <option value="1">Section 1: PHP Basics Review</option>
                            <option value="2" selected>Section 2: Advanced OOP Concepts</option> 
                            <option value="3">Section 3: Database Stored Procedures</option>
                            <option value="new_section">-- Create New Section --</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="lecture_duration">Approx. Duration (in minutes) <span class="required">*</span></label>
                        <input type="number" id="lecture_duration" name="lecture_duration" required min="1" 
                               value="" 
                               placeholder="e.g., 15">
                    </div>
                    
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label for="lecture_desc">Lecture Description (What will students learn?) <span class="required">*</span></label>
                        <textarea id="lecture_desc" name="lecture_desc" rows="4" required 
                            placeholder="Summarize the key topics and learning points of this lecture."></textarea>
                    </div>


                    <div class="form-group media-input-group" style="grid-column: 1 / -1;">
                        <label>Video Content Source <span class="required">*</span></label>
                        
                        <div class="source-toggle">
                            <input type="radio" id="source_upload" name="video_source" value="upload" checked>
                            <label for="source_upload"><i class="fas fa-cloud-upload-alt"></i> Upload Video File (.mp4, .mov)</label>

                            <input type="radio" id="source_embed" name="video_source" value="embed">
                            <label for="source_embed"><i class="fab fa-youtube"></i> Embed Link (YouTube, Vimeo)</label>
                        </div>

                        <div id="upload_field">
                            <label for="lecture_file" style="margin-top: 15px;">Select Video File:</label>
                            <input type="file" id="lecture_file" name="lecture_file" accept="video/*">
                            <p class="file-note">Max file size 500MB. Uploading large files may take time.</p>
                        </div>

                        <div id="embed_field" style="display: none;">
                            <label for="lecture_url" style="margin-top: 15px;">Video Embed URL:</label>
                            <input type="url" id="lecture_url" name="lecture_url" 
                                placeholder="e.g., https://www.youtube.com/watch?v=...">
                            <p class="file-note">Paste the full public URL from a service like YouTube or Vimeo.</p>
                        </div>
                    </div>


                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label for="lecture_resources">Downloadable Resources (Optional)</label>
                        <input type="file" id="lecture_resources" name="lecture_resources[]" multiple accept=".pdf,.zip,.docx">
                        <p class="file-note">Upload accompanying slides, code, or documents (multiple files allowed).</p>
                    </div>

                    <div class="form-group button-group" style="grid-column: 1 / -1;">
                        <button type="submit" class="btn-submit"><i class="fas fa-plus"></i> Save Lecture</button>
                        <button type="reset" class="btn-cancel"><i class="fas fa-times"></i> Clear Form</button>
                    </div>
                </form>
                </section>
        </main>
    </div>

    <script>
        const uploadRadio = document.getElementById('source_upload');
        const embedRadio = document.getElementById('source_embed');
        const uploadField = document.getElementById('upload_field');
        const embedField = document.getElementById('embed_field');

        function toggleFields() {
            if (uploadRadio.checked) {
                uploadField.style.display = 'block';
                embedField.style.display = 'none';
                document.getElementById('lecture_url').removeAttribute('required'); // Remove required for hidden field
                document.getElementById('lecture_file').setAttribute('required', 'required'); // Add required for visible field
            } else if (embedRadio.checked) {
                uploadField.style.display = 'none';
                embedField.style.display = 'block';
                document.getElementById('lecture_file').removeAttribute('required');
                document.getElementById('lecture_url').setAttribute('required', 'required');
            }
        }

        uploadRadio.addEventListener('change', toggleFields);
        embedRadio.addEventListener('change', toggleFields);
        
        // Initial call to set state
        toggleFields();
    </script>
</body>
</html>