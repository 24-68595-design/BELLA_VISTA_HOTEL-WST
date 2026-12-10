<?php
// Signed-in guest: rate the hotel. The rating is linked to one of the guest's approved stays that has not been rated yet.
// 12 items x max 5 stars = 60 points, so the percentage is out of 60.
// The guest may give a nickname (optional). Public views show only the comment and percentage.
require_once __DIR__ . '/db.php';
requireGuest();
$d = input();
$bid = (int)($d['booking_id'] ?? 0);
$scores = $d['scores'] ?? [];
$comment = trim($d['comment'] ?? '');
$nickname = mb_substr(trim($d['nickname'] ?? ''), 0, 40);

if ($bid === 0) {
    // Pick the guest's latest approved stay that has no rating yet.
    $pick = $pdo->prepare(
        "SELECT b.id FROM bookings b
         LEFT JOIN ratings r ON r.booking_id = b.id
         WHERE b.guest_id = ? AND b.status = 'Approved' AND r.id IS NULL
         ORDER BY b.check_out DESC LIMIT 1"
    );
    $pick->execute([$_SESSION['user_id']]);
    $bid = (int)($pick->fetchColumn() ?: 0);
    if ($bid === 0) out(['ok' => false, 'error' => 'You need an approved stay before you can rate the hotel.'], 422);
}

$stmt = $pdo->prepare('SELECT id, guest_id, room_id, status FROM bookings WHERE id = ?');
$stmt->execute([$bid]);
$b = $stmt->fetch();
if (!$b || (int)$b['guest_id'] !== (int)$_SESSION['user_id']) out(['ok' => false, 'error' => 'Booking not found.'], 404);
if ($b['status'] !== 'Approved') out(['ok' => false, 'error' => 'You can rate only after the booking is approved.'], 422);
if (!is_array($scores) || count($scores) !== 12) out(['ok' => false, 'error' => 'Please rate all 12 items.'], 422);

$clean = array_map(fn($v) => max(1, min(5, (int)$v)), $scores);
$total = array_sum($clean);
$pct = round(($total / 60) * 100, 2);

$r = $pdo->prepare('SELECT code FROM rooms WHERE id = ?');
$r->execute([$b['room_id']]);
$code = $r->fetchColumn() ?: '';

try {
    $pdo->prepare(
        'INSERT INTO ratings (booking_id, guest_id, room_code, scores, total_score, percentage, comment, nickname)
         VALUES (?,?,?,?,?,?,?,?)'
    )->execute([$bid, $_SESSION['user_id'], $code, implode(',', $clean), $total, $pct, $comment, $nickname !== '' ? $nickname : null]);
} catch (PDOException $e) {
    out(['ok' => false, 'error' => 'This stay has already been rated.'], 422);
}
out(['ok' => true, 'percentage' => $pct]);
