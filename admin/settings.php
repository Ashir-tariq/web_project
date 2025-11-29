<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin Panel</title>
    <link rel="stylesheet" href="admin_css/settings_style.css"> 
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
                    <li ><a href="manage_reviews.php"><i class="fas fa-star"></i> Reviews</a></li>
                    <li class='active'><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                    <li><a href="../auth/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li> 
                </ul>
            </nav>
        </aside>

        
        <main class="main-content">
            <header class="main-header">
                <h1 class="page-title">System Settings</h1>
                <div class="user-profile">
                    <span>Admin User</span>
                    <img src="https://via.placeholder.com/40/4CAF50/FFFFFF" alt="Admin Avatar" class="user-avatar">
                </div>
            </header>

            <div class="settings-layout">
                <nav class="settings-nav card">
                    <ul>
                        <li class="nav-item active" data-tab="general"><i class="fas fa-globe"></i> General Settings</li>
                        <li class="nav-item" data-tab="security"><i class="fas fa-lock"></i> Security</li>
                        <li class="nav-item" data-tab="payments"><i class="fas fa-credit-card"></i> Payment Gateways</li>
                        <li class="nav-item" data-tab="email"><i class="fas fa-envelope"></i> Email & Notifications</li>
                        <li class="nav-item" data-tab="integrations"><i class="fas fa-puzzle-piece"></i> Integrations</li>
                    </ul>
                </nav>

                <div class="settings-content">
                    
                    <section class="settings-section card active" id="general">
                        <h2>General Site Configuration</h2>
                        <form action="save_settings.php" method="POST">
                            <div class="form-group">
                                <label for="site_name">Site Name</label>
                                <input type="text" id="site_name" name="site_name" value="LMS Admin Panel" required>
                            </div>
                            <div class="form-group">
                                <label for="site_url">Site URL</label>
                                <input type="url" id="site_url" name="site_url" value="https://yoursite.com" required>
                            </div>
                            <div class="form-group">
                                <label for="admin_email">Default Admin Email</label>
                                <input type="email" id="admin_email" name="admin_email" value="admin@yoursite.com" required>
                            </div>
                            <div class="form-group">
                                <label for="logo_upload">Site Logo (Current: logo.png)</label>
                                <input type="file" id="logo_upload" name="logo_upload" accept="image/*">
                            </div>
                            <button type="submit" class="btn-save"><i class="fas fa-save"></i> Save General Settings</button>
                        </form>
                    </section>

                    <section class="settings-section card" id="security" style="display: none;">
                        <h2>Security & Access</h2>
                        <form action="save_settings.php" method="POST">
                            <div class="form-group">
                                <label for="admin_pass">Change Admin Password</label>
                                <input type="password" id="admin_pass" name="admin_pass" placeholder="New Password">
                            </div>
                            <div class="form-group">
                                <label for="confirm_pass">Confirm New Password</label>
                                <input type="password" id="confirm_pass" name="confirm_pass" placeholder="Confirm New Password">
                            </div>
                            <div class="form-group switch-group">
                                <label for="two_factor_auth">Two-Factor Authentication (2FA)</label>
                                <label class="switch">
                                    <input type="checkbox" id="two_factor_auth" name="two_factor_auth" checked>
                                    <span class="slider round"></span>
                                </label>
                                <small class="setting-hint">When enabled, you will need a verification code to log in.</small>
                            </div>
                            <button type="submit" class="btn-save"><i class="fas fa-shield-alt"></i> Update Security Settings</button>
                        </form>
                    </section>

                    <section class="settings-section card" id="payments" style="display: none;">
                        <h2>Payment Gateway Configuration</h2>
                        <form action="save_settings.php" method="POST">
                            <div class="form-group">
                                <h3>Stripe Settings</h3>
                                <label for="stripe_secret_key">Stripe Secret Key</label>
                                <input type="text" id="stripe_secret_key" name="stripe_secret_key" value="sk_live_********************">
                            </div>
                            <div class="form-group">
                                <label for="stripe_public_key">Stripe Publishable Key</label>
                                <input type="text" id="stripe_public_key" name="stripe_public_key" value="pk_live_********************">
                            </div>
                            <hr>
                            <div class="form-group">
                                <h3>PayPal Settings</h3>
                                <label for="paypal_client_id">PayPal Client ID</label>
                                <input type="text" id="paypal_client_id" name="paypal_client_id" value="AZYxxxxxxxxxxxxxxxxxxxxxxxxxx">
                            </div>
                            <button type="submit" class="btn-save"><i class="fas fa-sync-alt"></i> Update Gateway Keys</button>
                        </form>
                    </section>
                    
                    <section class="settings-section card" id="email" style="display: none;">
                        <h2>Email & Notification Preferences</h2>
                        <form action="save_settings.php" method="POST">
                            <div class="form-group">
                                <label for="smtp_host">SMTP Host</label>
                                <input type="text" id="smtp_host" name="smtp_host" value="smtp.yourservice.com" required>
                            </div>
                            <div class="form-group">
                                <label for="smtp_port">SMTP Port</label>
                                <input type="number" id="smtp_port" name="smtp_port" value="587" required>
                            </div>
                            <div class="form-group switch-group">
                                <label for="notify_new_user">Notify on New User Registration</label>
                                <label class="switch">
                                    <input type="checkbox" id="notify_new_user" name="notify_new_user" checked>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                            <div class="form-group switch-group">
                                <label for="notify_new_review">Notify on New Pending Review</label>
                                <label class="switch">
                                    <input type="checkbox" id="notify_new_review" name="notify_new_review">
                                    <span class="slider round"></span>
                                </label>
                            </div>
                            <button type="submit" class="btn-save"><i class="fas fa-paper-plane"></i> Save Email Settings</button>
                        </form>
                    </section>
                    
                     <section class="settings-section card" id="integrations" style="display: none;">
                        <h2>Third-Party Integrations</h2>
                        <form action="save_settings.php" method="POST">
                            <div class="integration-item">
                                <h3>Google Analytics</h3>
                                <div class="form-group">
                                    <label for="ga_tracking_id">Tracking ID</label>
                                    <input type="text" id="ga_tracking_id" name="ga_tracking_id" value="UA-XXXXX-Y">
                                </div>
                                <div class="form-group switch-group">
                                    <label for="ga_status">Status</label>
                                    <span class="status-approved">Active</span>
                                </div>
                            </div>
                            <hr>
                            <div class="integration-item">
                                <h3>MailChimp/Newsletter</h3>
                                <div class="form-group">
                                    <label for="mailchimp_api_key">API Key</label>
                                    <input type="text" id="mailchimp_api_key" name="mailchimp_api_key" value="************************-us1">
                                </div>
                                <div class="form-group switch-group">
                                    <label for="mailchimp_status">Status</label>
                                    <span class="status-rejected">Inactive</span>
                                </div>
                            </div>
                            <button type="submit" class="btn-save"><i class="fas fa-link"></i> Update Integrations</button>
                        </form>
                    </section>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navItems = document.querySelectorAll('.settings-nav .nav-item');
            const sections = document.querySelectorAll('.settings-section');

            navItems.forEach(item => {
                item.addEventListener('click', function() {
                    // Remove active class from all nav items
                    navItems.forEach(i => i.classList.remove('active'));
                    // Hide all sections
                    sections.forEach(s => s.style.display = 'none');

                    // Add active class to the clicked item
                    this.classList.add('active');
                    
                    // Show the corresponding section
                    const targetId = this.getAttribute('data-tab');
                    document.getElementById(targetId).style.display = 'block';
                });
            });
        });
    </script>
</body>
</html>