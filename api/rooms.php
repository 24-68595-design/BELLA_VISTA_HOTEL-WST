<?php
// Rooms for the guest site. Maintenance rooms are hidden; Deluxe & other rooms are accessible to guests.
require_once __DIR__ . '/db.php';
$rows = $pdo->query("SELECT * FROM rooms WHERE status <> 'Maintenance' ORDER BY id")->fetchAll();
out(['rooms' => $rows]);