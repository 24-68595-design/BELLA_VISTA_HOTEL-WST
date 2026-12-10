<?php
// Staff only: VIP members with their contact, payment reference, and expiry date.
require_once __DIR__ . '/db.php';
requireStaff();
$vips = $pdo->query(
    "SELECT id, CONCAT(first_name, ' ', last_name) AS full_name, email, vip_contact, vip_payment_ref, vip_expires
     FROM guests WHERE is_vip = 1 ORDER BY last_name, first_name"
)->fetchAll();
out(['vips' => $vips]);
