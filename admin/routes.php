<?php
/*
 🛣️ Routes Management
 ---------------------
 Features:
  - List routes (Stops, Fare)
  - Actions: Add, Update, Remove
*/
require_once __DIR__ . '/../includes/config.php';
session_start();
$routes = $pdo->query("SELECT * FROM routes ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Routes</title></head>
<body style="font-family:Arial,sans-serif;background:#f9fafb;padding:20px;">
  <a href="admin_dashboard.php">← Back</a>
  <h1>Routes</h1>
  <a href="route_add.php" style="background:#111;color:#fff;padding:6px 10px;border-radius:6px;">+ Add Route</a>

  <table style="width:100%;margin-top:10px;background:#fff;border-collapse:collapse;border-radius:6px;overflow:hidden;">
    <thead><tr style="background:#f3f4f6;">
      <th style="padding:8px;">ID</th><th>Stops</th><th>Fare</th><th>Actions</th>
    </tr></thead>
    <tbody>
      <?php foreach($routes as $r): ?>
      <tr>
        <td style="padding:8px;"><?php echo $r['id']; ?></td>
        <td><?php echo $r['stops']; ?></td>
        <td><?php echo $r['fare']; ?></td>
        <td>
          <a href="route_edit.php?id=<?php echo $r['id']; ?>">Edit</a> |
          <a href="route_delete.php?id=<?php echo $r['id']; ?>" style="color:red;">Delete</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body></html>
