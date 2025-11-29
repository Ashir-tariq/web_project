<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reviews - Admin Panel</title>
    <link rel="stylesheet" href="admin_css/manage_reviews_style.css"> 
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
                    <li><a href="manage_instructors.php"><i class="fas fa-chalkboard-teacher"></i> Instructors</a></li>
                    <li><a href="manage_users.php"><i class="fas fa-users"></i> Students/Users</a></li>
                    <li><a href="manage_payments.php"><i class="fas fa-dollar-sign"></i> Payments</a></li>
                    <li class="active"><a href="manage_reviews.php"><i class="fas fa-star"></i> Reviews</a></li>
                    <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                    <li><a href="../auth/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li> 
                </ul>
            </nav>
        </aside>

        
        <main class="main-content">
            <header class="main-header">
                <h1 class="page-title">Review Management</h1>
                <div class="user-profile">
                    <span>Admin User</span>
                    <img src="https://via.placeholder.com/40/4CAF50/FFFFFF" alt="Admin Avatar" class="user-avatar">
                </div>
            </header>

            <section class="top-actions-card card">
                <div class="search-and-filter review-search-filter">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search by content, user, or course...">
                    </div>
                    <select class="filter-select">
                        <option value="">Filter by Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                     <select class="filter-select">
                        <option value="">Filter by Rating</option>
                        <option value="5">5 Stars Only</option>
                        <option value="4">4 Stars & Above</option>
                        <option value="3">3 Stars & Below</option>
                        <option value="1">1 Star Only</option>
                    </select>
                    <button class="btn btn-add-primary"><i class="fas fa-sync-alt"></i> Refresh Data</button>
                </div>
            </section>
            
            <section class="card data-table-card reviews-table">
                <h2>Pending Reviews (5 Total)</h2>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Reviewer</th>
                                <th>Course</th>
                                <th>Rating</th>
                                <th>Content Snippet</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td data-label="Reviewer"><strong>Ahmad K.</strong></td>
                                <td data-label="Course">Advanced PHP Masterclass</td>
                                <td data-label="Rating" class="rating-cell">
                                    <span class="rating-stars five-star">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                    </span>
                                </td>
                                <td data-label="Content Snippet" class="content-snippet">"The course structure is flawless. Instructor knows..."</td>
                                <td data-label="Date">Dec 1, 2025</td>
                                <td data-label="Status"><span class="status-pending">Pending</span></td>
                                <td data-label="Actions" class="action-buttons-cell">
                                    <button class="btn-action details"><i class="fas fa-eye"></i> View/Reply</button>
                                    <button class="btn-action approve"><i class="fas fa-check"></i> Approve</button>
                                    <button class="btn-action reject"><i class="fas fa-times"></i> Reject</button>
                                </td>
                            </tr>
                            <tr>
                                <td data-label="Reviewer"><strong>Sarah M.</strong></td>
                                <td data-label="Course">Figma UI/UX Pro Course</td>
                                <td data-label="Rating" class="rating-cell">
                                    <span class="rating-stars one-star">
                                        <i class="fas fa-star"></i><i class="far fa-star"></i><i class="far fa-star"></i><i class="far fa-star"></i><i class="far fa-star"></i>
                                    </span>
                                </td>
                                <td data-label="Content Snippet" class="content-snippet">"The audio quality is terrible and the lessons..."</td>
                                <td data-label="Date">Nov 30, 2025</td>
                                <td data-label="Status"><span class="status-pending">Pending</span></td>
                                <td data-label="Actions" class="action-buttons-cell">
                                    <button class="btn-action details"><i class="fas fa-eye"></i> View/Reply</button>
                                    <button class="btn-action approve"><i class="fas fa-check"></i> Approve</button>
                                    <button class="btn-action reject"><i class="fas fa-times"></i> Reject</button>
                                </td>
                            </tr>
                            <tr>
                                <td data-label="Reviewer"><strong>Jamal A.</strong></td>
                                <td data-label="Course">SEO Digital Marketing</td>
                                <td data-label="Rating" class="rating-cell">
                                    <span class="rating-stars four-star">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                                    </span>
                                </td>
                                <td data-label="Content Snippet" class="content-snippet">"Great value for money, but I wish the assignments..."</td>
                                <td data-label="Date">Nov 25, 2025</td>
                                <td data-label="Status"><span class="status-approved">Approved</span></td>
                                <td data-label="Actions" class="action-buttons-cell">
                                    <button class="btn-action details"><i class="fas fa-eye"></i> View/Reply</button>
                                    <button class="btn-action suspend"><i class="fas fa-ban"></i> Take Down</button>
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