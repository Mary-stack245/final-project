<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../includes/config.php';
session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation
    if (!$name || !$email || !$phone || !$password || !$confirm_password) {
        $message = '⚠️ All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '⚠️ Please enter a valid email.';
    } elseif ($password !== $confirm_password) {
        $message = '⚠️ Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $message = '⚠️ Password must be at least 6 characters.';
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $message = '⚠️ Email is already registered.';
        } else {
            // Hash password and insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("
                INSERT INTO users (name, email, phone, password, role, created_at)
                VALUES (?, ?, ?, ?, 'user', NOW())
            ");
            if ($stmt->execute([$name, $email, $phone, $hashed_password])) {
                $message = '✅ Registration successful! You can now log in.';
            } else {
                $message = '❌ Registration failed. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Online Shuttle Management System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
/* === GLOBAL STYLES === */
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    background-size: cover;
    height: 100vh;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
}

.login-container {
    width: 100%;
    max-width: 450px;
    padding: 45px 35px;
    background: rgba(255, 255, 255, 0.12);
    border-radius: 25px;
    backdrop-filter: blur(15px);
    text-align: center;
    box-shadow: 0 10px 35px rgba(0,0,0,0.4);
}

h2 {
    font-weight: 600;
    font-size: 28px;
    margin-bottom: 25px;
    color: #fff;
}

.input-group {
    position: relative;
    width: 100%;
    margin: 12px 0;
}

.input-group i {
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    color: #6a11cb;
    font-size: 18px;
}

input[type="text"], input[type="email"], input[type="tel"], input[type="password"] {
    width: 100%;
    padding: 12px 45px;
    border-radius: 25px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.9);
    color: #333;
    font-size: 15px;
    text-align: center;
}

button {
    width: 80%;
    padding: 12px;
    border: none;
    border-radius: 25px;
    background: linear-gradient(135deg, #2575fc, #6a11cb);
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 10px;
}

.message {
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 15px;
    font-size: 14px;
}
.success { background: rgba(40, 167, 69, 0.2); color: #a3d9a5; }
.error { background: rgba(220, 53, 69, 0.2); color: #f8d7da; }

.footer-links {
    margin-top: 20px;
    font-size: 14px;
}
.footer-links a {
    color: #ffd166;
    text-decoration: none;
}
</style>
</head>

<body>
<div class="login-container">
    <h2><i class="fa-solid fa-user-plus"></i> Register</h2>
    
    <?php if ($message): ?>
        <div class="message <?= strpos($message, '✅') !== false ? 'success' : 'error' ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <i class="fa-solid fa-user"></i>
            <input type="text" name="name" placeholder="Full Name" required 
                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
        </div>
        <div class="input-group">
            <i class="fa-solid fa-envelope"></i>
            <input type="email" name="email" placeholder="Email Address" required
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="input-group">
            <i class="fa-solid fa-phone"></i>
            <input type="tel" name="phone" placeholder="Phone Number" required
                   value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
        </div>
        <div class="input-group">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required minlength="6">
        </div>
        <div class="input-group">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        </div>
        <button type="submit"><i class="fa-solid fa-user-check"></i> Register</button>
    </form>

    <div class="footer-links">
        <p>✅ Already have an account? <a href="login.php">Login here</a></p>
    </div>
</div>
</body>
</html>