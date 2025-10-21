<?php
require_once __DIR__ . '/../includes/config.php';
session_start();

// Fetch schedules
$schedules = $pdo->query("
    SELECT 
        s.schedule_id AS id,
        s.departure_time AS time,
        v.plate_no AS shuttle,
        u.name AS driver
    FROM schedules s
    LEFT JOIN vehicles v ON s.vehicle_id = v.vehicle_id
    LEFT JOIN users u ON s.driver_id = u.user_id
    ORDER BY s.departure_time
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Schedules | Admin</title>
</head>
<body style="font-family:Arial,sans-serif;background:#f4f6f9;padding:20px;margin:0;">

    <!-- Header -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h1 style="margin:0;color:#1e3c72;">🚌 Schedules</h1>
        <a href="schedule.php" 
           style="background:#16a085;color:#fff;padding:8px 15px;border-radius:6px;text-decoration:none;font-weight:bold;transition:0.3s;">
           + Add Schedule
        </a>
    </div>

    <a href="admin_dashboard.php" style="display:inline-block;margin-bottom:20px;color:#3498db;text-decoration:none;font-weight:bold;">← Back to Dashboard</a>

    <?php if(empty($schedules)): ?>
        <p style="color:#555;font-size:16px;">No schedules found.</p>
    <?php else: ?>
        <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;background:#fff;box-shadow:0 4px 12px rgba(0,0,0,0.1);border-radius:8px;overflow:hidden;">
            <thead>
                <tr style="background:#1e3c72;color:#fff;text-align:left;">
                    <th style="padding:12px;">Time</th>
                    <th style="padding:12px;">Shuttle</th>
                    <th style="padding:12px;">Driver</th>
                    <th style="padding:12px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($schedules as $sc): ?>
                <tr style="border-bottom:1px solid #eee;transition:background 0.3s;cursor:pointer;" 
                    onmouseover="this.style.background='#f1f5f9';" 
                    onmouseout="this.style.background='';">
                    <td style="padding:12px;font-weight:bold;"><?= htmlspecialchars($sc['time']); ?></td>
                    <td style="padding:12px;"><?= htmlspecialchars($sc['shuttle'] ?? '—'); ?></td>
                    <td style="padding:12px;"><?= htmlspecialchars($sc['driver'] ?? '—'); ?></td>
                    <td style="padding:12px;">
                        <a href="schedule_edit.php?id=<?= (int)$sc['id']; ?>" 
                           style="color:#1d4ed8;text-decoration:none;margin-right:8px;font-weight:bold;"
                           onmouseover="this.style.textDecoration='underline';" 
                           onmouseout="this.style.textDecoration='none';">
                           Edit
                        </a>
                        <a href="schedule_delete.php?id=<?= (int)$sc['id']; ?>" 
                           style="color:#e74c3c;text-decoration:none;font-weight:bold;"
                           onmouseover="this.style.textDecoration='underline';" 
                           onmouseout="this.style.textDecoration='none';">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>

</body>
</html>
