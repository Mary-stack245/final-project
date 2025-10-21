<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';
session_start();

// ✅ Ensure only admin can access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  header('Location: ../public/login.php');
  exit;
}

// ✅ Define request method
$method = $_SERVER['REQUEST_METHOD'];

// ✅ Handle GET request (fetch drivers)
if ($method === 'GET') {
    $stmt = $pdo->query("
        SELECT d.*, s.code AS assigned_shuttle_code 
        FROM driver d 
        LEFT JOIN shuttles s ON d.assigned_shuttle_id = s.id 
        ORDER BY d.id DESC
    ");
    json_response(['data' => $stmt->fetchAll()]);
    exit;
}

// ✅ Handle POST request (add new driver)
if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || empty($input['name'])) {
        json_response(['error' => 'Incomplete data'], 400);
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT INTO drivers (name, phone, license_no, assigned_shuttle_id) 
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([
        $input['name'],
        $input['phone'] ?? null,
        $input['license_no'] ?? null,
        $input['assigned_shuttle_id'] ?? null
    ]);

    json_response(['ok' => true, 'id' => $pdo->lastInsertId()]);
    exit;
}

// ✅ Handle PUT request (update driver)
if ($method === 'PUT') {
    parse_str(file_get_contents("php://input"), $put);
    $id = (int)($put['id'] ?? 0);

    if (!$id) {
        json_response(['error' => 'Missing id'], 400);
        exit;
    }

    $fields = [];
    $params = [];

    foreach (['name', 'phone', 'license_no', 'assigned_shuttle_id', 'active', 'rating'] as $f) {
        if (isset($put[$f])) {
            $fields[] = "$f = ?";
            $params[] = $put[$f];
        }
    }

    $params[] = $id;
    $sql = "UPDATE drivers SET " . implode(',', $fields) . " WHERE id = ? LIMIT 1";
    $pdo->prepare($sql)->execute($params);

    json_response(['ok' => true]);
    exit;
}

// ✅ Default response if method not allowed
json_response(['error' => 'Method not allowed'], 405);
exit;
