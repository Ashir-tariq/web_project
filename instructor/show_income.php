<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Earnings - Instructor Panel</title>
    <link rel="stylesheet" href="instructor_css/show_income_style.css"> 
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
                    <li><a href="add_lecture.php"><i class="fas fa-video"></i> Add Lecture</a></li>
                    <li><a href="edit_courses.php"><i class="fas fa-edit"></i> Edit Course</a></li>
                    <li class="active"><a href="show_income.php"><i class="fas fa-dollar-sign"></i> My Earnings</a></li> 
                    <li><a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li> 
                </ul>
            </nav>
        </aside>
        

        
        <main class="main-content">
            <header class="main-header">
                <h1 class="page-title">Instructor Earnings & Reports</h1>
                <div class="user-profile">
                    <img src="https://via.placeholder.com/40" alt="User Avatar" class="user-avatar">
                    <span>Ashir (Instructor)</span>
                </div>
            </header>

            <section class="income-summary">
                
                <div class="summary-card total-earnings">
                    <div class="icon-circle"><i class="fas fa-sack-dollar"></i></div>
                    <div class="details">
                        <p class="label">Total Lifetime Earnings</p>
                        <p class="value">$15,450.00</p>
                    </div>
                </div>

                <div class="summary-card current-balance">
                    <div class="icon-circle"><i class="fas fa-wallet"></i></div>
                    <div class="details">
                        <p class="label">Current Payable Balance</p>
                        <p class="value">$2,180.50</p>
                        <a href="#" class="withdraw-link">Request Payout <i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>

                <div class="summary-card last-month">
                    <div class="icon-circle"><i class="fas fa-chart-line"></i></div>
                    <div class="details">
                        <p class="label">Earnings Last 30 Days</p>
                        <p class="value">$950.00</p>
                    </div>
                </div>

            </section>
            
            <section class="chart-section form-section">
                <h2>Earnings Overview (Last 6 Months)</h2>
                <div class="chart-area">
                    <p style="text-align: center; padding: 50px; background-color: #f0f0f0; border-radius: 6px; color: #999;">
                        [Placeholder for Interactive Sales/Income Chart]
                    </p>
                </div>
            </section>

            <section class="payment-history form-section">
                <h2>Payment History (Last 5 Payouts)</h2>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Payout ID</th>
                                <th>Date Processed</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td data-label="Payout ID">TXN9345</td>
                                <td data-label="Date Processed">2024-04-01</td>
                                <td data-label="Amount">$1,500.00</td>
                                <td data-label="Method">Bank Transfer</td>
                                <td data-label="Status"><span class="status-paid">Paid</span></td>
                            </tr>
                            <tr>
                                <td data-label="Payout ID">TXN8821</td>
                                <td data-label="Date Processed">2024-03-01</td>
                                <td data-label="Amount">$1,250.00</td>
                                <td data-label="Method">PayPal</td>
                                <td data-label="Status"><span class="status-paid">Paid</span></td>
                            </tr>
                            <tr>
                                <td data-label="Payout ID">TXN8009</td>
                                <td data-label="Date Processed">2024-02-01</td>
                                <td data-label="Amount">$1,800.00</td>
                                <td data-label="Method">Bank Transfer</td>
                                <td data-label="Status"><span class="status-paid">Paid</span></td>
                            </tr>
                            <tr>
                                <td data-label="Payout ID">TXN7115</td>
                                <td data-label="Date Processed">2024-01-01</td>
                                <td data-label="Amount">$980.00</td>
                                <td data-label="Method">Bank Transfer</td>
                                <td data-label="Status"><span class="status-paid">Paid</span></td>
                            </tr>
                            <tr>
                                <td data-label="Payout ID">TXN6540</td>
                                <td data-label="Date Processed">2023-12-01</td>
                                <td data-label="Amount">$1,100.00</td>
                                <td data-label="Method">PayPal</td>
                                <td data-label="Status"><span class="status-paid">Paid</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>