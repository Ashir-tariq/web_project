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

// --- Handle Instructor Deletion ---
if (isset($_GET['delete_instructor_id'])) {
    $instructor_id_to_delete = $_GET['delete_instructor_id'];

    // IMPORTANT: Before deleting an instructor, ensure no courses are linked to them
    // or set their courses' instructor_id to NULL/another instructor.
    // Otherwise, you'll get a foreign key constraint error.
    // For now, we'll just try to delete. If you get an error, this is why.

    $delete_sql = "DELETE FROM instructors WHERE instructor_id = ?";
    $stmt = $conn->prepare($delete_sql);
    
    if ($stmt) {
        $stmt->bind_param("i", $instructor_id_to_delete);
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Instructor deleted successfully!";
        } else {
            $_SESSION['error_message'] = "Error deleting instructor: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $_SESSION['error_message'] = "Failed to prepare delete statement: " . $conn->error;
    }
    header('Location: manage_instructors.php'); // Redirect to prevent re-deletion on refresh
    exit();
}

// --- Fetch all Instructors from the database ---
// We also fetch user details (name, email) and a count of their courses
$sql = "SELECT i.*, u.name AS user_name, u.email AS user_email, u.profile_img,
               (SELECT COUNT(c.course_id) FROM courses c WHERE c.instructor_id = i.instructor_id) AS num_courses
        FROM instructors i
        JOIN users u ON i.user_id = u.user_id
        ORDER BY u.name ASC"; // Order by instructor name

$result = $conn->query($sql);

$instructors = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $instructors[] = $row;
    }
}

