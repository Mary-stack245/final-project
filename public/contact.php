<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once '../includes/config.php'; // adjust path if needed

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $subject && $message) {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $subject, $message])) {
            $success = "✅ Your message has been sent successfully!";
        } else {
            $error = "❌ Something went wrong. Please try again later.";
        }
    } else {
        $error = "⚠️ Please fill in all fields before submitting.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - Shuttle Booking System</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #e3f2fd, #bbdefb);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      padding: 20px;
    }

    .contact-container {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 600px;
      padding: 40px 50px;
      text-align: center;
      animation: fadeIn 0.8s ease;
    }

    h2 {
      color: #1565c0;
      margin-bottom: 10px;
      font-size: 1.8rem;
    }

    p {
      color: #555;
      margin-bottom: 25px;
      font-size: 0.95rem;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    input, textarea {
      width: 100%;
      padding: 12px 15px;
      border-radius: 10px;
      border: 1px solid #ccc;
      font-size: 15px;
      font-family: 'Poppins', sans-serif;
      transition: 0.3s;
    }

    input:focus, textarea:focus {
      border-color: #1565c0;
      box-shadow: 0 0 8px rgba(21, 101, 192, 0.3);
      outline: none;
    }

    textarea {
      resize: none;
      height: 120px;
    }

    button {
      background: #1565c0;
      color: white;
      border: none;
      padding: 12px;
      font-size: 16px;
      border-radius: 10px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background: #0d47a1;
    }

    .message {
      margin-top: 15px;
      font-weight: bold;
    }

    .success {
      color: #2e7d32;
      background: #e8f5e9;
      border-radius: 8px;
      padding: 10px;
    }

    .error {
      color: #c62828;
      background: #ffebee;
      border-radius: 8px;
      padding: 10px;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <div class="contact-container">
    <h2>📩 Contact Us</h2>
    <p>Have questions or feedback? Fill out the form below and we'll get back to you soon.</p>

    <?php if ($success): ?>
      <div class="message success"><?= $success ?></div>
    <?php elseif ($error): ?>
      <div class="message error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
      <input type="text" name="name" placeholder="Your Full Name" required>
      <input type="email" name="email" placeholder="Your Email Address" required>
      <input type="text" name="subject" placeholder="Subject" required>
      <textarea name="message" placeholder="Type your message..." required></textarea>
      <button type="submit">Send Message</button>
    </form>
  </div>

</body>
</html>
