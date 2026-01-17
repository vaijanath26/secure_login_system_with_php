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
$old = ['first_name'=>'','last_name'=>'','email'=>'']; 
 
// Handle form submission 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) { 
    $first = trim($_POST['first_name'] ?? ''); 
    $last = trim($_POST['last_name'] ?? ''); 
    $email = trim($_POST['email'] ?? ''); 
    $password = $_POST['password'] ?? ''; 
    $confirm = $_POST['password_confirm'] ?? ''; 
    $old = ['first_name'=>$first,'last_name'=>$last,'email'=>$email]; 
 
    // Validation 
    if ($first === '') { 
        $errors['first_name'] = 'First name is required'; 
    } 
    if ($last === '') { 
        $errors['last_name'] = 'Last name is required'; 
    } 
    if ($email === '') { 
        $errors['email'] = 'Email is required'; 
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { 
        $errors['email'] = 'Email is not valid'; 
    } 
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
        $stmt = $db->prepare('SELECT id FROM users WHERE email = ? LIMIT 1'); 
        $stmt->bind_param('s', $email); 
        $stmt->execute(); 
        $stmt->store_result(); 
        if ($stmt->num_rows > 0) { 
            $errors['email'] = 'Email is already registered'; 
        } else { 
            $hash = password_hash($password, PASSWORD_DEFAULT); 
            $ins = $db->prepare('INSERT INTO users (first_name,last_name,email,password) VALUES (?,?,?,?)'); 
            $ins->bind_param('ssss', $first, $last, $email, $hash); 
            if ($ins->execute()) { 
                // set a flash message and redirect to login (index.php) 
                $_SESSION['flash_success'] = 'Registration successful. You may now log in.'; 
                header('Location: '.BASE_URL); 
                exit; 
            } else { 
                $errors['general'] = 'Registration failed. Please try again.'; 
            } 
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
    <title>Register</title>
    <!-- Link CSS -->
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    

<div class="card">
    <h2>Registration</h2>
    <p class="muted">Please fill this form to create an account.</p>

    <?php if (!empty($errors)): ?>
        <div class="top-messages error">
            <?php foreach ($errors as $err): ?>
                <div><?php echo e($err); ?></div>
            <?php endforeach; ?>
        </div>
    <?php elseif (!empty($success)): ?>
        <div class="top-messages success"><?php echo e($success); ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label for="first_name">First name</label>
            <input type="text" id="first_name" name="first_name" value="<?php echo e($old['first_name']); ?>" required>
        </div>
        <div class="form-group">
            <label for="last_name">Last name</label>
            <input type="text" id="last_name" name="last_name" value="<?php echo e($old['last_name']); ?>" required>
        </div>
        <div class="form-group">
            <label for="email_r">Email</label>
            <input type="email" id="email_r" name="email" value="<?php echo e($old['email']); ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="password_confirm">Confirm Password</label>
            <input type="password" id="password_confirm" name="password_confirm" required>
        </div>
        <div>
            <input type="submit" name="submit" class="btn" value="Register">
            
            <a class="btn secondary" href="<?php echo BASE_URL; ?>">Back to login</a>
        </div>
        <div class="switch-links">
            <span class="muted">Already registered?</span>
            <a href="<?php echo BASE_URL; ?>">Login</a>
        </div>
    </form>
</div>