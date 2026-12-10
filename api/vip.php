<?php
// Signed-in guest: join or renew VIP membership (Monthly or Yearly).
require_once __DIR__ . '/db.php';
requireGuest();
$d = input();
$plan = (($d['plan'] ?? 'yearly') === 'monthly') ? 'monthly' : 'yearly';
$contact = trim($d['contact'] ?? '');
$ref = trim($d['payment_ref'] ?? '');
$errors = [];

if ($contact === '') $errors[] = 'Please enter a contact number.';
if ($ref === '') $errors[] = 'Please enter the payment reference number.';
if ($errors) out(['ok' => false, 'errors' => $errors], 422);

$stmt = $pdo->prepare('SELECT * FROM guests WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$guest = $stmt->fetch();
if (!$guest) out(['ok' => false, 'error' => 'Please sign in again.'], 401);
if (activeVip($guest)) out(['ok' => false, 'error' => 'You already have an active VIP membership until ' . $guest['vip_expires'] . '.'], 422);

$expires = ($plan === 'monthly')
    ? date('Y-m-d', strtotime('+1 month'))
    : date('Y-m-d', strtotime('+1 year'));

$pdo->prepare(
    "UPDATE guests SET is_vip = 1, vip_plan = ?, vip_expires = ?, vip_contact = ?, vip_payment_ref = ?
     WHERE id = ?"
)->execute([$plan, $expires, $contact, $ref, $_SESSION['user_id']]);

out(['ok' => true, 'plan' => $plan, 'expires' => $expires]);