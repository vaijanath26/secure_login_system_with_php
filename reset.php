<?php 
// Include configuration file 
require_once 'config.php'; 
 
// Initialize 
$errors = []; 
$status = ''; 
 
// Get token from URL 
$token = $_GET['token'] ?? ''; 
 
// Handle form submission 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) { 
    $token = $_POST['token'] ?? ''; 
    $password = $_POST['password'] ?? ''; 
    $confirm = $_POST['password_confirm'] ?? ''; 
 
    if ($password === '') { 
        $errors['password'] = 'Password is required'; 
    } elseif (strlen($password) < 8) { 
        $errors['password'] = 'Password must be at least 8 characters'; 
    } 
    if ($confirm !== $password) { 
        $errors['password_confirm'] = 'Passwords do not match'; 
    } 
 
    if (empty($errors)) { 
        $db = db_connect(); 
        $stmt = $db->prepare('SELECT id, reset_expires FROM users WHERE reset_token = ? LIMIT 1'); 
        $stmt->bind_param('s', $token); 
        $stmt->execute(); 
        $res = $stmt->get_result(); 
        if ($user = $res->fetch_assoc()) { 
            if ($user['reset_expires'] === null || strtotime($user['reset_expires']) < time()) { 
                $errors['general'] = 'Reset token has expired'; 
            } else { 
                $hash = password_hash($password, PASSWORD_DEFAULT); 
                $up = $db->prepare('UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?'); 
                $up->bind_param('si', $hash, $user['id']); 
                if ($up->execute()) { 
                    $status = 'Your password has been reset successfully. You may now log in.'; 
                } else { 
                    $errors['general'] = 'Unable to reset password. Try again later.'; 
                } 
                $up->close(); 
            } 
        } else { 
            $errors['general'] = 'Invalid reset token'; 
        } 
        $stmt->close(); 
        $db->close(); 
    } 
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <!-- Link CSS -->
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>


<div class="card">
    <h2>Reset Password</h2>
    <p class="muted">Reset your password using the form below.</p>

    <?php if (!empty($errors)): ?>
        <div class="top-messages error">
            <?php foreach ($errors as $err): ?>
                <div><?php echo e($err); ?></div>
            <?php endforeach; ?>
        </div>
    <?php elseif ($status): ?>
        <div class="top-messages success"><?php echo e($status); ?></div>
        <div style="margin-top:12px">
            <a class="btn" href="<?php echo BASE_URL; ?>">Go to Login</a>
        </div>
    <?php endif; ?>

    <?php if (empty($status)): ?>
    <form method="post">
        <div class="form-group">
            <label for="password">New Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="password_confirm">Confirm New Password</label>
            <input type="password" id="password_confirm" name="password_confirm" required>
        </div>
        <div>
            <input type="hidden" name="token" value="<?php echo e($token); ?>">
            <input type="submit" name="submit" class="btn" value="Reset Password">
            
            <a class="btn secondary" href="<?php echo BASE_URL; ?>">Cancel</a>
        </div>
    </form>
    <?php endif; ?>
</div>