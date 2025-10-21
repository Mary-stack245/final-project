<?php
session_start();

// Optional: Verify if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting...</title>
    <style>
        /* Inline CSS - all styles embedded */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            box-sizing: border-box;
        }

        .redirect-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .redirect-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .redirect-title {
            font-size: 2.2rem;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .redirect-message {
            font-size: 1.2rem;
            margin-bottom: 30px;
            line-height: 1.6;
            opacity: 0.9;
        }

        .progress-bar {
            height: 8px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
            overflow: hidden;
            margin-top: 20px;
            width: 100%;
        }

        .progress-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(to right, #00c9ff, #92fe9d);
            border-radius: 4px;
            animation: progress 3s ease-in-out forwards;
        }

        @keyframes progress {
            0% { width: 0%; }
            100% { width: 100%; }
        }

        .redirect-footer {
            margin-top: 30px;
            font-size: 0.9rem;
            opacity: 0.7;
        }

        .redirect-footer a {
            color: #92fe9d;
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .redirect-container {
                padding: 30px 20px;
            }
            .redirect-title {
                font-size: 1.8rem;
            }
            .redirect-message {
                font-size: 1rem;
            }
        }
    </style>
    <!-- Optional: Load Font Awesome from CDN for the check icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="redirect-container">
        <div class="redirect-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1 class="redirect-title">Login Successful!</h1>
        <p class="redirect-message">
            <?php 
            echo isset($_SESSION['login_success']) 
                ? htmlspecialchars($_SESSION['login_success']) 
                : 'Redirecting to your dashboard...'; 
            ?>
        </p>
        <div class="progress-bar">
            <div class="progress-fill"></div>
        </div>
        <p class="redirect-footer">
            If you're not redirected automatically, click <a href="../admin/admin_dashboard.php">here</a>
        </p>
    </div>

    <script>
        // Auto-redirect after 3 seconds
        setTimeout(function() {
            window.location.href = '../admin/admin_dashboard.php';
        }, 3000);
    </script>
</body>
</html>