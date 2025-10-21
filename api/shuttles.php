<?php
// api/shuttles.php
require_once __DIR__ . '/../includes/helpers.php';
require_admin();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query("SELECT * FROM shuttles ORDER BY id DESC");
    json_response(['data' => $stmt->fetchAll()]);
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || empty($input['code'])) json_response(['error'=>'Incomplete'],400);
    $stmt = $pdo->prepare("INSERT INTO shuttles (code,name,capacity,status) VALUES (?, ?, ?, ?)");
    $stmt->execute([$input['code'], $input['name'] ?? null, $input['capacity'] ?? 14, $input['status'] ?? 'Active']);
    json_response(['ok'=>true,'id'=>$pdo->lastInsertId()]);
}

if ($method === 'PUT') {
    parse_str(file_get_contents("php://input"), $put);
    $id = (int)($put['id'] ?? 0);
    if (!$id) json_response(['error'=>'Missing id'],400);
    $fields = [];
    $params = [];
    foreach (['code','name','capacity','status'] as $f) {
        if (isset($put[$f])) { $fields[] = "$f = ?"; $params[] = $put[$f]; }
    }
    if (empty($fields)) json_response(['error'=>'Nothing to update'],400);
    $params[] = $id;
    $sql = "UPDATE shuttles SET ".implode(',', $fields)." WHERE id = ? LIMIT 1";
    $pdo->prepare($sql)->execute($params);
    json_response(['ok'=>true]);
}

if ($method === 'DELETE') {
    parse_str(file_get_contents("php://input"), $del);
    $id = (int)($del['id'] ?? 0);
    if (!$id) json_response(['error'=>'Missing id'],400);
    $pdo->prepare("DELETE FROM shuttles WHERE id = ? LIMIT 1")->execute([$id]);
    json_response(['ok'=>true]);
}

json_response(['error'=>'Method not allowed'],405);
