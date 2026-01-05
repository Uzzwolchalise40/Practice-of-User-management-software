<?php
require_once 'config.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$conn = getDBConnection();

// Get current user data
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Check if session has username, if not set it
if (!isset($_SESSION['username']) && isset($user['username'])) {
    $_SESSION['username'] = $user['username'];
    $_SESSION['fullname'] = $user['fullname'];
    $_SESSION['email'] = $user['email'];
}

// Get all users (for admin view)
$all_users = [];
if (isset($_SESSION['username']) && $_SESSION['username'] === 'admin') {
    $all_sql = "SELECT * FROM users ORDER BY created_at DESC";
    $all_result = $conn->query($all_sql);
    $all_users = $all_result->fetch_all(MYSQLI_ASSOC);
}

$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Dashboard</h1>
            <div class="nav-menu">
                <a href="index.php">Home</a>
                <a href="edit.php">Edit Profile</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
        
        <div class="dashboard-container">
            <div class="user-info">
                <h2>Welcome, <?php echo htmlspecialchars($user['fullname']); ?>!</h2>
                <p>Username: <?php echo htmlspecialchars($user['username']); ?></p>
                <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
                <p>Member since: <?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
            </div>
            
            <div class="shortcut-tools">
                <a href="edit.php" class="tool-card">
                    <h3>Edit Profile</h3>
                    <p>Update your information</p>
                </a>
                
                <a href="edit.php?change_password=1" class="tool-card">
                    <h3>Change Password</h3>
                    <p>Update security</p>
                </a>
                
                <?php if(isset($_SESSION['username']) && $_SESSION['username'] === 'admin'): ?>
                <a href="#users" class="tool-card">
                    <h3>Manage Users</h3>
                    <p>Admin panel</p>
                </a>
                <?php endif; ?>
            </div>
            
            <?php if(isset($_SESSION['username']) && $_SESSION['username'] === 'admin' && !empty($all_users)): ?>
            <div class="table-container" id="users">
                <h2>All Users</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($all_users as $u): ?>
                        <tr>
                            <td><?php echo $u['id']; ?></td>
                            <td><?php echo htmlspecialchars($u['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($u['username']); ?></td>
                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                            <td><?php echo htmlspecialchars($u['phone']); ?></td>
                            <td><?php echo $u['status'] ? 'Active' : 'Inactive'; ?></td>
                            <td><?php echo date('M j, Y', strtotime($u['created_at'])); ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $u['id']; ?>" class="action-btn edit-btn">Edit</a>
                                <?php if($u['id'] != $user_id): ?>
                                <a href="delete.php?id=<?php echo $u['id']; ?>" 
                                   class="action-btn delete-btn"
                                   onclick="return confirm('Delete this user?')">Delete</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>