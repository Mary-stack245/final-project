<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure only drivers can access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'driver') {
    header("Location: ../public/login.php");
    exit;
}

// ✅ CORRECT: Use 'id' if that's how you store it in session (common in many systems)
// If your DB uses 'user_id', change to $_SESSION['user']['user_id']
$driver_id = $_SESSION['user']['user_id'] ?? null;

if (!$driver_id) {
    die("Driver ID not found in session.");
}

// ✅ FETCH TRIPS FROM DATABASE
try {
    $stmt = $pdo->prepare("
        SELECT 
            b.booking_id,
            b.status,
            b.pickup,
            b.dropoff,
            b.booked_at,
            u.name AS passenger_name,
            u.phone AS passenger_phone,
            u.profile_pic AS passenger_pic,
            s.departure_time,
            r.origin,
            r.destination,
            v.plate_number
        FROM bookings b
        INNER JOIN users u ON b.user_id = u.user_id
        INNER JOIN schedules s ON b.schedule_id = s.schedule_id
        INNER JOIN routes r ON s.route_id = r.route_id
        LEFT JOIN vehicles v ON s.vehicle_id = v.vehicle_id
        WHERE s.driver_id = ?
        ORDER BY s.departure_time ASC
    ");
    $stmt->execute([$driver_id]);
    $trips = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Trip fetch error: " . $e->getMessage());
    $trips = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Trips | Driver Panel</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: #f5f9ff;
      color: #333;
      line-height: 1.6;
    }
    .navbar {
      background: linear-gradient(90deg, #007bff, #0056b3);
      padding: 14px 20px;
      display: flex;
      justify-content: center;
      gap: 25px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
      flex-wrap: wrap;
    }
    .navbar a {
      color: white;
      text-decoration: none;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 8px 16px;
      border-radius: 8px;
      transition: all 0.25s ease;
    }
    .navbar a:hover, .navbar a.active {
      background: rgba(255,255,255,0.2);
      transform: translateY(-2px);
    }
    .header {
      background: linear-gradient(135deg, #007bff, #00c6ff);
      padding: 40px 20px;
      text-align: center;
      color: white;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .container {
      max-width: 1200px;
      margin: 30px auto;
      padding: 0 20px;
    }
    .card {
      background: white;
      border-radius: 14px;
      box-shadow: 0 6px 16px rgba(0,0,0,0.08);
      overflow: hidden;
      margin-bottom: 25px;
      transition: transform 0.3s ease;
    }
    .card:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 22px rgba(0,123,255,0.15);
    }
    .card-header {
      padding: 18px 24px;
      background: #f8f9fa;
      border-bottom: 1px solid #eee;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
    }
    .passenger-info {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .passenger-pic {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #007bff;
    }
    .default-pic {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background: linear-gradient(135deg, #007bff, #00b4d8);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 20px;
    }
    .card-body {
      padding: 20px 24px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 16px;
    }
    .info-item {
      display: flex;
      flex-direction: column;
    }
    .info-label {
      font-size: 13px;
      color: #666;
      margin-bottom: 4px;
      font-weight: 600;
    }
    .info-value {
      font-size: 16px;
      color: #222;
    }
    .status-badge {
      padding: 6px 14px;
      border-radius: 20px;
      font-weight: bold;
      font-size: 14px;
    }
    .status-pending { background: #fff3cd; color: #856404; }
    .status-completed { background: #d4edda; color: #155724; }
    .status-cancelled { background: #f8d7da; color: #721c24; }
    .no-trips {
      text-align: center;
      padding: 50px 20px;
      color: #666;
      font-style: italic;
    }
    .no-trips i {
      font-size: 48px;
      margin-bottom: 16px;
      color: #ccc;
    }
    @media (max-width: 768px) {
      .card-body {
        grid-template-columns: 1fr;
      }
      .navbar {
        gap: 10px;
        padding: 12px;
      }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <a href="driver_dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
  <a href="driver_trips.php" class="active"><i class="fas fa-route"></i> My Trips</a>
  <a href="driver_profile.php"><i class="fas fa-user"></i> Profile</a>
  <a href="../public/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</nav>

<!-- Header -->
<div class="header">
  <h1><i class="fas fa-van-shuttle"></i> My Assigned Trips</h1>
  <p>Manage your upcoming and past passenger rides</p>
</div>

<!-- Main Content -->
<div class="container">
  <?php if (!empty($trips)): ?>
    <?php foreach ($trips as $trip): ?>
      <div class="card">
        <div class="card-header">
          <div class="passenger-info">
            <?php if (!empty($trip['passenger_pic'])): ?>
              <img src="../<?= htmlspecialchars($trip['passenger_pic']) ?>" 
                   alt="Passenger" class="passenger-pic">
            <?php else: ?>
              <div class="default-pic"><i class="fas fa-user"></i></div>
            <?php endif; ?>
            <div>
              <div style="font-weight: bold; font-size: 18px;">
                <?= e($trip['passenger_name']) ?>
              </div>
              <div style="font-size: 14px; color: #007bff;">
                <i class="fas fa-phone"></i> <?= e($trip['passenger_phone']) ?>
              </div>
            </div>
          </div>
          <span class="status-badge status-<?= strtolower($trip['status']) ?>">
            <?= e($trip['status']) ?>
          </span>
        </div>
        <div class="card-body">
          <div class="info-item">
            <span class="info-label">ROUTE</span>
            <span class="info-value">
              <?= e($trip['origin']) ?> → <?= e($trip['destination']) ?>
            </span>
          </div>
          <div class="info-item">
            <span class="info-label">PICKUP</span>
            <span class="info-value"><?= e($trip['pickup']) ?></span>
          </div>
          <div class="info-item">
            <span class="info-label">DROP-OFF</span>
            <span class="info-value"><?= e($trip['dropoff']) ?></span>
          </div>
          <div class="info-item">
            <span class="info-label">DEPARTURE</span>
            <span class="info-value">
              <?= date("D, M j Y \a\\t g:i A", strtotime($trip['departure_time'])) ?>
            </span>
          </div>
          <?php if (!empty($trip['plate_number'])): ?>
          <div class="info-item">
            <span class="info-label">VEHICLE</span>
            <span class="info-value"><?= e($trip['plate_number']) ?></span>
          </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="no-trips">
      <i class="fas fa-bus"></i>
      <h3>No trips assigned yet</h3>
      <p>You’ll see your scheduled rides here once passengers book on your routes.</p>
    </div>
  <?php endif; ?>
</div>

</body>
</html>