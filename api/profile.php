<?php
// Staff only: read or save the admin's own profile (name, email, phone). Stored in the admins table.
require_once __DIR__ . '/db.php';
requireStaff();
$uid = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->prepare('SELECT username, full_name, email, phone FROM admins WHERE id = ?');
    $stmt->execute([$uid]);
    out(['profile' => $stmt->fetch()]);
}

$d = input();
$name = trim($d['name'] ?? '');
$email = trim($d['email'] ?? '');
$phone = trim($d['phone'] ?? '');
$errors = [];
if ($name === '') $errors[] = 'Please enter your name.';
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
if ($errors) out(['ok' => false, 'errors' => $errors], 422);

$pdo->prepare('UPDATE admins SET full_name = ?, email = ?, phone = ? WHERE id = ?')
    ->execute([$name, $email !== '' ? $email : null, $phone !== '' ? $phone : null, $uid]);
$_SESSION['name'] = $name;
out(['ok' => true]);
