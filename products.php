<?php
require_once 'db.php';

$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'GET') {
    $res = $mysqli->query('SELECT * FROM products ORDER BY id ASC');
    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    json_out($rows);
    exit;
}

// For POST/PUT/DELETE, expect JSON body
$body = json_decode(file_get_contents('php://input'), true);
if ($method === 'POST') {
    $stmt = $mysqli->prepare('INSERT INTO products (name, category, categoryName, price, image) VALUES (?, ?, ?, ?, ?)');
    $stmt->bind_param('sssds', $body['name'], $body['category'], $body['categoryName'], $body['price'], $body['image']);
    $stmt->execute();
    json_out(['success' => true, 'id' => $stmt->insert_id]);
    exit;
}
if ($method === 'PUT') {
    // require id
    if (empty($body['id'])) { http_response_code(400); json_out(['error' => 'Missing id']); exit; }
    $stmt = $mysqli->prepare('UPDATE products SET name=?, category=?, categoryName=?, price=?, image=? WHERE id=?');
    $stmt->bind_param('sssdsi', $body['name'], $body['category'], $body['categoryName'], $body['price'], $body['image'], $body['id']);
    $stmt->execute();
    json_out(['success' => true]);
    exit;
}
if ($method === 'DELETE') {
    // expect id in query string ?id=x
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if (!$id) { http_response_code(400); json_out(['error' => 'Missing id']); exit; }
    $stmt = $mysqli->prepare('DELETE FROM products WHERE id=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    json_out(['success' => true]);
    exit;
}
http_response_code(405);
json_out(['error' => 'Method not allowed']);
?>