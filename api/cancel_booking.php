<?php
// Signed-in guest: cancel their own booking. The 3-day rule decides if it is refundable.
require_once __DIR__ . '/db.php';
requireGuest();
$d = input();
$id = (int)($d['id'] ?? 0);

$stmt = $pdo->prepare('SELECT id, guest_id, check_in, status FROM bookings WHERE id = ?');
$stmt->execute([$id]);
$booking = $stmt->fetch();
if (!$booking || (int)$booking['guest_id'] !== (int)$_SESSION['user_id']) {
    out(['ok' => false, 'error' => 'Reservation not found.'], 404);
}
if ($booking['status'] === 'Cancelled') {
    out(['ok' => false, 'error' => 'This reservation is already cancelled.'], 422);
}
$days = (int)floor((strtotime($booking['check_in']) - strtotime(date('Y-m-d'))) / 86400);
$refundable = $days >= 3 ? 1 : 0;
$reason = $refundable ? 'Cancelled by the guest.' : 'Cancelled by the guest less than 3 days before check-in, so it is non-refundable.';

$pdo->prepare("UPDATE bookings SET status = 'Cancelled', refundable = ?, cancel_reason = ? WHERE id = ? AND guest_id = ?")
    ->execute([$refundable, $reason, $id, $_SESSION['user_id']]);
out(['ok' => true, 'refundable' => (bool)$refundable, 'reason' => $reason]);
