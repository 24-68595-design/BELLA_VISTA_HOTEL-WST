<?php
// Staff only: list every admin account and whether it is active.
require_once __DIR__ . '/db.php';
requireStaff();
$rows = $pdo->query('SELECT id, username, full_name, is_active FROM admins ORDER BY id')->fetchAll();
foreach ($rows as &$r) {
    $r['is_self'] = (int)$r['id'] === (int)$_SESSION['user_id'];
}
out(['admins' => $rows]);
