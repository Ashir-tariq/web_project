<?php
session_start();
require_once '../../config/database.php'; // Path from additional/ to config/

// --- Authentication Check (DEMO VERSION) ---
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    // For demonstration, manually set session for an admin user
    $_SESSION['user_id'] = 1;
    $_SESSION['role'] = 'admin';
    $_SESSION['username'] = 'Admin User';
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $bio = trim($_POST['bio'] ?? '');
  
    // Basic validation
    if (empty($name)) {
        $errors[] = "Instructor name is required.";
    }
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }

    $profile_img_path = null;
    if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "../uploads/profiles/"; // Path to store profile images
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_extension = pathinfo($_FILES['profile_img']['name'], PATHINFO_EXTENSION);
        $new_file_name = uniqid('profile_') . '.' . $file_extension;
        $target_file = $target_dir . $new_file_name;

        // Check if file is an actual image or fake image
        $check = getimagesize($_FILES["profile_img"]["tmp_name"]);
        if ($check !== false) {
            if (move_uploaded_file($_FILES["profile_img"]["tmp_name"], $target_file)) {
                $profile_img_path = str_replace('../../', '../', $target_file); // Store relative path for DB
            } else {
                $errors[] = "Sorry, there was an error uploading your file.";
            }
        } else {
            $errors[] = "File is not an image.";
        }
    } elseif (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] !== UPLOAD_ERR_NO_FILE) {
        $errors[] = "File upload error: " . $_FILES['profile_img']['error'];
    }

    if (empty($errors)) {
        $conn->begin_transaction();
        try {
            // 1. Insert into users table with role 'instructor'
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $user_sql = "INSERT INTO users (name, email, password, role, profile_img, created_at) VALUES (?, ?, ?, 'instructor', ?, NOW())";
            $stmt_user = $conn->prepare($user_sql);
            if (!$stmt_user) {
                throw new Exception("Error preparing user statement: " . $conn->error);
            }
            $stmt_user->bind_param("ssss", $name, $email, $hashed_password, $profile_img_path);
            
            if (!$stmt_user->execute()) {
                throw new Exception("Error inserting user: " . $stmt_user->error);
            }
            $user_id = $conn->insert_id;
            $stmt_user->close();

            // 2. Insert into instructors table
            $instructor_sql = "INSERT INTO instructors (user_id, bio, created_at) VALUES (?, ?, NOW())";
            $stmt_instructor = $conn->prepare($instructor_sql);
            if (!$stmt_instructor) {
                throw new Exception("Error preparing instructor statement: " . $conn->error);
            }
            $stmt_instructor->bind_param("is", $user_id, $bio );
            
            if (!$stmt_instructor->execute()) {
                throw new Exception("Error inserting instructor: " . $stmt_instructor->error);
            }
            $stmt_instructor->close();

            $conn->commit();
            $_SESSION['success_message'] = "Instructor added successfully!";
            header('Location: ../manage_instructors.php'); // Redirect to manage instructors page
            exit();

        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = $e->getMessage();
            $_SESSION['error_message'] = "Failed to add instructor: " . $e->getMessage();
        }
    }
    // If there are errors, they will be displayed on the form.
    $_SESSION['errors'] = $errors;
    $_SESSION['form_data'] = $_POST; // Retain form data
}

// Clear form data and errors after displaying
$form_data = $_SESSION['form_data'] ?? [];
unset($_SESSION['form_data']);

$display_errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Instructor - Admin Panel</title>
    <link rel="stylesheet" href="../admin_css/form_style.css"> <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> 
    <style>
        /* Basic styles for the form page if form_style.css is not comprehensive */
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .form-header {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #555;
        }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group textarea,
        .form-group input[type="file"] {
            width: calc(100% - 20px);
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
        }
        .form-group input[type="text"]:focus,
        .form-group input[type="email"]:focus,
        .form-group input[type="password"]:focus,
        .form-group textarea:focus,
        .form-group input[type="file"]:focus {
            border-color: #007bff;
            outline: none;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 30px;
        }
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .btn-submit {
            background-color: #28a745;
            color: #fff;
        }
        .btn-submit:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }
        .btn-cancel {
            background-color: #6c757d;
            color: #fff;
        }
        .btn-cancel:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
        }
        .error-message, .success-message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2 class="form-header">Add New Instructor</h2>

        <?php if (!empty($display_errors)): ?>
            <?php foreach ($display_errors as $error): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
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

        <form action="add_instructors.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Instructor Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($form_data['name'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="bio">Biography:</label>
                <textarea id="bio" name="bio" rows="4"><?php echo htmlspecialchars($form_data['bio'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="profile_img">Profile Image:</label>
                <input type="file" id="profile_img" name="profile_img" accept="image/*">
            </div>
            <div class="form-actions">
                <a href="../manage_instructors.php" class="btn btn-cancel">Cancel</a>
                <button type="submit" class="btn btn-submit">Add Instructor</button>
            </div>
        </form>
    </div>
</body>
</html>
<?php
if ($conn) {
    $conn->close();
}
?>