<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php'; // for e()

// Start session if needed (for user context in future)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

$booking_id = $_POST['booking_id'] ?? null;
$provider   = $_POST['provider'] ?? 'manual';

if (!$booking_id || !is_numeric($booking_id)) {
    http_response_code(400);
    exit('Invalid booking ID.');
}

$booking_id = (int)$booking_id;

try {
    $pdo->beginTransaction();

    // Fetch full booking with route/schedule info to get accurate price
    $stmt = $pdo->prepare('
        SELECT 
            b.booking_id, b.status, b.payment_status,
            s.price AS amount
        FROM bookings b
        JOIN schedules s ON b.schedule_id = s.schedule_id
        WHERE b.booking_id = ?
        FOR UPDATE
    ');
    $stmt->execute([$booking_id]);
    $booking = $stmt->fetch();

    if (!$booking) {
        throw new Exception('Booking not found.');
    }

    // Prevent paying for already paid/cancelled bookings
    if ($booking['payment_status'] === 'paid') {
        throw new Exception('Booking already paid.');
    }
    if ($booking['status'] === 'cancelled') {
        throw new Exception('Cannot pay for a cancelled booking.');
    }

    $amount = (float)$booking['amount'];

    // Insert payment record
    $stmt = $pdo->prepare('
        INSERT INTO payments (booking_id, provider, amount, status, created_at) 
        VALUES (?, ?, ?, ?, NOW())
    ');
    $stmt->execute([$booking_id, $provider, $amount, 'pending']);
    $payment_id = $pdo->lastInsertId();

    // 🔁 SIMULATE PAYMENT SUCCESS (for dev only!)
    // In production, this would be replaced by actual payment gateway callback
    $stmt = $pdo->prepare('UPDATE payments SET status = ? WHERE payment_id = ?');
    $stmt->execute(['confirmed', $payment_id]);

    $stmt = $pdo->prepare('
        UPDATE bookings 
        SET payment_status = ?, status = ? 
        WHERE booking_id = ?
    ');
    $stmt->execute(['paid', 'confirmed', $booking_id]);

    $pdo->commit();

    // Show success page
    include __DIR__ . '/../includes/header.php';
    ?>
    
    <style>
      body {
        font-family: "Segoe UI", Arial, sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 0;
      }
      .checkout-success {
        max-width: 600px;
        margin: 60px auto;
        background: #fff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        text-align: center;
        animation: fadeIn 1s ease;
      }
      .checkout-success h2 {
        color: #28a745;
        font-size: 1.8rem;
        margin-bottom: 20px;
      }
      .checkout-success p {
        font-size: 1rem;
        color: #555;
        margin: 12px 0;
      }
      .btn-primary {
        display: inline-block;
        background: #007bff;
        color: #fff;
        text-decoration: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        transition: 0.3s;
      }
      .btn-primary:hover {
        background: #0056b3;
      }
      @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
      }
    </style>

    <section class="checkout-success">
      <h2><i class="fa-solid fa-circle-check"></i> Payment Successful</h2>
      <p>Your booking <strong>#<?php echo e($booking_id); ?></strong> has been confirmed.</p>
      <p><a href="/account.php" class="btn-primary">Go to My Account</a></p>
    </section>
    
    <?php
    include __DIR__ . '/../includes/footer.php';
    exit;

} catch (Exception $e) {
    $pdo->rollback();
    http_response_code(400);
    echo "Error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    exit;
}
?>