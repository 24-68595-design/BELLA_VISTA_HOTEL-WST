<?php
// ONE-TIME SETUP. Open this once in the browser, then DELETE this file.
require_once __DIR__ . '/db.php';
$username = 'admin';
$password = 'ChangeMe123'; // change this after the first sign-in

$stmt = $pdo->prepare('SELECT COUNT(*) FROM admins WHERE username = ?');
$stmt->execute([$username]);
if ((int)$stmt->fetchColumn() === 0) {
    $pdo->prepare('INSERT INTO admins (username, full_name, password_hash) VALUES (?, ?, ?)')
        ->execute([$username, 'Hotel Staff', password_hash($password, PASSWORD_DEFAULT)]);
    out(['ok' => true, 'message' => 'Admin account created. Now delete api/create_admin.php.']);
}
out(['ok' => true, 'message' => 'The admin account already exists. Delete api/create_admin.php.']);
