<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Shuttle Booking System</title>
  <link rel="stylesheet" href="/shuttlesystem/assets/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <header style="background:#007bff; padding:15px; color:#fff; display:flex; justify-content:space-between; align-items:center;">
    <h1 style="margin:0; font-size:1.5rem;">Shuttle System</h1>
    <nav>
      <ul style="list-style:none; margin:0; padding:0; display:flex; gap:20px;">
        <li><a href="/shuttlesystem/public/index.php" style="color:#fff; text-decoration:none;">Home</a></li>

        <?php if (isset($_SESSION['users'])): ?>
          <?php if ($_SESSION['users']['role'] === 'users'): ?>
            <li><a href="/shuttlesystem/public/route.php" style="color:#fff; text-decoration:none;">Routes</a></li>
            <li><a href="/shuttlesystem/public/booking.php" style="color:#fff; text-decoration:none;">My Bookings</a></li>
          <?php elseif ($_SESSION['users']['role'] === 'driver'): ?>
            <li><a href="/shuttlesystem/public/schedule.php" style="color:#fff; text-decoration:none;">My Schedules</a></li>
            <?php elseif ($_SESSION['users']['role'] === 'admin'): ?>
            <li><a href="/shuttlesystem/admin/admin_dashboard.php" style="color:#fff; text-decoration:none;">Admin Dashboard</a></li>
          <?php endif; ?>
          <li><a href="/shuttlesystem/public/logout.php" style="color:#fff; text-decoration:none;">Logout</a></li>
        <?php else: ?>
          <li><a href="/shuttlesystem/public/login.php" style="color:#fff; text-decoration:none;">Login</a></li>
          <li><a href="/shuttlesystem/public/register.php" style="color:#fff; text-decoration:none;">Register</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>
  <main style="padding:20px;">
