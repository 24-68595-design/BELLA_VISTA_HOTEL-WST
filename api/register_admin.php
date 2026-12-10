<?php
// Create a staff/administrator account, with the staff access code. Stored in the admins table.
require_once __DIR__ . '/db.php';
$d = input();
$fullName = trim($d['full_name'] ?? '');
$username = trim($d['username'] ?? '');
$password = $d['password'] ?? '';
$accessCode = (string)($d['access_code'] ?? '');
$errors = [];

// Change this code before the presentation.
const STAFF_ACCESS_CODE = 'BELLAVISTA-STAFF-2026';

if ($fullName === '') $errors[] = 'Please enter your full name.';
if (strlen($username) < 3) $errors[] = 'Username must be at least 3 characters.';
if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
if (!hash_equals(STAFF_ACCESS_CODE, $accessCode)) $errors[] = 'Invalid staff authorization code.';
if ($errors) out(['ok' => false, 'errors' => $errors], 422);

$stmt = $pdo->prepare('SELECT id FROM admins WHERE username = ?');
$stmt->execute([$username]);
if ($stmt->fetch()) out(['ok' => false, 'errors' => ['That staff username is already taken.']], 422);

$pdo->prepare('INSERT INTO admins (username, full_name, password_hash) VALUES (?, ?, ?)')
    ->execute([$username, $fullName, password_hash($password, PASSWORD_DEFAULT)]);

session_regenerate_id(true);
$_SESSION['role'] = 'admin';
$_SESSION['user_id'] = (int)$pdo->lastInsertId();
$_SESSION['name'] = $fullName;
out(['ok' => true]);
