<?php
// Guest booking.
// - Cash -> Pending (waits for admin approval)
// - GCash + downpayment -> Pending (waits for admin to check the reference and screenshot)
// - GCash + full payment -> Approved straight away
// The room row is locked during the check and the insert, so two guests cannot book the same room at once.
require_once __DIR__ . '/db.php';
requireGuest();
$d = input();
$errors = [];

$gst = $pdo->prepare('SELECT * FROM guests WHERE id = ?');
$gst->execute([$_SESSION['user_id']]);
$guest = $gst->fetch();
if (!$guest) out(['ok' => false, 'errors' => ['Please sign in again.']], 401);

$name = trim($d['gname'] ?? '');
$contact = trim($d['gcontact'] ?? '');
$email = trim($d['gemail'] ?? '');
$roomId = (int)($d['room_id'] ?? 0);
$pax = max(1, (int)($d['pax'] ?? 1));
$paymentOption = (($d['payment_option'] ?? '') === 'full') ? 'full' : 'downpayment';
$paymentMethod = (($d['payment_method'] ?? '') === 'gcash') ? 'gcash' : 'cash';
$paymentRef = trim($d['payment_ref'] ?? '');
$proofData = $d['payment_proof'] ?? '';
$today = new DateTime('today');
$in = DateTime::createFromFormat('Y-m-d', $d['cin'] ?? '');

$stmt = $pdo->prepare('SELECT * FROM rooms WHERE id = ?');
$stmt->execute([$roomId]);
$room = $stmt->fetch();

if ($name === '') $errors[] = 'Please enter your full name.';
if ($contact === '') $errors[] = 'Please enter a contact number.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
if (!$room) $errors[] = 'Please choose a room or facility.';
if ($room && $room['status'] === 'Maintenance') $errors[] = $room['code'] . ' is currently under maintenance.';
if ($room && $room['status'] === 'Occupied') $errors[] = $room['code'] . ' is currently marked as occupied.';
if ($room && (int)$room['vip_only'] === 1 && !activeVip($guest)) $errors[] = $room['code'] . ' is available to active VIP members only.';
if (empty($d['agree'])) $errors[] = 'Please read and agree to the Terms and Conditions.';
if (!$in) $errors[] = 'Please choose a check-in date.';
elseif ($in < $today) $errors[] = 'The check-in date cannot be in the past.';

$proofFile = null;
if ($paymentMethod === 'gcash') {
    if ($paymentRef === '') $errors[] = 'Please enter the GCash reference number.';
    if (!preg_match('#^data:image/(png|jpeg);base64,(.+)$#', $proofData, $m)) {
        $errors[] = 'Please upload the payment screenshot (PNG or JPG).';
    } else {
        $bytes = base64_decode($m[2], true);
        if ($bytes === false) $errors[] = 'The screenshot could not be read. Please upload it again.';
        elseif (strlen($bytes) > 5 * 1024 * 1024) $errors[] = 'The screenshot must be under 5 MB.';
        else $proofFile = ['ext' => $m[1] === 'png' ? 'png' : 'jpg', 'bytes' => $bytes];
    }
}

if (!$errors) {
    $isHall = $room['type'] === 'hall';
    $out = $isHall ? (clone $in)->modify('+1 day') : DateTime::createFromFormat('Y-m-d', $d['cout'] ?? '');
    if (!$out) {
        $errors[] = 'Please choose a check-out date.';
    } elseif ($out <= $in) {
        $errors[] = 'Check-out must be after check-in.';
    }
    if ($pax > (int)$room['max_capacity']) {
        $errors[] = $room['code'] . ' allows a maximum of ' . $room['max_capacity'] . ' guests.';
    }

    if (!$errors) {
        $nights = $isHall ? 1 : (int)$in->diff($out)->days;
        $p = priceFor($room, $pax, $nights);

        // VIP discount: 10% off the room base, up to 3 stays per membership period.
        $discount = 0;
        if (activeVip($guest)) {
            $since = !empty($guest['vip_expires'])
                ? date('Y-m-d', strtotime($guest['vip_expires'] . ' -1 year'))
                : date('Y-m-d', strtotime('-1 year'));
            if (vipDiscountsUsed($pdo, (int)$guest['id'], $since) < VIP_DISCOUNT_LIMIT) {
                $discount = (int)round($p['base'] * VIP_DISCOUNT_RATE);
            }
        }
        $total = max(0, (int)round($p['total'] - $discount));
        $dp = (int)round($total * DOWNPAYMENT_RATE);
        $reference = 'BV-' . strtoupper(bin2hex(random_bytes(3)));

        $proofName = null;
        if ($proofFile) {
            $dir = __DIR__ . '/../uploads';
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $proofName = $reference . '.' . $proofFile['ext'];
            if (file_put_contents($dir . '/' . $proofName, $proofFile['bytes']) === false) {
                out(['ok' => false, 'errors' => ['The screenshot could not be saved. Check the uploads folder permission.']], 500);
            }
        }

        $approveNow = ($paymentMethod === 'gcash' && $paymentOption === 'full');
        $status = $approveNow ? 'Approved' : 'Pending';

        $pdo->beginTransaction();
        try {
            lockRoom($pdo, (int)$room['id']);
            if (!isRoomFree($pdo, (int)$room['id'], $in->format('Y-m-d'), $out->format('Y-m-d'))) {
                $pdo->rollBack();
                out(['ok' => false, 'errors' => [$room['code'] . ' is already booked for those dates. Please choose other dates or another room.']], 422);
            }
            $pdo->prepare(
                'INSERT INTO bookings (reference, guest_id, room_id, guest_name, contact, email, check_in, check_out,
                    guests, base_amount, extra_amount, discount_amount, total, downpayment, status, payment_option,
                    payment_method, payment_ref, payment_proof, payment_paid_as, payment_date)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
            )->execute([
                $reference, $guest['id'], $room['id'], $name, $contact, $email,
                $in->format('Y-m-d'), $out->format('Y-m-d'), $pax,
                $p['base'], $p['extra'], $discount, $total, $dp, $status, $paymentOption,
                $paymentMethod, $paymentMethod === 'gcash' ? $paymentRef : null, $proofName,
                $approveNow ? 'full' : null, $approveNow ? $today->format('Y-m-d') : null,
            ]);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            out(['ok' => false, 'errors' => ['Something went wrong while saving your booking. Please try again.']], 500);
        }

        out(['ok' => true, 'reference' => $reference, 'total' => $total, 'downpayment' => $dp,
             'discount' => $discount, 'status' => $status]);
    }
}
out(['ok' => false, 'errors' => $errors], 422);
