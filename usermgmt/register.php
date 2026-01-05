<?php
require_once 'config.php';

$error = '';
$success = '';
$photo = get_default_photo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDBConnection();
    
    $fullname = clean_input($_POST['fullname']);
    $username = clean_input($_POST['username']);
    $email = clean_input($_POST['email']);
    $address = clean_input($_POST['address']);
    $phone = clean_input($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    $errors = [];
    
    if (empty($fullname)) $errors[] = 'Full name is required';
    if (empty($username)) $errors[] = 'Username is required';
    if (empty($email)) $errors[] = 'Email is required';
    if (empty($password)) $errors[] = 'Password is required';
    if ($password !== $confirm_password) $errors[] = 'Passwords do not match';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters';
    
    // Handle photo upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $upload_result = upload_photo($_FILES['photo']);
        if ($upload_result['success']) {
            $photo = $upload_result['filename'];
        } else {
            $errors[] = $upload_result['message'];
        }
    }
    
    if (empty($errors)) {
        // Check if user exists
        $check_sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $errors[] = 'Username or email already exists';
        } else {
            // Insert new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_sql = "INSERT INTO users (fullname, username, email, address, phone, photo, password) 
                          VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_sql);
            $stmt->bind_param("sssssss", $fullname, $username, $email, $address, $phone, $photo, $hashed_password);
            
            if ($stmt->execute()) {
                $success = 'Registration successful! You can now login.';
                $_POST = array(); // Clear form
                $photo = get_default_photo(); // Reset photo
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
        $stmt->close();
    }
    
    if (!empty($errors)) {
        $error = implode('<br>', $errors);
    }
    
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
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
            <h1><i class="fas fa-user-plus"></i> User Registration</h1>
            <div class="nav-menu">
                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
            </div>
        </div>
        
        <div class="form-container">
            <h2>Create Your Account</h2>
            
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
                <form method="POST" action="" enctype="multipart/form-data" id="registerForm">
                    <!-- Photo Upload Section -->
                    <div class="photo-upload-section">
                        <div class="photo-preview-container">
                            <img src="uploads/<?php echo $photo; ?>" 
                                 alt="Profile Preview" 
                                 class="photo-preview"
                                 id="photoPreview"
                                 onerror="this.src='uploads/default.jpg'">
                            <div class="upload-overlay">
                                <i class="fas fa-camera"></i>
                                <span>Upload Photo</span>
                            </div>
                            <input type="file" 
                                   id="photoInput" 
                                   name="photo" 
                                   accept="image/*" 
                                   class="photo-input">
                        </div>
                        <div class="upload-info">
                            <small>Click to upload profile photo (Max 5MB)</small>
                            <small>Allowed: JPG, PNG, GIF, WebP</small>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="fullname"><i class="fas fa-user"></i> Full Name *</label>
                        <input type="text" id="fullname" name="fullname" 
                               value="<?php echo $_POST['fullname'] ?? ''; ?>" 
                               required 
                               placeholder="Enter your full name">
                    </div>
                    
                    <div class="form-group">
                        <label for="username"><i class="fas fa-at"></i> Username *</label>
                        <input type="text" id="username" name="username" 
                               value="<?php echo $_POST['username'] ?? ''; ?>" 
                               required 
                               placeholder="Choose a username">
                    </div>
                    
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email *</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo $_POST['email'] ?? ''; ?>" 
                               required 
                               placeholder="Enter your email">
                    </div>
                    
                    <div class="form-group">
                        <label for="address"><i class="fas fa-map-marker-alt"></i> Address</label>
                        <input type="text" id="address" name="address" 
                               value="<?php echo $_POST['address'] ?? ''; ?>" 
                               placeholder="Enter your address">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone"><i class="fas fa-phone"></i> Phone</label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo $_POST['phone'] ?? ''; ?>" 
                               placeholder="Enter your phone number">
                    </div>
                    
                    <div class="form-group">
                        <label for="password"><i class="fas fa-lock"></i> Password *</label>
                        <input type="password" id="password" name="password" 
                               required 
                               placeholder="Enter password (min 6 characters)">
                        <div class="password-strength">
                            <div class="strength-bar"></div>
                            <span class="strength-text">Password strength</span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password"><i class="fas fa-lock"></i> Confirm Password *</label>
                        <input type="password" id="confirm_password" name="confirm_password" 
                               required 
                               placeholder="Confirm your password">
                        <div class="password-match" id="passwordMatch"></div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-user-plus"></i> Register Now
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Reset Form
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="auth-links">
                <p>Already have an account? <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login here</a></p>
            </div>
        </div>
    </div>
    
    <!-- Glass Effect Overlay -->
    <div class="glass-overlay"></div>
    
    <script src="js/script.js"></script>
    <script src="js/register.js"></script>
</body>
</html>