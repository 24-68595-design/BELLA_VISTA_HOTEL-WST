<?php
// Signed-in guest: end their VIP membership now.
require_once __DIR__ . '/db.php';
requireGuest();
$pdo->prepare('UPDATE guests SET is_vip = 0 WHERE id = ?')->execute([$_SESSION['user_id']]);
out(['ok' => true]);
