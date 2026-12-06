<?php
session_start();
require 'db.php';

if (!isset($_POST['login'])) { header("Location: signin.php"); exit(); }

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare(
  "SELECT u.user_id, u.full_name, u.password_hash, u.is_active, r.role_name
   FROM users u JOIN roles r ON r.role_id = u.role_id WHERE u.email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row || !$row['is_active'] || !password_verify($password, $row['password_hash'])) {
    header("Location: signin.php?error=1");   // same message for wrong email or password
    exit();
}

session_regenerate_id(true);
$_SESSION['user_id']  = $row['user_id'];
$_SESSION['username'] = $row['full_name'];
$_SESSION['role']     = $row['role_name'];

if ($row['role_name'] === 'Restaurant Owner' || $row['role_name'] === 'Rider') {
    header("Location: staff_orders.php");
} else {
    header("Location: home.php");
}
exit();
