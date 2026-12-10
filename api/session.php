<?php
// Tells the page who is signed in, so it shows the right screen and fills in the booking form.
// Guests get first and last name separately, so the booking form can fill both boxes.
require_once __DIR__ . '/db.php';
if (empty($_SESSION['role'])) out(['user' => null]);

if ($_SESSION['role'] === 'admin') {
    $stmt = $pdo->prepare('SELECT username, full_name, email, phone, is_active FROM admins WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $a = $stmt->fetch();
    if (!$a || (int)$a['is_active'] !== 1) { $_SESSION = []; out(['user' => null]); }
    out(['user' => [
        'role' => 'admin',
        'name' => $a['full_name'] ?: $a['username'],
        'email' => $a['email'] ?? '',
        'contact' => $a['phone'] ?? '',
        'is_vip' => false,
    ]]);
}

$stmt = $pdo->prepare('SELECT first_name, last_name, email, contact, is_vip, vip_expires FROM guests WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$g = $stmt->fetch();
if (!$g) { $_SESSION = []; out(['user' => null]); }
out(['user' => [
    'role' => 'guest',
    'name' => trim($g['first_name'] . ' ' . $g['last_name']),
    'first_name' => $g['first_name'],
    'last_name' => $g['last_name'],
    'email' => $g['email'],
    'contact' => $g['contact'],
    'is_vip' => activeVip($g),
]]);