<?php
// api/bookings.php
require_once __DIR__ . '/../includes/helpers.php';
require_admin();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // list recent bookings (limit 100)
    $stmt = $pdo->prepare("SELECT b.*, u.name AS booked_by, s.code AS shuttle_code, d.name AS driver_name
                           FROM bookings b
                           LEFT JOIN users u ON b.user_id = u.id
                           LEFT JOIN shuttles s ON b.shuttle_id = s.id
                           LEFT JOIN drivers d ON b.driver_id = d.id
                           ORDER BY b.created_at DESC LIMIT 200");
    $stmt->execute();
    $rows = $stmt->fetchAll();
    json_response(['data' => $rows]);
}

if ($method === 'POST') {
    // require JSON body {action: 'approve'|'cancel'|'reassign', booking_id: int, ...}
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || !isset($input['action']) || !isset($input['booking_id'])) {
        json_response(['error' => 'Invalid payload'], 400);
    }
    $action = $input['action'];
    $booking_id = (int)$input['booking_id'];

    if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'Confirmed' WHERE id = ? LIMIT 1");
        $stmt->execute([$booking_id]);
        json_response(['ok' => true]);
    } elseif ($action === 'cancel') {
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'Cancelled' WHERE id = ? LIMIT 1");
        $stmt->execute([$booking_id]);
        json_response(['ok' => true]);
    } elseif ($action === 'reassign') {
        // expects shuttle_id and driver_id optionally
        $shuttle_id = $input['shuttle_id'] ?? null;
        $driver_id = $input['driver_id'] ?? null;
        $fields = [];
        $params = [];
        if ($shuttle_id) { $fields[] = "shuttle_id = ?"; $params[] = (int)$shuttle_id; }
        if ($driver_id)  { $fields[] = "driver_id = ?";  $params[] = (int)$driver_id; }
        if (empty($fields)) json_response(['error' => 'Nothing to update'], 400);
        $params[] = $booking_id;
        $sql = "UPDATE bookings SET " . implode(',', $fields) . " WHERE id = ? LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        json_response(['ok' => true]);
    } else {
        json_response(['error' => 'Unknown action'], 400);
    }
}

json_response(['error' => 'Method not allowed'], 405);
