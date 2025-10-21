<?php
// api/users.php
require_once __DIR__ . '/../includes/helpers.php';
require_admin();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query("SELECT id,name,email,phone,role,suspended,created_at FROM users ORDER BY created_at DESC LIMIT 500");
    json_response(['data'=>$stmt->fetchAll()]);
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || !isset($input['action']) || !isset($input['user_id'])) json_response(['error'=>'Invalid payload'],400);
    $action = $input['action']; $uid = (int)$input['user_id'];
    if ($action === 'suspend') {
        $pdo->prepare("UPDATE users SET suspended = 1 WHERE id = ?")->execute([$uid]);
        json_response(['ok'=>true]);
    }
    if ($action === 'activate') {
        $pdo->prepare("UPDATE users SET suspended = 0 WHERE id = ?")->execute([$uid]);
        json_response(['ok'=>true]);
    }
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM users WHERE id = ? LIMIT 1")->execute([$uid]);
        json_response(['ok'=>true]);
    }
    json_response(['error'=>'Unknown action'],400);
}

json_response(['error'=>'Method not allowed'],405);
