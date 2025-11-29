<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Payments - Admin Panel</title>
    <link rel="stylesheet" href="admin_css/manage_payments_style.css"> 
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
                    <li class="active"><a href="manage_payments.php"><i class="fas fa-dollar-sign"></i> Payments</a></li>
                    <li><a href="manage_reviews.php"><i class="fas fa-star"></i> Reviews</a></li>
                    <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                    <li><a href="../auth/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li> 
                </ul>
            </nav>
        </aside>

        
        <main class="main-content">
            <header class="main-header">
                <h1 class="page-title">Payment Management</h1>
                <div class="user-profile">
                    <span>Admin User</span>
                    <img src="https://via.placeholder.com/40/4CAF50/FFFFFF" alt="Admin Avatar" class="user-avatar">
                </div>
            </header>

            <section class="top-actions-card card">
                <div class="search-and-filter payment-search-filter">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search by transaction ID, user, or course...">
                    </div>
                    <select class="filter-select">
                        <option value="">Filter by Status</option>
                        <option value="success">Successful</option>
                        <option value="pending">Pending</option>
                        <option value="failed">Failed</option>
                        <option value="refunded">Refunded</option>
                    </select>
                     <select class="filter-select">
                        <option value="">Filter by Type</option>
                        <option value="course">Course Purchase</option>
                        <option value="subscription">Subscription</option>
                        <option value="manual">Manual Entry</option>
                    </select>
                    <a href="add_payment.html" class="btn btn-add-primary"><i class="fas fa-plus"></i> Manual Payment</a>
                </div>
            </section>
            
            <section class="card data-table-card payments-table">
                <h2>Recent Transactions (20,000 Total)</h2>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Transaction ID</th>
                                <th>Amount</th>
                                <th>User</th>
                                <th>Item/Course</th>
                                <th>Gateway</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td data-label="Transaction ID"><strong>#PAY20251201A</strong></td>
                                <td data-label="Amount" class="text-success">$99.99</td>
                                <td data-label="User">Ahmad K.</td>
                                <td data-label="Item/Course">Advanced PHP Masterclass</td>
                                <td data-label="Gateway">Stripe (Card)</td>
                                <td data-label="Date">Dec 1, 2025</td>
                                <td data-label="Status"><span class="status-approved">Success</span></td>
                                <td data-label="Actions" class="action-buttons-cell">
                                    <button class="btn-action details"><i class="fas fa-receipt"></i> Receipt</button>
                                    <button class="btn-action refund"><i class="fas fa-undo"></i> Refund</button>
                                </td>
                            </tr>
                            <tr>
                                <td data-label="Transaction ID"><strong>#PAY20251201B</strong></td>
                                <td data-label="Amount" class="text-success">$49.00</td>
                                <td data-label="User">Sana M.</td>
                                <td data-label="Item/Course">Figma UI/UX Pro Course</td>
                                <td data-label="Gateway">PayPal</td>
                                <td data-label="Date">Dec 1, 2025</td>
                                <td data-label="Status"><span class="status-approved">Success</span></td>
                                <td data-label="Actions" class="action-buttons-cell">
                                    <button class="btn-action details"><i class="fas fa-receipt"></i> Receipt</button>
                                    <button class="btn-action refund"><i class="fas fa-undo"></i> Refund</button>
                                </td>
                            </tr>
                            <tr>
                                <td data-label="Transaction ID"><strong>#PAY20251128C</strong></td>
                                <td data-label="Amount" class="text-success">$19.99</td>
                                <td data-label="User">Farah A.</td>
                                <td data-label="Item/Course">SEO Digital Marketing</td>
                                <td data-label="Gateway">Bank Transfer</td>
                                <td data-label="Date">Nov 28, 2025</td>
                                <td data-label="Status"><span class="status-pending">Pending</span></td>
                                <td data-label="Actions" class="action-buttons-cell">
                                    <button class="btn-action details"><i class="fas fa-file-invoice"></i> View</button>
                                    <button class="btn-action approve"><i class="fas fa-check"></i> Mark Paid</button>
                                </td>
                            </tr>
                            <tr>
                                <td data-label="Transaction ID"><strong>#PAY20251125D</strong></td>
                                <td data-label="Amount" class="text-rejected">$65.00</td>
                                <td data-label="User">Tariq H.</td>
                                <td data-label="Item/Course">Monthly Pro Subscription</td>
                                <td data-label="Gateway">Stripe</td>
                                <td data-label="Date">Nov 25, 2025</td>
                                <td data-label="Status"><span class="status-rejected">Failed</span></td>
                                <td data-label="Actions" class="action-buttons-cell">
                                    <button class="btn-action details"><i class="fas fa-history"></i> Log</button>
                                    <button class="btn-action edit"><i class="fas fa-redo"></i> Retry</button>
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