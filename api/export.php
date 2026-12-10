<?php
// Staff only: download a report as CSV. Use ?type=bookings, payments, ratings, or cancellations.
// The header row is always written, even when there are no records yet, so the file is never blank.
require_once __DIR__ . '/db.php';
requireStaff();
$type = $_GET['type'] ?? 'bookings';

$reports = [
    'bookings' => [
        'sql' => "SELECT b.reference, b.guest_name, r.code AS room, b.check_in, b.check_out, b.guests,
                         b.total, b.discount_amount, b.downpayment, b.status, b.payment_option, b.payment_method
                  FROM bookings b JOIN rooms r ON r.id = b.room_id ORDER BY b.check_in",
        'cols' => ['reference', 'guest_name', 'room', 'check_in', 'check_out', 'guests', 'total', 'discount_amount', 'downpayment', 'status', 'payment_option', 'payment_method'],
    ],
    'payments' => [
        'sql' => "SELECT b.reference, b.guest_name, r.code AS room, b.total, b.downpayment,
                         b.payment_paid_as, b.payment_date, b.payment_method, b.payment_ref
                  FROM bookings b JOIN rooms r ON r.id = b.room_id WHERE b.status = 'Approved' ORDER BY b.payment_date",
        'cols' => ['reference', 'guest_name', 'room', 'total', 'downpayment', 'payment_paid_as', 'payment_date', 'payment_method', 'payment_ref'],
    ],
    'cancellations' => [
        'sql' => "SELECT b.reference, b.guest_name, r.code AS room, b.check_in, b.refundable, b.cancel_reason
                  FROM bookings b JOIN rooms r ON r.id = b.room_id WHERE b.status = 'Cancelled' ORDER BY b.check_in",
        'cols' => ['reference', 'guest_name', 'room', 'check_in', 'refundable', 'cancel_reason'],
    ],
    'ratings' => [
        'sql' => "SELECT r.room_code, r.percentage, r.total_score, COALESCE(r.nickname, CONCAT('Guest #', r.id)) AS display_name,
                         r.comment, r.created_at
                  FROM ratings r ORDER BY r.percentage DESC",
        'cols' => ['room_code', 'percentage', 'total_score', 'display_name', 'comment', 'created_at'],
    ],
];
if (!isset($reports[$type])) out(['ok' => false, 'error' => 'Unknown report type.'], 400);

$rows = $pdo->query($reports[$type]['sql'])->fetchAll();
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="bellavista-' . $type . '-' . date('Y-m-d') . '.csv"');
echo "\xEF\xBB\xBF"; // UTF-8 byte order mark, so Excel shows peso signs and names correctly
$fh = fopen('php://output', 'w');
fputcsv($fh, $reports[$type]['cols']);
foreach ($rows as $row) {
    fputcsv($fh, array_map(fn($c) => $row[$c] ?? '', $reports[$type]['cols']));
}
fclose($fh);
exit;