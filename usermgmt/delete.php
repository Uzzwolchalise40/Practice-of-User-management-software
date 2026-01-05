<?php
require_once 'config.php';

if (!is_logged_in() || $_SESSION['username'] !== 'admin') {
    redirect('login.php');
}

if (isset($_GET['id'])) {
    $conn = getDBConnection();
    $delete_id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];
    
    // Don't allow deleting yourself
    if ($delete_id != $user_id) {
        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $stmt->close();
    }
    
    $conn->close();
}

redirect('dashboard.php');
?>