<?php
// Staff only: every booking, the room list, and today's date.
require_once __DIR__ . '/db.php';
requireStaff();
$bookings = $pdo->query(
    'SELECT b.*, r.code AS room_code, r.type AS room_type FROM bookings b
     JOIN rooms r ON r.id = b.room_id ORDER BY b.created_at DESC'
)->fetchAll();
$rooms = $pdo->query('SELECT * FROM rooms ORDER BY id')->fetchAll();
out(['bookings' => $bookings, 'rooms' => $rooms, 'today' => date('Y-m-d'), 'user' => $_SESSION['name'] ?? 'Staff']);