// Close database connection (will be moved to end after all PHP logic and before HTML)
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Instructors - Admin Panel</title>
    <link rel="stylesheet" href="admin_css/manage_instructor_style.css"> 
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
                    <li><a href="manage_courses.php"><i class="fas fa-book-open"></i> Courses</a></li>
                    <li class="active"><a href="manage_instructors.php"><i class="fas fa-chalkboard-teacher"></i> Instructors</a></li>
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
                <h1 class="page-title">Instructor Management</h1>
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
                <div class="search-and-filter">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="instructorSearch" placeholder="Search by name, email, or ID...">
                    </div>
                    <button class="btn btn-filter"><i class="fas fa-filter"></i> Filter</button> 
                    <a href="additional_instructors/add_instructors.php" class="btn btn-add-primary"><i class="fas fa-user-plus"></i> Add New Instructor</a>
                </div>
            </section>
            
            <section class="card data-table-card instructors-table">
                <h2>All Instructors (<?php echo count($instructors); ?> Total)</h2>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Name & Email</th>
                                <th>Courses</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($instructors)): ?>
                                <?php foreach ($instructors as $instructor): ?>
                                    <tr>
                                        <td data-label="Photo" class="instructor-photo-cell">
                                            <img src="<?php echo htmlspecialchars($instructor['profile_img'] ?: 'https://via.placeholder.com/40/F06292/FFFFFF?text=' . substr($instructor['user_name'], 0, 1)); ?>" alt="Instructor" class="instructor-avatar">
                                        </td>
                                        <td data-label="Name & Email">
                                            <strong><?php echo htmlspecialchars($instructor['user_name']); ?></strong><br>
                                            <span class="email-text"><?php echo htmlspecialchars($instructor['user_email']); ?></span>
                                        </td>
                                        <td data-label="Courses"><?php echo htmlspecialchars($instructor['num_courses']); ?> Active</td>
                                        <td data-label="Rating">
                                            <?php $rating = rand(30, 50) / 10; // Placeholder for demo ?>
                                            <?php if ($rating > 0): ?>
                                                <i class="fas fa-star text-gold"></i> <?php echo number_format($rating, 1); ?>
                                            <?php else: ?>
                                                N/A
                                            <?php endif; ?>
                                        </td>
                                        <td data-label="Status">
                                            <?php 
                                                // Assuming a 'status' column for instructors, or derive it
                                                $instructor_status = 'Active'; // Placeholder
                                                if ($instructor['num_courses'] == 0) {
                                                    $instructor_status = 'Inactive';
                                                }
                                            ?>
                                            <span class="status-<?php echo strtolower($instructor_status); ?>"><?php echo htmlspecialchars($instructor_status); ?></span>
                                        </td>
                                        <td data-label="Actions" class="action-buttons-cell">
                                            <button class="btn-action details" data-instructor-id="<?php echo $instructor['instructor_id']; ?>"><i class="fas fa-eye"></i> Details</button>
                                            <a href="additional/edit_instructor.php?id=<?php echo $instructor['instructor_id']; ?>" class="btn-action edit"><i class="fas fa-edit"></i> Edit</a>
                                            <button class="btn-action remove delete-instructor-btn" data-instructor-id="<?php echo $instructor['instructor_id']; ?>"><i class="fas fa-trash"></i> Remove</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 20px;">No instructors found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>

    <div id="instructorDetailsModal" class="modal-overlay">
        <div class="modal-content">
            <button class="modal-close-btn">&times;</button>
            <h3>Instructor Details</h3>
            <div class="modal-body">
                </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- Instructor Search (Client-side example) ---
            const instructorSearch = document.getElementById('instructorSearch');
            const instructorTableBody = document.querySelector('.instructors-table tbody');
            const allInstructorRows = Array.from(instructorTableBody.querySelectorAll('tr'));

            instructorSearch.addEventListener('keyup', function() {
                const searchTerm = instructorSearch.value.toLowerCase();
                allInstructorRows.forEach(row => {
                    const name = row.querySelector('td:nth-child(2) strong').textContent.toLowerCase();
                    const email = row.querySelector('td:nth-child(2) .email-text').textContent.toLowerCase();
                    // You might want to get instructor_id from a hidden data attribute if you want to search by ID
                    
                    if (name.includes(searchTerm) || email.includes(searchTerm)) {
                        row.style.display = ''; // Show row
                    } else {
                        row.style.display = 'none'; // Hide row
                    }
                });
            });

            // --- Instructor Details Modal ---
            const detailsModal = document.getElementById('instructorDetailsModal');
            const modalCloseBtn = detailsModal.querySelector('.modal-close-btn');
            const modalBody = detailsModal.querySelector('.modal-body');

            document.querySelectorAll('.btn-action.details').forEach(button => {
                button.addEventListener('click', function() {
                    const instructorId = this.dataset.instructorId;
                    // Use the PHP array converted to JS for details for simplicity
                    fetchInstructorDetails(instructorId);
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

            function fetchInstructorDetails(instructorId) {
                const instructorsData = <?php echo json_encode($instructors); ?>;
                const instructor = instructorsData.find(i => i.instructor_id == instructorId);

                if (instructor) {
                    modalBody.innerHTML = `
                        <div class="instructor-detail-item">
                            <strong>ID:</strong> <span>${instructor.instructor_id}</span>
                        </div>
                        <div class="instructor-detail-item">
                            <strong>Name:</strong> <span>${instructor.user_name}</span>
                        </div>
                        <div class="instructor-detail-item">
                            <strong>Email:</strong> <span>${instructor.user_email}</span>
                        </div>
                        <div class="instructor-detail-item">
                            <strong>Bio:</strong> <span>${instructor.bio || 'N/A'}</span>
                        </div>
                        <div class="instructor-detail-item">
                            <strong>Specialization:</strong> <span>${instructor.specialization || 'N/A'}</span>
                        </div>
                        <div class="instructor-detail-item">
                            <strong>Courses:</strong> <span>${instructor.num_courses}</span>
                        </div>
                        <div class="instructor-detail-item">
                            <strong>Member Since:</strong> <span>${new Date(instructor.created_at).toLocaleString()}</span>
                        </div>
                        ${instructor.profile_img && instructor.profile_img !== '' ? `<img src="${instructor.profile_img}" alt="Instructor Photo" class="instructor-photo-preview">` : ''}
                    `;
                    detailsModal.classList.add('active');
                } else {
                    alert('Instructor details not found!');
                }
            }

            // --- Delete Instructor Confirmation ---
            document.querySelectorAll('.delete-instructor-btn').forEach(button => {
                button.addEventListener('click', function(event) {
                    const instructorId = this.dataset.instructorId;
                    if (confirm('Are you sure you want to delete this instructor? This will also affect their courses!')) {
                        window.location.href = 'manage_instructors.php?delete_instructor_id=' + instructorId;
                    }
                });
            });
        });
    </script>
</body>
</html>

<?php
if ($conn) {
    $conn->close();
}
?>