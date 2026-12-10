<?php
// Staff only: list rooms, and edit a room's price, status (Available, Maintenance, Occupied), or VIP-only setting.
require_once __DIR__ . '/db.php';
requireStaff();
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    out(['rooms' => $pdo->query('SELECT * FROM rooms ORDER BY id')->fetchAll()]);
}
$d = input();
$id = (int)($d['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM rooms WHERE id = ?');
$stmt->execute([$id]);
if (!$stmt->fetch()) out(['ok' => false, 'error' => 'Room not found.'], 404);

$sets = [];
$vals = [];
if (isset($d['rate'])) {
    $rate = (int)$d['rate'];
    if ($rate < 0) out(['ok' => false, 'error' => 'The price cannot be negative.'], 422);
    $sets[] = 'rate = ?'; $vals[] = $rate;
}
if (isset($d['status'])) {
    if (!in_array($d['status'], ['Available', 'Maintenance', 'Occupied'], true)) {
        out(['ok' => false, 'error' => 'Unknown room status.'], 422);
    }
    $sets[] = 'status = ?'; $vals[] = $d['status'];
}
if (isset($d['vip_only'])) {
    $sets[] = 'vip_only = ?'; $vals[] = $d['vip_only'] ? 1 : 0;
}
if (!$sets) out(['ok' => false, 'error' => 'Nothing to update.'], 422);

$vals[] = $id;
$pdo->prepare('UPDATE rooms SET ' . implode(', ', $sets) . ' WHERE id = ?')->execute($vals);
out(['ok' => true]);
