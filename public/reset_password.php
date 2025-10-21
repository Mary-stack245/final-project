<?php
require_once '../includes/config.php';
session_start();

$message = '';
$token = $_GET['token'] ?? '';

// ✅ 1. Check if token exists
if (!$token) {
    die('<p style="text-align:center;color:red;">Invalid or missing token.</p>');
}

// ✅ 2. Validate token in DB
$stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token = ? AND reset_expires > NOW()");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    die('<p style="text-align:center;color:red;">Invalid or expired token.</p>');
}

// ✅ 3. Handle password update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_pass = trim($_POST['password'] ?? '');
    $confirm_pass = trim($_POST['confirm_password'] ?? '');

    if (strlen($new_pass) < 6) {
        $message = "⚠ Password must be at least 6 characters long.";
    } elseif ($new_pass !== $confirm_pass) {
        $message = "⚠ Passwords do not match.";
    } else {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE user_id = ?");
        $update->execute([$hashed, $user['user_id']]);
        $message = "✅ Password reset successful! <a href='login.php'>Click here to login</a>.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password | Shuttle Booking System</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(120deg, #ff6b00, #ff914d);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
.container {
    background: #fff;
    width: 100%;
    max-width: 420px;
    padding: 35px 25px;
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    text-align: center;
}
h2 {
    color: #ff6b00;
    margin-bottom: 20px;
}
input[type="password"] {
    width: 90%;
    padding: 12px;
    margin: 8px 0;
    border: 1px solid #ccc;
    border-radius: 25px;
    outline: none;
    font-size: 15px;
}
button {
    width: 95%;
    background: #ff6b00;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    font-size: 16px;
    transition: 0.3s;
}
button:hover {
    background: #e55d00;
}
.message {
    margin-top: 15px;
    padding: 10px;
    border-radius: 10px;
    font-weight: 500;
}
.success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}
.error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
a {
    color: #ff6b00;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="container">
    <h2>Reset Your Password</h2>
    <form method="POST">
        <input type="password" name="password" placeholder="Enter new password" required>
        <br>
        <input type="password" name="confirm_password" placeholder="Confirm new password" required>
        <br>
        <button type="submit">Update Password</button>
    </form>

    <?php if ($message): ?>
        <div class="message <?= strpos($message, '✅') !== false ? 'success' : 'error' ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
