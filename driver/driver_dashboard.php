<?php
require_once __DIR__ . '/../includes/config.php';
session_start();

// ✅ Ensure only logged-in drivers access this page
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'driver') {
    header("Location: ../public/login.php");
    exit;
}

$driver = $_SESSION['user'];
$driver_id = $driver['user_id'];

// ✅ 1. Total trips assigned to driver
$stmt = $pdo->prepare("SELECT COUNT(*) FROM schedules WHERE driver_id = ?");
$stmt->execute([$driver_id]);
$total_trips = $stmt->fetchColumn();

// ✅ 2. Total passengers across all assigned trips
$stmt = $pdo->prepare("
    SELECT COUNT(DISTINCT b.user_id)
    FROM bookings b
    JOIN schedules s ON b.schedule_id = s.schedule_id
    WHERE s.driver_id = ?
");
$stmt->execute([$driver_id]);
$total_passengers = $stmt->fetchColumn();

// ✅ 3. Assigned trips with passenger info
$stmt = $pdo->prepare("
    SELECT 
        r.origin, 
        r.destination,
        s.schedule_id,
        s.departure_time,
        s.arrival_time,
        v.plate_no,
        COUNT(b.booking_id) AS total_passengers
    FROM schedules s
    JOIN routes r ON s.route_id = r.route_id
    JOIN vehicles v ON s.vehicle_id = v.vehicle_id
    LEFT JOIN bookings b ON s.schedule_id = b.schedule_id
    WHERE s.driver_id = ?
    GROUP BY s.schedule_id
    ORDER BY s.departure_time ASC
");
$stmt->execute([$driver_id]);
$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ✅ 4. Passenger list for driver’s trips
$stmt = $pdo->prepare("
    SELECT 
        u.name AS passenger_name,
        u.email,
        u.phone,
        r.origin,
        r.destination,
        s.departure_time,
        b.pickup,
        b.dropoff,
        b.status
    FROM bookings b
    JOIN users u ON b.user_id = u.user_id
    JOIN schedules s ON b.schedule_id = s.schedule_id
    JOIN routes r ON s.route_id = r.route_id
    WHERE s.driver_id = ?
    ORDER BY s.departure_time DESC
");
$stmt->execute([$driver_id]);
$passengers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Driver Dashboard - Shuttle System</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      margin: 0;
      background: #f4f6f9;
      color: #333;
    }
    header {
      background: #007bff;
      color: white;
      padding: 1rem 2rem;
      text-align: center;
    }
    .dashboard {
      display: grid;
      grid-template-columns: 250px 1fr;
      min-height: 100vh;
    }
    aside {
      background: #1f2937;
      color: white;
      padding: 2rem 1rem;
    }
    aside h2 {
      text-align: center;
      margin-bottom: 1.5rem;
    }
    aside a {
      color: #ddd;
      text-decoration: none;
      display: block;
      padding: 0.7rem 1rem;
      border-radius: 8px;
      margin: 0.2rem 0;
      transition: background 0.3s;
    }
    aside a:hover {
      background: #374151;
    }
    main {
      padding: 2rem;
    }
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }
    .card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      padding: 1.5rem;
      text-align: center;
    }
    .card i {
      font-size: 2rem;
      color: #007bff;
    }
    .card h3 {
      margin: 0.5rem 0;
      font-size: 1.8rem;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      margin-bottom: 2rem;
    }
    th, td {
      padding: 0.8rem 1rem;
      text-align: left;
    }
    th {
      background: #007bff;
      color: white;
    }
    tr:nth-child(even) {
      background: #f9f9f9;
    }
    .status-confirmed { color: green; font-weight: bold; }
    .status-pending { color: orange; font-weight: bold; }
    .status-cancelled { color: red; font-weight: bold; }
  </style>
</head>
<body>
  <header>
    <h1>Welcome, <?php echo htmlspecialchars($driver['name']); ?> 👋</h1>
  </header>

  <div class="dashboard">
    <aside>
      <h2>Driver Panel</h2>
      <a href="driver_dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
      <a href="driver_trips.php"><i class="fas fa-route"></i> My Trips</a>
      <a href="../public/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </aside>

    <main>
      <h2>Driver Overview</h2>
      <div class="cards">
        <div class="card">
          <i class="fas fa-road"></i>
          <h3><?php echo $total_trips; ?></h3>
          <p>Assigned Trips</p>
        </div>

        <div class="card">
          <i class="fas fa-users"></i>
          <h3><?php echo $total_passengers; ?></h3>
          <p>Total Passengers</p>
        </div>
      </div>

      <h2>Assigned Trips</h2>
      <table>
        <thead>
          <tr>
            <th>Route</th>
            <th>Vehicle</th>
            <th>Departure</th>
            <th>Arrival</th>
            <th>Passengers</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($trips): ?>
            <?php foreach ($trips as $trip): ?>
              <tr>
                <td><?php echo htmlspecialchars($trip['origin'] . " → " . $trip['destination']); ?></td>
                <td><?php echo htmlspecialchars($trip['plate_no']); ?></td>
                <td><?php echo date("D, M j Y g:i A", strtotime($trip['departure_time'])); ?></td>
                <td><?php echo date("D, M j Y g:i A", strtotime($trip['arrival_time'])); ?></td>
                <td><?php echo $trip['total_passengers']; ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="5" style="text-align:center;">No trips assigned yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>

      <h2>Passengers on My Trips</h2>
      <table>
        <thead>
          <tr>
            <th>Passenger</th>
            <th>Contact</th>
            <th>Route</th>
            <th>Pickup</th>
            <th>Dropoff</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($passengers): ?>
            <?php foreach ($passengers as $p): ?>
              <tr>
                <td><?php echo htmlspecialchars($p['passenger_name']); ?></td>
                <td>
                  📞 <?php echo htmlspecialchars($p['phone']); ?><br>
                  ✉️ <?php echo htmlspecialchars($p['email']); ?>
                </td>
                <td><?php echo htmlspecialchars($p['origin'] . " → " . $p['destination']); ?></td>
                <td><?php echo htmlspecialchars($p['pickup']); ?></td>
                <td><?php echo htmlspecialchars($p['dropoff']); ?></td>
                <td><span class="status-<?php echo strtolower($p['status']); ?>"><?php echo ucfirst($p['status']); ?></span></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="6" style="text-align:center;">No passengers yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </main>
  </div>
</body>
</html>
 