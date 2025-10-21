<?php
// index.php
session_start();
require_once __DIR__ . '/includes/config.php';

require_once __DIR__ . '/includes/helpers.php';  
?>  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Shuttle Management System</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f8f9fa;
        }
        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .hero {
            background: linear-gradient(rgba(0, 0, 80, 0.7), rgba(0, 0, 80, 0.7)), 
                        url('https://images.unsplash.com/photo-1503376780353-7e6692767b70') no-repeat center center/cover;
            color: white;
            height: 90vh;
            display: flex;
            align-items: center;
            text-align: center;
        }
        .hero h1 {
            font-size: 3.5rem;
            font-weight: bold;
            animation: fadeInDown 1.5s;
        }
        .hero p {
            font-size: 1.3rem;
            margin-top: 10px;
            animation: fadeInUp 1.5s;
        }
        .cta-btn {
            background-color: #ff6b00;
            color: white;
            border-radius: 50px;
            padding: 12px 35px;
            font-weight: bold;
            margin-top: 20px;
            display: inline-block;
            transition: 0.3s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .cta-btn:hover {
            background-color: #e65c00;
            transform: scale(1.05);
        }
        .feature-icon {
            font-size: 2.5rem;
            color: #007bff;
            margin-bottom: 15px;
        }
        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            transition: 0.3s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        footer {
            background-color: #222;
            color: #aaa;
            padding: 20px 0;
            text-align: center;
        }

        /* Animations */
        @keyframes fadeInDown {
          from { opacity: 0; transform: translateY(-30px);}
          to { opacity: 1; transform: translateY(0);}
        }
        @keyframes fadeInUp {
          from { opacity: 0; transform: translateY(30px);}
          to { opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">🚐 OSMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
        data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/shuttlesystem/public/login.php">Book Shuttle</a></li>
        <li class="nav-item"><a class="nav-link" href="/shuttlesystem/public/schedule.php">Schedules</a></li>
        <li class="nav-item"><a class="nav-link" href="/shuttlesystem/public/contact.php">Contact</a></li>
        <?php if(isset($_SESSION['user_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="/shuttlesystem/dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="/shuttlesystem/public/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/shuttlesystem/public/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="/shuttlesystem/public/register.php">Sign Up</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Welcome to OSMS</h1>
        <p>Your easiest way to book and manage shuttle rides online.</p>
        <a href="public/login.php" class="cta-btn">🚍 Book a Shuttle Now</a>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">🚌</div>
                    <h3>Easy Booking</h3>
                    <p>Book your shuttle ride online in just a few clicks, anytime, anywhere.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">⏰</div>
                    <h3>Real-Time Schedules</h3>
                    <p>View shuttle availability and schedules in real-time, so you never miss a ride.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">💳</div>
                    <h3>Secure Payments</h3>
                    <p>Pay safely online using secure payment gateways integrated into the system.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <p>&copy; <?php echo date('Y'); ?> Online Shuttle Management System. All Rights Reserved.</p>
</footer>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
