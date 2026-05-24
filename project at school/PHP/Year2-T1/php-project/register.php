<?php
session_start();
require_once 'config/database.php';
require_once 'classes/User.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $fullName = trim($_POST['full_name'] ?? '');

    if (empty($email) || empty($password) || empty($fullName)) {
        $error = "All fields are required";
    } else {
        $userObj = new User($pdo);
        if ($userObj->register($email, $password, $fullName)) {
            $success = "Account created! You can now <a href='login.php'>sign in</a>.";
        } else {
            $error = "Registration failed. Email might already be in use.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Easy Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; background: #EAEDED; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .register-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        .logo { text-align: center; font-size: 2rem; font-weight: bold; margin-bottom: 20px; cursor: pointer; }
        .logo span { color: #febd69; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #DDD; border-radius: 4px; }
        .btn-register { width: 100%; padding: 10px; background: #ffd814; border: 1px solid #fcd200; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .error { color: #c40000; margin-bottom: 15px; }
        .success { color: #1a8917; margin-bottom: 15px; }
        .login-link { text-align: center; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="register-box">
        <div class="logo" onclick="window.location.href='index.php'">Easy<span>shop</span></div>
        <h2>Create Account</h2>
        <?php if ($error): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>
        <?php if ($success): ?><div class="success"><?php echo $success; ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-register">Create Account</button>
        </form>
        <div class="login-link">
            Already have an account? <a href="login.php">Sign In</a>
        </div>
    </div>
</body>
</html>
