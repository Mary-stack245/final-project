<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';

if (!is_logged_in()) {
    header('Location: /huttlesystem/login.php');
    exit;
}

$user = current_user();

// fetch bookings
$stmt = $pdo->prepare('
    SELECT b.*, r.origin, r.destination, s.departure_time
    FROM bookings b
    JOIN schedules s ON b.schedule_id = s.schedule_id
    JOIN routes r ON s.route_id = r.route_id
    WHERE b.passenger_id = ?
    ORDER BY b.created_at DESC
');
$stmt->execute([$user['passenger_id']]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<section class="my-bookings">
  <h2><i class="fa-solid fa-ticket"></i> My Bookings</h2>
  <p>Welcome back, <strong><?php echo e($user['name']); ?></strong></p>

  <?php if ($bookings): ?>
    <div class="card-grid">
      <?php foreach ($bookings as $b): ?>
        <article class="card">
          <h3>Booking #<?php echo e($b['booking_id']); ?></h3>
          <p><i class="fa-solid fa-map"></i> Route: <?php echo e($b['origin']); ?> → <?php echo e($b['destination']); ?></p>
          <p><i class="fa-solid fa-clock"></i> Departure: <?php echo e($b['departure_time']); ?></p>
          <p><i class="fa-solid fa-money-bill"></i> Total: Ksh <?php echo number_format($b['total'], 2); ?></p>
          <p><i class="fa-solid fa-info-circle"></i> Status: 
            <span class="status-<?php echo strtolower($b['status']); ?>">
              <?php echo e($b['status']); ?>
            </span>
          </p>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p>You have no bookings yet.</p>
  <?php endif; ?>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
