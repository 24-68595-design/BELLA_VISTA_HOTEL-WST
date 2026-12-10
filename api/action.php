<?php
// Staff only: approve a booking (with a final overlap check), or cancel it with a reason the guest can see.
require_once __DIR__ . '/db.php';
requireStaff();
$d = input();
$id = (int)($d['id'] ?? 0);
$action = $d['action'] ?? '';

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare('SELECT id, room_id, check_in, check_out, payment_option, status FROM bookings WHERE id = ? FOR UPDATE');
    $stmt->execute([$id]);
    $booking = $stmt->fetch();
    if (!$booking) {
        $pdo->rollBack();
        out(['ok' => false, 'error' => 'Booking not found.'], 404);
    }

    if ($action === 'approve') {
        lockRoom($pdo, (int)$booking['room_id']);
        // Final check: no other Approved booking may overlap these dates.
        $clash = $pdo->prepare(
            "SELECT COUNT(*) FROM bookings
             WHERE room_id = ? AND id <> ? AND status = 'Approved' AND check_in < ? AND check_out > ?"
        );
        $clash->execute([$booking['room_id'], $id, $booking['check_out'], $booking['check_in']]);
        if ((int)$clash->fetchColumn() > 0) {
            $pdo->rollBack();
            out(['ok' => false, 'error' => 'This room is already approved for those dates. Cancel the other booking first.'], 422);
        }
        $pdo->prepare(
            "UPDATE bookings
             SET status = 'Approved',
                 payment_paid_as = COALESCE(payment_paid_as, payment_option),
                 payment_date = COALESCE(payment_date, CURDATE())
             WHERE id = ?"
        )->execute([$id]);
    } elseif ($action === 'cancel') {
        $reason = trim($d['reason'] ?? '');
        if ($reason === '') {
            $pdo->rollBack();
            out(['ok' => false, 'error' => 'Please enter the reason for the cancellation.'], 422);
        }
        $days = (int)floor((strtotime($booking['check_in']) - strtotime(date('Y-m-d'))) / 86400);
        $refundable = $days >= 3 ? 1 : 0;
        $pdo->prepare("UPDATE bookings SET status = 'Cancelled', refundable = ?, cancel_reason = ? WHERE id = ?")
            ->execute([$refundable, $reason, $id]);
    } else {
        $pdo->rollBack();
        out(['ok' => false, 'error' => 'Unknown action.'], 400);
    }
    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    out(['ok' => false, 'error' => 'Something went wrong. Please try again.'], 500);
}
out(['ok' => true]);
