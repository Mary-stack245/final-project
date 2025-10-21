<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../includes/config.php';
session_start();

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if ($email && $pass) {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $u = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($u && password_verify($pass, $u['password'])) {
            $_SESSION['user'] = $u;

            switch (strtolower(trim($u['role']))) {
                case 'admin':
                    header('Location: ../admin/admin_dashboard.php'); exit;
                case 'driver':
                    header('Location: ../driver/driver_dashboard.php'); exit;
                case 'user':
                case 'passenger':
                case 'customer':
                case '':
                    header('Location: ../users/user_dashboard.php'); exit;
                default:
                    $err = 'Unsupported user role: ' . htmlspecialchars($u['role'] ?: 'none');
            }
        } else {
            $err = 'Invalid email or password.';
        }
    } else {
        $err = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Online Shuttle Booking Management System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
@keyframes backgroundShift {
    0% { background-position: 0 0; }
    50% { background-position: 50% 50%; }
    100% { background-position: 100% 0; }
}
@keyframes floatIn {
    from { opacity: 0; transform: translateY(-40px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes fadeSlide {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes shake {
    0% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    50% { transform: translateX(5px); }
    75% { transform: translateX(-5px); }
    100% { transform: translateX(0); }
}
body {
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Poppins', sans-serif;
    background: 
        linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
        url('../images/2nk.png') no-repeat center center fixed;
    background-size: cover;
    animation: backgroundShift 25s infinite alternate;
    overflow: hidden;
}
.container {
    width: 100%;
    max-width: 420px;
    padding: 45px 35px;
    background: rgba(255,255,255,0.2);
    border-radius: 25px;
    backdrop-filter: blur(15px);
    text-align: center;
    box-shadow: 0 10px 35px rgba(0,0,0,0.4);
    animation: floatIn 1s ease forwards;
}
h2 {
    font-weight: 600;
    font-size: 28px;
    margin-bottom: 25px;
    color: #fff;
    animation: fadeSlide 1s ease forwards;
}
form {
    display: flex;
    flex-direction: column;
    align-items: center;
}
.input-group {
    position: relative;
    width: 100%;
    display: flex;
    justify-content: center;
    margin: 15px 0;
}
.input-group i {
    position: absolute;
    left: 45px;
    top: 12px;
    color: #6a11cb;
}
input {
    width: 80%;
    padding: 12px 45px;
    border-radius: 25px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.9);
    color: #333;
    font-size: 15px;
    text-align: center;
    transition: all 0.3s ease;
}
input:focus {
    background: #fff;
    box-shadow: 0 0 10px rgba(37,117,252,0.5);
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
    transition: all 0.3s ease;
    margin-top: 10px;
}
button:hover {
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    transform: scale(1.05);
}
a {
    color: #ffd166;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
.error {
    background: rgba(255,0,0,0.15);
    color: #ff4444;
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 15px;
    animation: shake 0.3s ease-in-out;
}
</style>
</head>
<body>

<div class="container">
    <h2><i class="fa-solid fa-bus"></i> OSMS Login</h2>

    <?php if (!empty($err)): ?>
        <div class="error">
            <i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($err) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <i class="fa-solid fa-envelope"></i>
            <input type="email" name="email" placeholder="Enter your Email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="input-group">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="password" placeholder="Enter your Password" required>
        </div>
        <button type="submit">
            <i class="fa-solid fa-right-to-bracket"></i> Login
        </button>
    </form>

    <div style="margin-top:15px; color:#ffd166;">
        <p>🚍 Don’t have an account? <a href="register.php">Register here</a></p>
        <p><a href="forgot_password.php">🔑 Forgot Password?</a></p>
    </div>
</div>

</body>
</html>
