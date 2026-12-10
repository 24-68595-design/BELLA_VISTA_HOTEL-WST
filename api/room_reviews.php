<?php
// Signed-in guest: guest reviews. Shows only the nickname (or "Guest"), the percentage, and the comment.
// No stars, no real names, no room names.
require_once __DIR__ . '/db.php';
requireGuest();
$rows = $pdo->query(
    "SELECT COALESCE(nickname, 'Guest') AS display_name, percentage, comment, created_at
     FROM ratings ORDER BY created_at DESC"
)->fetchAll();
out(['reviews' => $rows]);
