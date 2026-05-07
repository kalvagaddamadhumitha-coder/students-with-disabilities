<?php
session_start();

// Log logout activity if user was logged in
if (isset($_SESSION['user_id'])) {
    require_once 'db.php';
    $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details, ip_address) VALUES (?, 'logout', 'User logged out', ?)");
    $stmt->execute([$_SESSION['user_id'], $_SERVER['REMOTE_ADDR']]);
}

// Destroy session
session_destroy();

// Redirect to home page
header('Location: index.php');
exit();
?>