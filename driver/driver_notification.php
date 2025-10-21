<?php
session_start();
require_once '../includes/config.php'; // Adjust path to your DB connection file



$driver_id = $_SESSION['user']['user_id'] ?? 0;

// Mark notification as read (if requested)
if (isset($_GET['mark_read'])) {
    $notif_id = intval($_GET['mark_read']);
    $stmt = $pdo->prepare("UPDATE driver_notifications SET is_read = 1 WHERE id = ? AND driver_id = ?");
    $stmt->execute([$notif_id, $driver_id]);
    header("Location: driver_notifications.php");
    exit;
}

// Fetch driver notifications
$stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$driver_id]);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Driver Notifications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            max-width: 800px;
        }

        h2 {
            color: #333;
            text-align: center;
        }

        .list-group-item {
            margin-bottom: 10px;
            border-radius: 8px;
        }

        .list-group-item-warning {
            background-color: #fff3cd !important;
        }

        .list-group-item .fw-bold {
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .btn-primary {
            font-size: 0.85rem;
            padding: 4px 8px;
        }

        .badge {
            font-size: 0.85rem;
        }

        .alert-info {
            text-align: center;
        }

        a.btn-secondary {
            display: block;
            width: 200px;
            margin: 20px auto 0 auto;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Your Notifications</h2>

    <?php if (count($notifications) === 0): ?>
        <div class="alert alert-info">No notifications yet.</div>
    <?php else: ?>
        <ul class="list-group">
            <?php foreach ($notifications as $notif): ?>
                <li class="list-group-item d-flex justify-content-between align-items-start <?= $notif['is_read'] ? '' : 'list-group-item-warning' ?>">
                    <div class="ms-2 me-auto">
                        <div class="fw-bold"><?= htmlspecialchars($notif['title']) ?></div>
                        <?= htmlspecialchars($notif['message']) ?>
                        <br><small class="text-muted"><?= $notif['created_at'] ?></small>
                    </div>
                    <?php if (!$notif['is_read']): ?>
                        <a href="?mark_read=<?= $notif['id'] ?>" class="btn btn-sm btn-primary">Mark as Read</a>
                    <?php else: ?>
                        <span class="badge bg-success rounded-pill">Read</span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <a href="driver_dashboard.php" class="btn btn-secondary mt-4">Back to Dashboard</a>
</div>
</body>
</html>
