<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ✅ Ensure user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: /login.php');
    exit;
}

// ✅ Fetch routes and related schedules
try {
    $sql = "
        SELECT 
            r.route_id, 
            r.route_name, 
            r.origin, 
            r.destination,
            sc.schedule_id,
            sc.departure_time,
            sc.arrival_time,
            sc.price,
            sc.status,
            sc.shuttle_name,
            sh.seats_available
        FROM routes r
        LEFT JOIN schedules sc ON sc.route_id = r.route_id
        LEFT JOIN shuttles sh ON sh.shuttle_id = sc.vehicle_id
        ORDER BY r.route_name ASC, sc.departure_time ASC
    ";

    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Organize schedules under each route
    $routes = [];
    foreach ($rows as $row) {
        $route_id = $row['route_id'];
        if (!isset($routes[$route_id])) {
            $routes[$route_id] = [
                'route_name' => $row['route_name'],
                'origin' => $row['origin'],
                'destination' => $row['destination'],
                'schedules' => []
            ];
        }

        if ($row['schedule_id']) {
            $routes[$route_id]['schedules'][] = [
                'schedule_id' => $row['schedule_id'],
                'departure_time' => $row['departure_time'],
                'arrival_time' => $row['arrival_time'],
                'price' => $row['price'],
                'status' => $row['status'],
                'shuttle_name' => $row['shuttle_name'],
                'seats_available' => $row['seats_available']
            ];
        }
    }
} catch (Exception $e) {
    error_log('Error fetching routes: ' . $e->getMessage());
    $routes = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Available Routes | Shuttle System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Poppins', sans-serif; background: #f5f8fc; color: #333; line-height: 1.6; }
header { background: linear-gradient(135deg, #ff6b00, #ff8c1a); color: white; padding: 30px 0; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.15); }
header h1 { font-size: 32px; margin-bottom: 6px; }
header p { font-size: 15px; opacity: 0.95; }
.container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
.routes-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(310px, 1fr)); gap: 25px; }
.route-card { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 18px rgba(0,0,0,0.12); transition: transform 0.3s ease, box-shadow 0.3s ease; position: relative; }
.route-card:hover { transform: translateY(-6px); box-shadow: 0 12px 24px rgba(255,107,0,0.25); }
.card-header { background: linear-gradient(135deg, #ff6b00, #ff8c1a); color: white; padding: 18px; text-align: center; }
.card-header h3 { font-size: 20px; font-weight: 600; margin: 0; }
.card-body { padding: 20px; }
.route-info { margin: 10px 0; display: flex; align-items: center; gap: 12px; font-size: 15px; color: #444; }
.route-info i { color: #ff6b00; width: 22px; text-align: center; font-size: 17px; }
.btn { display: inline-block; background: #ff6b00; color: white; padding: 10px 18px; border-radius: 50px; text-decoration: none; font-weight: 600; margin-top: 12px; transition: background 0.3s, transform 0.2s; }
.btn:hover { background: #e65c00; transform: translateY(-2px); }
.no-routes { text-align: center; padding: 50px; color: #777; font-style: italic; font-size: 17px; }
@keyframes fadeIn { from {opacity: 0; transform: translateY(15px);} to {opacity: 1; transform: translateY(0);} }
.route-card { animation: fadeIn 0.6s ease forwards; }
@media (max-width: 600px) { header h1 { font-size: 24px; } .btn { font-size: 14px; padding: 8px 14px; } }
</style>
</head>
<body>

<header>
  <h1><i class="fas fa-route"></i> Available Shuttle Routes</h1>
  <p>Select a route to view schedules and book your seat</p>
</header>

<div class="container">
  <?php if (!empty($routes)): ?>
    <div class="routes-grid">
      <?php foreach ($routes as $route_id => $route): ?>
        <div class="route-card">
          <div class="card-header">
            <h3><?= e($route['route_name']); ?></h3>
          </div>
          <div class="card-body">
            <div class="route-info">
              <i class="fas fa-map-marker-alt"></i>
              <span><strong>From:</strong> <?= e($route['origin']); ?></span>
            </div>
            <div class="route-info">
              <i class="fas fa-map-pin"></i>
              <span><strong>To:</strong> <?= e($route['destination']); ?></span>
            </div>

            <?php if (!empty($route['schedules'])): ?>
              <?php foreach ($route['schedules'] as $sch): ?>
                <div class="route-info">
                  <i class="fas fa-clock"></i>
                  <span><strong>Departure:</strong> <?= e($sch['departure_time']); ?></span>
                </div>
                <div class="route-info">
                  <i class="fas fa-clock"></i>
                  <span><strong>Arrival:</strong> <?= e($sch['arrival_time']); ?></span>
                </div>
                <div class="route-info">
                  <i class="fas fa-coins"></i>
                  <span><strong>Fare:</strong> KSh <?= number_format($sch['price'], 2); ?></span>
                </div>
                <div class="route-info">
                  <i class="fas fa-chair"></i>
                  <span><strong>Seats:</strong> <?= e($sch['seats_available']); ?></span>
                </div>
                <div class="route-info">
                  <i class="fas fa-bus"></i>
                  <span><strong>Shuttle:</strong> <?= e($sch['shuttle_name']); ?></span>
                </div>
                <hr style="margin: 10px 0;">
              <?php endforeach; ?>
            <?php else: ?>
              <div class="route-info" style="color:#999;">
                No schedules available yet.
              </div>
            <?php endif; ?>

            <a href="schedules.php?route_id=<?= $route_id; ?>" class="btn">
              <i class="fas fa-clock"></i> View Schedules
            </a>
            <a href="book_shuttle.php?route_id=<?= $route_id; ?>" class="btn" style="margin-left:10px;">
              <i class="fas fa-ticket-alt"></i> Book Now
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="no-routes">
      <i class="fas fa-exclamation-triangle" style="font-size: 40px; color: #ccc;"></i>
      <p>No available routes at the moment. Please check again later.</p>
    </div>
  <?php endif; ?>
</div>

</body>
</html>
