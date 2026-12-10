<?php
// Staff only: ratings ranked by percentage. Staff see the guest's nickname, or "Guest #id" if none was given.
// The real guest name is never sent to this list.
require_once __DIR__ . '/db.php';
requireStaff();
$rows = $pdo->query(
    "SELECT r.id, r.room_code, r.scores, r.total_score, r.percentage, r.comment, r.created_at,
            COALESCE(r.nickname, CONCAT('Guest #', r.id)) AS display_name
     FROM ratings r
     ORDER BY r.percentage DESC, r.created_at DESC"
)->fetchAll();
out(['ratings' => $rows]);
