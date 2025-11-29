<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin_css/admin_dash_style.css"> 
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
                    <li class="active"><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="manage_courses.php"><i class="fas fa-book-open"></i> Courses</a></li>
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
                <h1 class="page-title">Admin Overview</h1>
                <div class="user-profile">
                    <span>Admin User</span>
                    <img src="https://via.placeholder.com/40/4CAF50/FFFFFF" alt="Admin Avatar" class="user-avatar">
                </div>
            </header>

            <section class="summary-cards-grid">
                <div class="stat-card total-courses">
                    <div class="card-icon"><i class="fas fa-book"></i></div>
                    <div class="card-details">
                        <p class="card-label">Total Courses</p>
                        <p class="card-value">1,250</p>
                    </div>
                </div>
                <div class="stat-card total-users">
                    <div class="card-icon"><i class="fas fa-user-graduate"></i></div>
                    <div class="card-details">
                        <p class="card-label">Total Students</p>
                        <p class="card-value">45,800</p>
                    </div>
                </div>
                <div class="stat-card total-earnings">
                    <div class="card-icon"><i class="fas fa-money-check-alt"></i></div>
                    <div class="card-details">
                        <p class="card-label">Monthly Revenue</p>
                        <p class="card-value">$15,450</p>
                    </div>
                </div>
                <div class="stat-card pending-reviews">
                    <div class="card-icon"><i class="fas fa-comment-dots"></i></div>
                    <div class="card-details">
                        <p class="card-label">Pending Reviews</p>
                        <p class="card-value">12</p>
                    </div>
                </div>
            </section>
            
            <section class="data-and-actions-grid">
                
                <div class="card quick-actions-card">
                    <h2>Quick Actions</h2>
                    <div class="action-buttons">
                        <a href="add_course.html" class="btn btn-add-course"><i class="fas fa-plus-circle"></i> New Course</a>
                        <a href="add_instructor.html" class="btn btn-add-instructor"><i class="fas fa-user-plus"></i> Add Instructor</a>
                        <a href="add_user.html" class="btn btn-add-user"><i class="fas fa-user-plus"></i> Register User</a>
                        <a href="reports.html" class="btn btn-reports"><i class="fas fa-chart-line"></i> View Reports</a>
                    </div>
                </div>

                <div class="card data-table-card latest-payments-card">
                    <h2>Latest Payments</h2>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-label="ID">#1001</td>
                                    <td data-label="User">Ahmad K.</td>
                                    <td data-label="Amount" class="text-success">$49.99</td>
                                    <td data-label="Date">Nov 18, 2025</td>
                                    <td data-label="Actions">
                                        <button class="btn-action details"><i class="fas fa-eye"></i></button>
                                        <button class="btn-action remove"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="ID">#1002</td>
                                    <td data-label="User">Sana M.</td>
                                    <td data-label="Amount" class="text-success">$19.99</td>
                                    <td data-label="Date">Nov 18, 2025</td>
                                    <td data-label="Actions">
                                        <button class="btn-action details"><i class="fas fa-eye"></i></button>
                                        <button class="btn-action remove"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="ID">#1003</td>
                                    <td data-label="User">Farah A.</td>
                                    <td data-label="Amount" class="text-success">$99.00</td>
                                    <td data-label="Date">Nov 17, 2025</td>
                                    <td data-label="Actions">
                                        <button class="btn-action details"><i class="fas fa-eye"></i></button>
                                        <button class="btn-action remove"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
            
            <section class="card data-table-card recent-courses-card">
                <h2>Recent Courses <a href="manage_courses.html" class="view-all-link">View All Courses <i class="fas fa-chevron-right"></i></a></h2>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Course Title</th>
                                <th>Instructor</th>
                                <th>Students</th>
                                <th>Status</th>
                                <th>Management</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td data-label="ID">C101</td>
                                <td data-label="Course Title">Advanced PHP & MySQL</td>
                                <td data-label="Instructor">Ashir M.</td>
                                <td data-label="Students">450</td>
                                <td data-label="Status"><span class="status-approved">Active</span></td>
                                <td data-label="Management" class="action-buttons-cell">
                                    <button class="btn-action details"><i class="fas fa-eye"></i> Details</button>
                                    <button class="btn-action edit"><i class="fas fa-edit"></i> Edit</button>
                                    <button class="btn-action remove"><i class="fas fa-trash"></i> Remove</button>
                                </td>
                            </tr>
                             <tr>
                                <td data-label="ID">C102</td>
                                <td data-label="Course Title">Modern JS: React & Node</td>
                                <td data-label="Instructor">Aisha B.</td>
                                <td data-label="Students">620</td>
                                <td data-label="Status"><span class="status-approved">Active</span></td>
                                <td data-label="Management" class="action-buttons-cell">
                                    <button class="btn-action details"><i class="fas fa-eye"></i> Details</button>
                                    <button class="btn-action edit"><i class="fas fa-edit"></i> Edit</button>
                                    <button class="btn-action remove"><i class="fas fa-trash"></i> Remove</button>
                                </td>
                            </tr>
                            <tr>
                                <td data-label="ID">C103</td>
                                <td data-label="Course Title">UI/UX Design Masterclass</td>
                                <td data-label="Instructor">Pending</td>
                                <td data-label="Students">0</td>
                                <td data-label="Status"><span class="status-pending">Draft</span></td>
                                <td data-label="Management" class="action-buttons-cell">
                                    <button class="btn-action details"><i class="fas fa-eye"></i> Details</button>
                                    <button class="btn-action edit"><i class="fas fa-edit"></i> Edit</button>
                                    <button class="btn-action remove"><i class="fas fa-trash"></i> Remove</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>
</body>
</html>