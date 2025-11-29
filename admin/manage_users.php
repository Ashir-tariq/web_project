<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Panel</title>
    <link rel="stylesheet" href="admin_css/manage_users_style.css"> 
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
                    <li class="active"><a href="manage_users.php"><i class="fas fa-users"></i> Students/Users</a></li>
                    <li><a href="manage_payments.php"><i class="fas fa-dollar-sign"></i> Payments</a></li>
                    <li><a href="manage_reviews.php"><i class="fas fa-star"></i> Reviews</a></li>
                    <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                    <li><a href="../auth/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li> 
                </ul>
            </nav>
        </aside>

        
        <main class="main-content">
            <header class="main-header">
                <h1 class="page-title">User Management</h1>
                <div class="user-profile">
                    <span>Admin User</span>
                    <img src="https://via.placeholder.com/40/4CAF50/FFFFFF" alt="Admin Avatar" class="user-avatar">
                </div>
            </header>

            <section class="top-actions-card card">
                <div class="search-and-filter user-search-filter">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search by name, email, or user ID...">
                    </div>
                    <select class="filter-select">
                        <option value="">Filter by Status</option>
                        <option value="active">Active</option>
                        <option value="suspended">Suspended</option>
                        <option value="inactive">Inactive</option>
                    </select>
                     <select class="filter-select">
                        <option value="">Filter by Enrollment</option>
                        <option value="enrolled">Enrolled</option>
                        <option value="free">Free Users</option>
                    </select>
                    <a href="add_user.html" class="btn btn-add-primary"><i class="fas fa-user-plus"></i> Add New User</a>
                </div>
            </section>
            
            <section class="card data-table-card users-table">
                <h2>All Users (45,800 Total)</h2>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Name & Email</th>
                                <th>Total Courses</th>
                                <th>Last Login</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td data-label="Photo" class="user-photo-cell">
                                    <img src="https://via.placeholder.com/40/3F51B5/FFFFFF?text=AK" alt="User Avatar" class="user-avatar-table">
                                </td>
                                <td data-label="Name & Email">
                                    <strong>Ahmad K.</strong><br>
                                    <span class="email-text">ahmadk@gmail.com</span>
                                </td>
                                <td data-label="Total Courses">3 Paid</td>
                                <td data-label="Last Login">2 hours ago</td>
                                <td data-label="Status"><span class="status-approved">Active</span></td>
                                <td data-label="Actions" class="action-buttons-cell">
                                    <button class="btn-action details"><i class="fas fa-eye"></i> Details</button>
                                    <button class="btn-action edit"><i class="fas fa-edit"></i> Edit</button>
                                    <button class="btn-action suspend"><i class="fas fa-user-slash"></i> Suspend</button>
                                </td>
                            </tr>
                            <tr>
                                <td data-label="Photo" class="user-photo-cell">
                                    <img src="https://via.placeholder.com/40/00BCD4/FFFFFF?text=SM" alt="User Avatar" class="user-avatar-table">
                                </td>
                                <td data-label="Name & Email">
                                    <strong>Sana M.</strong><br>
                                    <span class="email-text">sanam@outlook.com</span>
                                </td>
                                <td data-label="Total Courses">1 Free</td>
                                <td data-label="Last Login">1 day ago</td>
                                <td data-label="Status"><span class="status-approved">Active</span></td>
                                <td data-label="Actions" class="action-buttons-cell">
                                    <button class="btn-action details"><i class="fas fa-eye"></i> Details</button>
                                    <button class="btn-action edit"><i class="fas fa-edit"></i> Edit</button>
                                    <button class="btn-action suspend"><i class="fas fa-user-slash"></i> Suspend</button>
                                </td>
                            </tr>
                            <tr>
                                <td data-label="Photo" class="user-photo-cell">
                                    <img src="https://via.placeholder.com/40/FF5722/FFFFFF?text=FA" alt="User Avatar" class="user-avatar-table">
                                </td>
                                <td data-label="Name & Email">
                                    <strong>Farah A.</strong><br>
                                    <span class="email-text">farah@yahoo.com</span>
                                </td>
                                <td data-label="Total Courses">7 Paid</td>
                                <td data-label="Last Login">3 weeks ago</td>
                                <td data-label="Status"><span class="status-rejected">Suspended</span></td>
                                <td data-label="Actions" class="action-buttons-cell">
                                    <button class="btn-action details"><i class="fas fa-eye"></i> Details</button>
                                    <button class="btn-action edit"><i class="fas fa-edit"></i> Edit</button>
                                    <button class="btn-action approve"><i class="fas fa-check"></i> Restore</button>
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