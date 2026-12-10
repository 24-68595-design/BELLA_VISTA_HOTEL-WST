<?php
require_once __DIR__ . '/db.php';
$stmt = $pdo->prepare('SELECT * FROM rooms WHERE id = ?');
$stmt->execute([(int)($_GET['room_id'] ?? 0)]);
$room = $stmt->fetch();
$in = DateTime::createFromFormat('Y-m-d', $_GET['cin'] ?? '');
$out = DateTime::createFromFormat('Y-m-d', $_GET['cout'] ?? '');
if (!$room || !$in) out(['free' => false, 'error' => 'Invalid request'], 400);
if ($room['status'] === 'Maintenance') out(['free' => false, 'error' => $room['code'] . ' is under maintenance.']);
if ($room['type'] === 'hall') $out = (clone $in)->modify('+1 day');
if (!$out || $out <= $in) out(['free' => false, 'error' => 'Invalid dates'], 400);
out(['free' => isRoomFree($pdo, (int)$room['id'], $in->format('Y-m-d'), $out->format('Y-m-d'))]);
