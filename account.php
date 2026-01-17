<?php 
// Include configuration file 
require_once 'config.php'; 
 
// If not logged in, redirect to login 
if (empty($_SESSION['user_id'])) { 
    header('Location: ' . BASE_URL); 
    exit; 
} 
 
// Fetch user details 
$db = db_connect(); 
$stmt = $db->prepare('SELECT id, first_name, last_name, email, created_at FROM users WHERE id = ? LIMIT 1'); 
$stmt->bind_param('i', $_SESSION['user_id']); 
$stmt->execute(); 
$res = $stmt->get_result(); 
if (!$user = $res->fetch_assoc()) { 
    // user missing 
    session_destroy(); 
    header('Location: ' . BASE_URL); 
    exit; 
} 
$stmt->close(); 
$db->close(); 
 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account</title>
    <!-- Link CSS -->
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    

<div class="card">
    <div class="account">
        <h2>My Account</h2>
        <div>
            <a class="btn secondary" href="logout.php">Logout</a>
        </div>
    </div>
    <div style="margin-top:12px">
        <p><strong>First name:</strong> <?php echo e($user['first_name']); ?></p>
        <p><strong>Last name:</strong> <?php echo e($user['last_name']); ?></p>
        <p><strong>Email:</strong> <?php echo e($user['email']); ?></p>
        <p class="muted">Member since: <?php echo e($user['created_at']); ?></p>
    </div>
</div>