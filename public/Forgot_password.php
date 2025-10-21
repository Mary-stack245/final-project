<?php
require_once '../includes/config.php';
session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    // Check if email exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // Generate token
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Save token in database (add column reset_token, reset_expires if not existing)
        $pdo->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE email = ?")
            ->execute([$token, $expires, $email]);

        // Simulated reset link (in production, you’d send this via email)
        $reset_link = "http://localhost/public/reset_password.php?token=" . $token;

        $message = "✅ Password reset link generated successfully.<br><br>
                    Copy this link to reset your password:<br>
                    <a href='$reset_link'>$reset_link</a>";
    } else {
        $message = "⚠ No account found with that email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password - OSMS</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100vh;
    margin: 0;
}
.container {
    background: #fff;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    width: 100%;
    max-width: 400px;
    text-align: center;
}
h2 {
    color: #6a11cb;
    margin-bottom: 20px;
}
input[type="email"] {
    width: 85%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 25px;
    border: 1px solid #ccc;
    outline: none;
    font-size: 15px;
}
button {
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    color: #fff;
    border: none;
    padding: 12px 25px;
    border-radius: 25px;
    cursor: pointer;
    transition: 0.3s;
}
button:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(37,117,252,0.4);
}
.message {
    margin-top: 15px;
    padding: 10px;
    border-radius: 10px;
    background: #f9f9f9;
    font-size: 14px;
}
a {
    color: #2575fc;
    text-decoration: none;
    display: inline-block;
    margin-top: 10px;
}
a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="container">
    <h2>Forgot Password</h2>
    <p>Enter your email to reset your password.</p>
    <form method="POST">
        <input type="email" name="email" placeholder="Enter your Email" required>
        <br>
        <button type="submit">Send Reset Link</button>
    </form>
    <?php if ($message): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>
    <a href="login.php">← Back to Login</a>
</div>
</body>
</html>
