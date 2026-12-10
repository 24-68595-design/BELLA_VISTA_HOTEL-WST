<?php
// Database connection and shared helpers. XAMPP defaults: user "root", empty password.
session_start();
header('Content-Type: application/json; charset=utf-8');

$pdo = new PDO(
    'mysql:host=localhost;dbname=bellavista;charset=utf8mb4',
    'root',
    '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);

const DOWNPAYMENT_RATE = 0.30;
const VIP_DISCOUNT_RATE = 0.10;   // 10% off the room base for active VIP members
const VIP_DISCOUNT_LIMIT = 3;     // discounted stays per membership year

function out($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

function input() {
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : [];
}

// Pricing rules from the project specification.
function priceFor(array $room, int $guests, int $nights): array {
    $base = (float)$room['rate'] * $nights;
    $extra = 0;
    if ($room['type'] === 'std' && $guests > (int)$room['base_capacity']) {
        $extra = ($guests - (int)$room['base_capacity']) * 1000 * $nights; // ₱1,000 per extra guest per night
    }
    if ($room['type'] === 'hall' && $guests > (int)$room['base_capacity']) {
        $extra = ($guests - (int)$room['base_capacity']) * 500;            // ₱500 per extra guest, one day
    }
    return ['base' => $base, 'extra' => $extra, 'total' => $base + $extra];
}

// Locks the room row until the current transaction ends, so two guests cannot book it at the same moment.
function lockRoom(PDO $pdo, int $roomId): void {
    $stmt = $pdo->prepare('SELECT id FROM rooms WHERE id = ? FOR UPDATE');
    $stmt->execute([$roomId]);
}

// A room is held by any Pending or Approved booking that overlaps the dates. Same-day turnover is allowed
// (check-out 12 NN, check-in 2 PM on the same date). Only a cancelled booking frees the room.
function isRoomFree(PDO $pdo, int $roomId, string $in, string $out, int $ignoreBookingId = 0): bool {
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM bookings
         WHERE room_id = ? AND status <> 'Cancelled' AND id <> ?
           AND check_in < ? AND check_out > ?"
    );
    $stmt->execute([$roomId, $ignoreBookingId, $out, $in]);
    return (int)$stmt->fetchColumn() === 0;
}

// Active VIP: membership flag is on and the plan has not expired.
function activeVip(array $guest): bool {
    return (int)($guest['is_vip'] ?? 0) === 1
        && !empty($guest['vip_expires'])
        && $guest['vip_expires'] >= date('Y-m-d');
}

// Discounted stays this membership period (not cancelled).
function vipDiscountsUsed(PDO $pdo, int $guestId, string $since): int {
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM bookings
         WHERE guest_id = ? AND discount_amount > 0 AND status <> 'Cancelled' AND check_in >= ?"
    );
    $stmt->execute([$guestId, $since]);
    return (int)$stmt->fetchColumn();
}

// Staff must be signed in AND still active. A deactivated admin is signed out on their next request.
function requireStaff() {
    global $pdo;
    if (($_SESSION['role'] ?? '') !== 'admin') {
        out(['error' => 'Please sign in as staff.'], 401);
    }
    $stmt = $pdo->prepare('SELECT is_active FROM admins WHERE id = ?');
    $stmt->execute([$_SESSION['user_id'] ?? 0]);
    $row = $stmt->fetch();
    if (!$row || (int)$row['is_active'] !== 1) {
        $_SESSION = [];
        out(['error' => 'Your admin account is no longer active. Please contact the hotel.'], 401);
    }
}

function requireGuest() {
    if (($_SESSION['role'] ?? '') !== 'guest') {
        out(['error' => 'Please sign in to continue.'], 401);
    }
}
