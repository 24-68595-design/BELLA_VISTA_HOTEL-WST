<?php
// New guest account: separate first, middle, and last name, plus contact number.
require_once __DIR__ . '/db.php';
$d = input();
$first = trim($d['first_name'] ?? '');
$middle = trim($d['middle_name'] ?? '');
$last = trim($d['last_name'] ?? '');
$contact = trim($d['contact'] ?? '');
$email = strtolower(trim($d['email'] ?? ''));
$password = $d['password'] ?? '';
$errors = [];
if ($first === '') $errors[] = 'Please enter your first name.';
if ($last === '') $errors[] = 'Please enter your last name.';
if ($contact === '') $errors[] = 'Please enter a contact number.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
if ($errors) out(['ok' => false, 'errors' => $errors], 422);

$stmt = $pdo->prepare('SELECT id FROM guests WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) out(['ok' => false, 'errors' => ['That email already has an account. Please sign in.']], 422);

$pdo->prepare(
    'INSERT INTO guests (email, first_name, middle_name, last_name, contact, password_hash)
     VALUES (?, ?, ?, ?, ?, ?)'
)->execute([$email, $first, $middle !== '' ? $middle : null, $last, $contact, password_hash($password, PASSWORD_DEFAULT)]);

session_regenerate_id(true);
$_SESSION['role'] = 'guest';
$_SESSION['user_id'] = (int)$pdo->lastInsertId();
$_SESSION['name'] = trim($first . ' ' . $last);
out(['ok' => true]);
