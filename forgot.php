<?php 
// Include configuration file 
require_once 'config.php'; 
 
// Initialize 
$errors = []; 
$status = ''; 
 
// Handle form submission 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) { 
    $email = trim($_POST['email'] ?? ''); 
    if ($email === '') { 
        $errors['email'] = 'Email is required'; 
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { 
        $errors['email'] = 'Email is not valid'; 
    } 
 
    if (empty($errors)) { 
        $db = db_connect(); 
        $stmt = $db->prepare('SELECT id, first_name FROM users WHERE email = ? LIMIT 1'); 
        $stmt->bind_param('s', $email); 
        $stmt->execute(); 
        $res = $stmt->get_result(); 
        if ($user = $res->fetch_assoc()) { 
            $token = bin2hex(random_bytes(16)); 
            $expires = date('Y-m-d H:i:s', time() + 3600); // 1 hour 
            $up = $db->prepare('UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?'); 
            $up->bind_param('ssi', $token, $expires, $user['id']); 
            if ($up->execute()) { 
                $resetLink = BASE_URL . 'reset.php?token=' . $token; 
                $subject = 'Password reset request'; 
                $message = "Hello " . $user['first_name'] . ",\n\n" . 
                    "We received a request to reset your password. Click the link below to reset it:\n\n" . 
                    $resetLink . "\n\nIf you didn't request this, please ignore this email.\n\n" . 
                    "Regards\n" . MAIL_FROM; 
                $headers = 'From: ' . MAIL_FROM . "\r\n" . 'Reply-To: ' . MAIL_FROM . "\r\n"; 
                // Try to send mail; on many dev environments this may not be configured. 
                @mail($email, $subject, $message, $headers); 
 
                $status = 'A password reset link has been sent to your email address. Please check your inbox.'; 
            } else { 
                $errors['general'] = 'Unable to create reset request. Try again later.'; 
            } 
            $up->close(); 
        } else { 
            // Don't reveal whether email exists 
            $status = 'If the email exists in our system, a reset link has been sent.'; 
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
    <title>Forgot Password</title>
    <!-- Link CSS -->
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    

<div class="card">
    <h2>Forgot Password</h2>
    <p class="muted">Enter your email address below to receive a password reset link.</p>

    <?php if (!empty($errors)): ?>
        <div class="top-messages error">
            <?php foreach ($errors as $err): ?>
                <div><?php echo e($err); ?></div>
            <?php endforeach; ?>
        </div>
    <?php elseif ($status): ?>
        <div class="top-messages success"><?php echo e($status); ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label for="email_f">Email</label>
            <input type="email" id="email_f" name="email" required>
        </div>
        <div>
            <input type="submit" name="submit" class="btn" value="Send Reset Link">
            
            <a class="btn secondary" href="<?php echo BASE_URL; ?>">Back</a>
        </div>
    </form>
</div>