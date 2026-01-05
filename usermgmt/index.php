<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>User Management System</h1>
            <div class="nav-menu">
                <a href="index.php">Home</a>
                <?php if(is_logged_in()): ?>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="edit.php">Edit Profile</a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="form-container">
            <h2>Welcome to User Management System</h2>
            <p style="text-align: center; margin-bottom: 30px;">Complete user management solution</p>
            
            <?php if(!is_logged_in()): ?>
                <div style="text-align: center;">
                    <a href="register.php" class="btn" style="margin-right: 10px;">Register Now</a>
                    <a href="login.php" class="btn">Login</a>
                </div>
            <?php else: ?>
                <div style="text-align: center;">
                    <a href="dashboard.php" class="btn">Go to Dashboard</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>