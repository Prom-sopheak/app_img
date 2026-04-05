<?php
require_once 'db.php';

$method = $_SERVER['REQUEST_METHOD'];
$body = json_decode(file_get_contents('php://input'), true);

// Simple register (no password strength checks) — returns user without password
if ($method === 'POST' && isset($body['action']) && $body['action'] === 'register') {
    $passwordHash = password_hash($body['password'], PASSWORD_DEFAULT);
    $stmt = $mysqli->prepare('INSERT INTO users (name, email, password, phone, role, image) VALUES (?, ?, ?, ?, ?, ?)');
    $role = isset($body['role']) ? $body['role'] : 'customer';
    $stmt->bind_param('ssssss', $body['name'], $body['email'], $passwordHash, $body['phone'], $role, $body['image']);
    $stmt->execute();
    json_out(['success' => true, 'id' => $stmt->insert_id]);
    exit;
}

// Login
if ($method === 'POST' && isset($body['action']) && $body['action'] === 'login') {
    $email = $body['email'];
    $password = $body['password'];
    $stmt = $mysqli->prepare('SELECT id, name, email, password, phone, role, image FROM users WHERE email=? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($user = $res->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            unset($user['password']);
            json_out(['success' => true, 'user' => $user]);
            exit;
        }
    }
    http_response_code(401);
    json_out(['error' => 'Invalid credentials']);
    exit;
}

// Update profile (PUT)
if ($method === 'PUT') {
    if (empty($body['id'])) { http_response_code(400); json_out(['error' => 'Missing id']); exit; }
    $stmt = $mysqli->prepare('UPDATE users SET name=?, phone=?, image=? WHERE id=?');
    $stmt->bind_param('sssi', $body['name'], $body['phone'], $body['image'], $body['id']);
    $stmt->execute();
    json_out(['success' => true]);
    exit;
}

// GET users list (admin)
if ($method === 'GET') {
    $res = $mysqli->query('SELECT id, name, email, phone, role, image FROM users');
    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    json_out($rows);
    exit;
}

http_response_code(405);
json_out(['error' => 'Method not allowed']);
?>