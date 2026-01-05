<?php
require_once 'config.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];
$is_admin = ($_SESSION['username'] === 'admin');

// Check if editing another user (admin only)
$edit_id = isset($_GET['id']) ? intval($_GET['id']) : $user_id;
if ($edit_id != $user_id && !$is_admin) {
    redirect('dashboard.php');
}

// Get user data
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $edit_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    redirect('dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = clean_input($_POST['fullname']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $address = clean_input($_POST['address']);
    $photo = $user['photo'];
    
    // Handle photo upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $upload_result = upload_photo($_FILES['photo']);
        if ($upload_result['success']) {
            // Delete old photo if not default
            delete_old_photo($photo);
            $photo = $upload_result['filename'];
        } else {
            $error = $upload_result['message'];
        }
    }
    
    // Check if changing password
    $change_password = !empty($_POST['new_password']);
    
    if (empty($error)) {
        if ($change_password) {
            $current_password = $_POST['current_password'];
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];
            
            if (!password_verify($current_password, $user['password'])) {
                $error = 'Current password is incorrect';
            } elseif ($new_password !== $confirm_password) {
                $error = 'New passwords do not match';
            } elseif (strlen($new_password) < 6) {
                $error = 'New password must be at least 6 characters';
            } else {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_sql = "UPDATE users SET fullname = ?, email = ?, phone = ?, address = ?, photo = ?, password = ? WHERE id = ?";
                $stmt = $conn->prepare($update_sql);
                $stmt->bind_param("ssssssi", $fullname, $email, $phone, $address, $photo, $hashed_password, $edit_id);
            }
        } else {
            $update_sql = "UPDATE users SET fullname = ?, email = ?, phone = ?, address = ?, photo = ? WHERE id = ?";
            $stmt = $conn->prepare($update_sql);
            $stmt->bind_param("sssssi", $fullname, $email, $phone, $address, $photo, $edit_id);
        }
        
        if (empty($error)) {
            if ($stmt->execute()) {
                $success = 'Profile updated successfully!';
                // Update session if editing own profile
                if ($edit_id == $user_id) {
                    $_SESSION['fullname'] = $fullname;
                    $_SESSION['email'] = $email;
                    $_SESSION['photo'] = $photo;
                }
                // Refresh user data
                $user['fullname'] = $fullname;
                $user['email'] = $email;
                $user['phone'] = $phone;
                $user['address'] = $address;
                $user['photo'] = $photo;
            } else {
                $error = 'Update failed. Please try again.';
            }
        }
    }
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Floating Background Shapes -->
    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>
    <div class="floating-shape shape-3"></div>
    
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-user-edit"></i> Edit Profile</h1>
            <div class="nav-menu">
                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        
        <div class="form-container">
            <h2>Edit Your Profile</h2>
            
            <?php if($error): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                    <button type="button" class="close-alert">&times;</button>
                </div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                    <button type="button" class="close-alert">&times;</button>
                </div>
            <?php endif; ?>
            
            <div class="form-card">
                <form method="POST" action="" enctype="multipart/form-data" id="editForm">
                    <!-- Photo Upload Section -->
                    <div class="photo-upload-section">
                        <div class="photo-preview-container">
                            <img src="uploads/<?php echo htmlspecialchars($user['photo']); ?>" 
                                 alt="Current Photo" 
                                 class="photo-preview"
                                 id="photoPreview"
                                 onerror="this.src='uploads/default.jpg'">
                            <div class="upload-overlay">
                                <i class="fas fa-camera"></i>
                                <span>Change Photo</span>
                            </div>
                            <input type="file" 
                                   id="photoInput" 
                                   name="photo" 
                                   accept="image/*" 
                                   class="photo-input">
                        </div>
                        <div class="upload-info">
                            <small>Click to change profile photo</small>
                            <small>Current: <?php echo htmlspecialchars($user['photo']); ?></small>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="fullname"><i class="fas fa-user"></i> Full Name *</label>
                        <input type="text" id="fullname" name="fullname" 
                               value="<?php echo htmlspecialchars($user['fullname']); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email *</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo htmlspecialchars($user['email']); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone"><i class="fas fa-phone"></i> Phone</label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($user['phone']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="address"><i class="fas fa-map-marker-alt"></i> Address</label>
                        <input type="text" id="address" name="address" 
                               value="<?php echo htmlspecialchars($user['address']); ?>">
                    </div>
                    
                    <div class="section-divider">
                        <h3><i class="fas fa-key"></i> Change Password (Optional)</h3>
                    </div>
                    
                    <?php if($edit_id == $user_id): ?>
                    <div class="form-group">
                        <label for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password">
                    </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password">
                        <div class="password-strength">
                            <div class="strength-bar"></div>
                            <span class="strength-text">Password strength</span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password">
                        <div class="password-match" id="passwordMatch"></div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" id="saveBtn">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                        <a href="dashboard.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <?php if($is_admin && $edit_id != $user_id): ?>
                        <a href="delete.php?id=<?php echo $edit_id; ?>" 
                           class="btn btn-danger"
                           onclick="return confirmDelete()">
                            <i class="fas fa-trash"></i> Delete User
                        </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Glass Effect Overlay -->
    <div class="glass-overlay"></div>
    
    <script src="js/script.js"></script>
    <script src="js/edit.js"></script>
</body>
</html>