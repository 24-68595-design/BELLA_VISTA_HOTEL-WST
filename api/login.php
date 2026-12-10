<?php
// Sign in as a guest (email, from the guests table) or as staff (username, from the admins table).
require_once __DIR__ . '/db.php';
$d = input();
$type = $d['type'] ?? 'guest';
$password = $d['password'] ?? '';

if ($type === 'staff') {
    $stmt = $pdo->prepare('SELECT id, username, full_name, password_hash, is_active FROM admins WHERE username = ?');
    $stmt->execute([trim($d['username'] ?? '')]);
    $u = $stmt->fetch();
    if ($u && password_verify($password, $u['password_hash'])) {
        if ((int)$u['is_active'] !== 1) {
            out(['ok' => false, 'error' => 'This admin account is no longer active. Please contact the hotel.'], 401);
        }
        session_regenerate_id(true);
        $_SESSION['role'] = 'admin';
        $_SESSION['user_id'] = (int)$u['id'];
        $_SESSION['name'] = $u['full_name'] ?: $u['username'];
        out(['ok' => true]);
    }
} else {
    $stmt = $pdo->prepare('SELECT id, first_name, last_name, password_hash FROM guests WHERE email = ?');
    $stmt->execute([strtolower(trim($d['email'] ?? ''))]);
    $u = $stmt->fetch();
    if ($u && password_verify($password, $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['role'] = 'guest';
        $_SESSION['user_id'] = (int)$u['id'];
        $_SESSION['name'] = trim($u['first_name'] . ' ' . $u['last_name']);
        out(['ok' => true]);
    }
}
out(['ok' => false, 'error' => 'Incorrect details. Please try again.'], 401);
