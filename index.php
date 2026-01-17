<?php 
// Include configuration file 
require_once 'config.php'; 
 
// If already logged in, redirect to account 
if (!empty($_SESSION['user_id'])) { 
    header('Location: account.php'); 
    exit; 
} 
 
// Initialize 
$errors = []; 
$old = ['email'=>'']; 
 
// show flash message from registration if set 
$flash_success = ''; 
if (!empty($_SESSION['flash_success'])) { 
    $flash_success = $_SESSION['flash_success']; 
    unset($_SESSION['flash_success']); 
} 
 
// Handle form submission 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) { 
    $email = trim($_POST['email'] ?? ''); 
    $password = $_POST['password'] ?? ''; 
    $old['email'] = $email; 
 
    if ($email === '') { 
        $errors['email'] = 'Email is required'; 
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { 
        $errors['email'] = 'Email is not valid'; 
    } 
    if ($password === '') { 
        $errors['password'] = 'Password is required'; 
    } 
 
    if (empty($errors)) { 
        $db = db_connect(); 
        $stmt = $db->prepare('SELECT id, first_name, last_name, email, password FROM users WHERE email = ? LIMIT 1'); 
        $stmt->bind_param('s', $email); 
        $stmt->execute(); 
        $res = $stmt->get_result(); 
        if ($user = $res->fetch_assoc()) { 
            if (password_verify($password, $user['password'])) { 
                // login success 
                session_regenerate_id(true); 
                $_SESSION['user_id'] = $user['id']; 
                header('Location: account.php'); 
                exit; 
            } else { 
                $errors['general'] = 'Email or password is incorrect'; 
            } 
        } else { 
            $errors['general'] = 'Email or password is incorrect'; 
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
    <title>Login</title>
    <!-- Link to CSS -->
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="card">
    <h2>Login</h2>
    <p class="muted">Use the login form below to access your account.</p>
    
    <?php if (!empty($errors)): ?>
        <div class="top-messages error">
            <?php foreach ($errors as $err): ?>
                <div><?php echo e($err); ?></div>
            <?php endforeach; ?>
        </div>
    <?php elseif (!empty($flash_success)): ?>
        <div class="top-messages success"><?php echo e($flash_success); ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="<?php echo e($old['email']); ?>" required>
        </div>
        <div class="form-group">
            <label for="password_l">Password</label>
            <input id="password_l" name="password" type="password" required>
            <span class="muted"><a href="forgot.php">Forgot Password?</a></span>
        </div>
        <div>
            <input type="submit" name="submit" class="btn" value="Login">
        </div>
        <div class="switch-links">
            <span class="muted">Don't have an account?</span>
            <a href="register.php">Register</a>
        </div>
    </form>
</div>