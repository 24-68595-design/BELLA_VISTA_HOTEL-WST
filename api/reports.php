<?php
// Staff only: the numbers for the Reports tab. Everything is computed from the bookings, guests, and ratings tables.
require_once __DIR__ . '/db.php';
requireStaff();
$monthStart = date('Y-m-01');
$monthEnd = date('Y-m-t');
$daysInMonth = (int)date('t');

// Occupancy this month: booked nights per room, out of the days in the month.
$occupancy = $pdo->prepare(
    "SELECT r.code, COALESCE(SUM(GREATEST(0, DATEDIFF(LEAST(b.check_out, DATE_ADD(?, INTERVAL 1 DAY)), GREATEST(b.check_in, ?)))), 0) AS nights
     FROM rooms r
     LEFT JOIN bookings b ON b.room_id = r.id AND b.status = 'Approved'
       AND b.check_in <= ? AND b.check_out > ?
     GROUP BY r.id, r.code ORDER BY r.id"
);
$occupancy->execute([$monthEnd, $monthStart, $monthEnd, $monthStart]);
$occ = array_map(fn($r) => [
    'room' => $r['code'],
    'nights' => (int)$r['nights'],
    'rate_percent' => round((int)$r['nights'] / $daysInMonth * 100, 1),
], $occupancy->fetchAll());

// Revenue by room type (approved bookings).
$byType = $pdo->query(
    "SELECT r.type, COUNT(*) AS bookings, COALESCE(SUM(b.total), 0) AS revenue
     FROM bookings b JOIN rooms r ON r.id = b.room_id
     WHERE b.status = 'Approved' GROUP BY r.type ORDER BY revenue DESC"
)->fetchAll();

// Monthly revenue for the last 12 months.
$monthly = $pdo->query(
    "SELECT DATE_FORMAT(check_in, '%Y-%m') AS month, COALESCE(SUM(total), 0) AS revenue
     FROM bookings WHERE status = 'Approved' AND check_in >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
     GROUP BY month ORDER BY month"
)->fetchAll();

// Cancellations and whether they were refundable.
$cancel = $pdo->query(
    "SELECT COUNT(*) AS total,
            COALESCE(SUM(refundable = 1), 0) AS refundable,
            COALESCE(SUM(refundable = 0), 0) AS non_refundable
     FROM bookings WHERE status = 'Cancelled'"
)->fetch();

// Balance still to collect at check-in: approved bookings, minus what was paid up front.
$balance = $pdo->query(
    "SELECT COALESCE(SUM(CASE WHEN payment_paid_as = 'full' THEN 0 ELSE total - downpayment END), 0) AS outstanding
     FROM bookings WHERE status = 'Approved'"
)->fetchColumn();

// VIP membership: active members and the fees they paid.
$vip = $pdo->query(
    "SELECT COUNT(*) AS members FROM guests WHERE is_vip = 1 AND vip_expires >= CURDATE()"
)->fetchColumn();

// Average rating per room, and the overall average.
$ratings = $pdo->query(
    "SELECT room_code, COUNT(*) AS count, ROUND(AVG(percentage), 2) AS average
     FROM ratings GROUP BY room_code ORDER BY average DESC"
)->fetchAll();
$overall = $pdo->query('SELECT ROUND(AVG(percentage), 2) FROM ratings')->fetchColumn();

// Booking lead time: average days between booking and check-in.
$lead = $pdo->query(
    "SELECT ROUND(AVG(DATEDIFF(check_in, DATE(created_at))), 1) FROM bookings WHERE status <> 'Cancelled'"
)->fetchColumn();

out([
    'occupancy_this_month' => $occ,
    'revenue_by_type' => $byType,
    'monthly_revenue' => $monthly,
    'cancellations' => $cancel,
    'outstanding_balance' => (int)$balance,
    'vip_members' => (int)$vip,
    'ratings_by_room' => $ratings,
    'overall_rating' => $overall !== null ? (float)$overall : null,
    'average_lead_days' => $lead !== null ? (float)$lead : null,
]);
