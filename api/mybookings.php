<?php
// Signed-in guest: only their own bookings.
require_once __DIR__ . '/db.php';
requireGuest();
$stmt = $pdo->prepare(
    'SELECT b.*, r.code AS room_code, r.type AS room_type FROM bookings b
     JOIN rooms r ON r.id = b.room_id WHERE b.guest_id = ? ORDER BY b.created_at DESC'
);
$stmt->execute([$_SESSION['user_id']]);
out(['bookings' => $stmt->fetchAll()]);
