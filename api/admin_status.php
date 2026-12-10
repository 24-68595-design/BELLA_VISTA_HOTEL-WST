<?php
// Staff only: deactivate or reactivate an admin account.
// Nobody can deactivate their own account, and at least one active admin must always remain.
require_once __DIR__ . '/db.php';
requireStaff();
$d = input();
$id = (int)($d['id'] ?? 0);
$action = $d['action'] ?? '';

$stmt = $pdo->prepare('SELECT id, is_active FROM admins WHERE id = ?');
$stmt->execute([$id]);
$target = $stmt->fetch();
if (!$target) out(['ok' => false, 'error' => 'Admin account not found.'], 404);

if ($action === 'deactivate') {
    if ($id === (int)$_SESSION['user_id']) out(['ok' => false, 'error' => 'You cannot deactivate your own account.'], 422);
    $activeCount = (int)$pdo->query('SELECT COUNT(*) FROM admins WHERE is_active = 1')->fetchColumn();
    if ((int)$target['is_active'] === 1 && $activeCount <= 1) {
        out(['ok' => false, 'error' => 'At least one active admin must remain.'], 422);
    }
    $pdo->prepare('UPDATE admins SET is_active = 0 WHERE id = ?')->execute([$id]);
} elseif ($action === 'reactivate') {
    $pdo->prepare('UPDATE admins SET is_active = 1 WHERE id = ?')->execute([$id]);
} else {
    out(['ok' => false, 'error' => 'Unknown action.'], 400);
}
out(['ok' => true]);
