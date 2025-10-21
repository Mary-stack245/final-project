<?php
session_start();
require_once '../includes/config.php';

// ✅ Ensure user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: ../public/login.php');
    exit;
}

// ✅ Fetch user info from session
$user_id = $_SESSION['user']['user_id'];

// ✅ Fetch latest user info from DB
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// ✅ Fetch latest 3 bookings
$latest_bookings = $pdo->prepare("
    SELECT * 
    FROM bookings 
    WHERE user_id = ? 
    ORDER BY booking_id DESC 
    LIMIT 3
");
$latest_bookings->execute([$user_id]);
$latest_bookings = $latest_bookings->fetchAll(PDO::FETCH_ASSOC);

// Determine current page for sidebar highlight
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard | Shuttle System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  display: flex;
  background: linear-gradient(135deg, #f9f9f9, #eef2f3);
  height: 100vh;
  overflow: hidden;
}

/* ===== Sidebar ===== */
.sidebar {
  width: 260px;
  background: linear-gradient(180deg, #ff6b00, #ff8c1a);
  color: white;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  box-shadow: 4px 0 10px rgba(0,0,0,0.15);
  padding: 20px 0;
  transition: all 0.4s ease-in-out;
}
.sidebar:hover { width: 270px; }

.profile {
  text-align: center;
  padding: 10px 20px;
}
.profile img {
  width: 90px;
  height: 90px;
  border-radius: 50%;
  border: 3px solid white;
  margin-bottom: 10px;
  transition: transform 0.3s ease-in-out, box-shadow 0.3s;
}
.profile img:hover { transform: rotate(15deg) scale(1.1); box-shadow: 0 6px 12px rgba(0,0,0,0.2); }
.profile h3 { margin: 5px 0 0; font-size: 18px; }
.profile p { font-size: 13px; opacity: 0.9; }

.sidebar nav {
  margin-top: 10px;
}
.sidebar nav a {
  display: block;
  padding: 12px 20px;
  margin: 4px 15px;
  text-decoration: none;
  color: white;
  border-radius: 8px;
  font-weight: 500;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}
.sidebar nav a::after {
  content: '';
  position: absolute;
  width: 0;
  height: 100%;
  top: 0;
  left: 0;
  background: rgba(255,255,255,0.15);
  transition: width 0.3s;
  border-radius: 8px;
}
.sidebar nav a:hover::after { width: 100%; }
.sidebar nav a:hover { transform: translateX(7px) scale(1.02); }
.sidebar nav a i { margin-right: 10px; transition: transform 0.3s; }
.sidebar nav a:hover i { transform: rotate(15deg); }
.sidebar nav a.active { background: rgba(255,255,255,0.4); box-shadow: 0 0 8px rgba(255,255,255,0.5); }

.logout {
  background: #c0392b;
  color: white;
  text-align: center;
  padding: 12px 0;
  border-radius: 8px;
  margin: 15px;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s ease-in-out;
  position: relative;
  overflow: hidden;
}
.logout::before {
  content: '';
  position: absolute;
  width: 100%;
  height: 100%;
  left: -100%;
  top: 0;
  background: rgba(255,255,255,0.2);
  transition: all 0.4s ease-in-out;
}
.logout:hover::before { left: 0; }
.logout:hover { background: #e74c3c; transform: translateY(-4px) scale(1.03); }

/* ===== Main Content ===== */
.main {
  flex: 1;
  padding: 30px;
  overflow-y: auto;
  background-image: url('https://i.imgur.com/Yt6zqcg.png');
  background-repeat: no-repeat;
  background-position: right bottom;
  background-size: 380px;
  scroll-behavior: smooth;
}
.header h1 { margin: 0; color: #ff6b00; font-size: 26px; }
.header p { color: #444; margin-top:5px; }

/* ===== Card Container ===== */
.card-container {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
  margin-top: 20px;
}

/* ===== Individual Cards ===== */
.card {
  flex: 1 1 300px;
  background: white;
  padding: 25px;
  border-radius: 14px;
  box-shadow: 0 6px 14px rgba(0,0,0,0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
  position: relative;
}
.card:hover {
  transform: translateY(-6px) scale(1.02);
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
  background: #fff9f5;
}
.card-img {
  width: 50px;
  height: 50px;
  object-fit: cover;
  float: left;
  margin-right: 15px;
  border-radius: 10px;
}

/* ===== Booking Cards inside the card ===== */
.booking-card {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-top: 12px;
  padding: 12px;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 3px 8px rgba(0,0,0,0.1);
  transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
  cursor: pointer;
}
.booking-card:hover {
  transform: translateY(-4px) scale(1.02);
  box-shadow: 0 8px 20px rgba(0,0,0,0.2);
  background: #fff7f0;
}
.booking-card::before {
  content: '🔥';
  position: absolute;
  top: -10px;
  right: -10px;
  font-size: 24px;
  opacity: 0;
  transition: all 0.3s ease-in-out;
}
.booking-card:hover::before { opacity: 1; transform: rotate(15deg) scale(1.2); }
.booking-img {
  width: 60px;
  height: 60px;
  object-fit: cover;
  border-radius: 8px;
}

/* ===== Buttons ===== */
.btn {
  display: inline-block;
  background: #ff6b00;
  color: #fff;
  padding: 8px 14px;
  border-radius: 30px;
  text-decoration: none;
  transition: all 0.3s ease-in-out;
  font-weight: 500;
  position: relative;
  overflow: hidden;
  margin-top: 5px;
}
.btn:hover { background: #e65c00; transform: translateY(-3px) scale(1.05); }
.cancel-btn { background:#c0392b; }
.cancel-btn:hover { background:#e74c3c; }

/* ===== Tooltip ===== */
[data-tooltip] { position: relative; cursor: pointer; }
[data-tooltip]:hover::after {
  content: attr(data-tooltip);
  position: absolute;
  bottom: 110%;
  left: 50%;
  transform: translateX(-50%);
  background: #ff6b00;
  color: white;
  padding: 5px 10px;
  border-radius: 6px;
  font-size: 12px;
  white-space: nowrap;
  opacity: 1;
  pointer-events: none;
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
  body { flex-direction: column; }
  .sidebar { width: 100%; flex-direction: row; overflow-x:auto; justify-content:center; }
  .sidebar nav { display:flex; flex-wrap:wrap; justify-content:center; }
  .sidebar nav a { margin:5px; }
  .main { padding:15px; }
  .card-container { flex-direction: column; gap: 15px; }
  .booking-card { flex-direction: column; align-items: flex-start; }
  .booking-img { margin-bottom: 8px; }
}
</style>
</head>
<body>

<!-- ===== Sidebar ===== -->
<div class="sidebar">
  <div>
    <div class="profile">
      <img src="<?= htmlspecialchars($user['profile_pic'] ?? '../images/default-user.png') ?>" alt="Profile Picture">
      <h3><?= htmlspecialchars($user['name']) ?></h3>
      <p><?= htmlspecialchars($user['email']) ?></p>
    </div>

    <nav>
      <a href="user_dashboard.php" class="<?= $current_page=='user_dashboard.php'?'active':'' ?>"><i class="fa-solid fa-house"></i> Dashboard</a>
      <a href="../public/route.php" class="<?= $current_page=='route.php'?'active':'' ?>"><i class="fa-solid fa-route"></i> Routes</a>
      <a href="../public/schedule.php" class="<?= $current_page=='schedule.php'?'active':'' ?>"><i class="fa-solid fa-bus"></i> Schedules</a>
      <a href="../public/book_shuttle.php" class="<?= $current_page=='book_shuttle.php'?'active':'' ?>"><i class="fa-solid fa-ticket"></i> Book a Shuttle</a>
      <a href="../public/booking.php" class="<?= $current_page=='booking.php'?'active':'' ?>"><i class="fa-solid fa-calendar-check"></i> My Bookings</a>
    
      <a href="../public/payments.php" class="<?= $current_page=='payments.php'?'active':'' ?>"><i class="fa-solid fa-credit-card"></i> Payments</a>
      <a href="../public/cancel_booking.php" class="<?= $current_page=='cancel_booking.php'?'active':'' ?>"><i class="fa-solid fa-ban"></i> Cancel Booking</a>
      <a href="edit_profile.php" class="<?= $current_page=='edit_profile.php'?'active':'' ?>"><i class="fa-solid fa-user-pen"></i> Edit Profile</a>
    </nav>
  </div>

  <a href="../public/logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<!-- ===== Main Content ===== -->
<div class="main">
  <div class="header">
    <h1>Welcome, <?= htmlspecialchars($user['name']) ?> 👋</h1>
    <p>Your role: <?= htmlspecialchars($user['role']) ?></p>
  </div>

  <div class="card-container">
    <div class="card" data-tooltip="View latest bookings">
      <img src="https://i.imgur.com/4M7IWwP.png" alt="Bookings" class="card-img">
      <h3>📅 Latest Bookings</h3>
      <?php if ($latest_bookings): ?>
        <?php foreach($latest_bookings as $booking): ?>
        <div class="booking-card">
          <img src="https://i.imgur.com/OK6ybsx.png" alt="Shuttle" class="booking-img">
          <div>
            <p><strong>Pickup:</strong> <?= htmlspecialchars($booking['pickup']) ?></p>
            <p><strong>Dropoff:</strong> <?= htmlspecialchars($booking['dropoff']) ?></p>
            <p><strong>Date:</strong> <?= date('M j, Y', strtotime($booking['created_at'])) ?></p>
            <p><strong>Status:</strong> <?= htmlspecialchars($booking['status']) ?></p>
            <a href="../public/booking_details.php?id=<?= $booking['booking_id'] ?>" class="btn"><i class="fa-solid fa-eye"></i> Details</a>
            <a href="../public/cancel_booking.php?id=<?= $booking['booking_id'] ?>" class="btn cancel-btn"><i class="fa-solid fa-ban"></i> Cancel</a>
          </div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>You have no recent bookings. <a href="../public/book_shuttle.php" class="btn">Book Now</a></p>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>
