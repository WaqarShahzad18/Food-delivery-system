<?php
// Sign-up handler (prepared statements, role based)
require 'db.php';
session_start();

if (!isset($_POST['postData'])) { header("Location: UserAuthentication.php"); exit(); }

$name  = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone_no'] ?? '');
$pass  = $_POST['password'] ?? '';
$role  = $_POST['role'] ?? 'Customer';
$rname = trim($_POST['restaurant_name'] ?? '');

$allowed = ['Customer', 'Restaurant Owner', 'Rider'];   // Admin can never self-register
$back = "Customer_signup.php?role=" . urlencode($role);

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[0-9+\- ]{7,20}$/', $phone)
    || strlen($pass) < 8 || !in_array($role, $allowed, true)
    || ($role === 'Restaurant Owner' && $rname === '')) {
    header("Location: $back&error=invalid"); exit();
}

try {
    $conn->begin_transaction();

    $stmt = $conn->prepare("SELECT role_id FROM roles WHERE role_name = ?");
    $stmt->bind_param("s", $role);
    $stmt->execute();
    $role_id = $stmt->get_result()->fetch_assoc()['role_id'];

    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (role_id, full_name, email, phone, password_hash) VALUES (?,?,?,?,?)");
    $stmt->bind_param("issss", $role_id, $name, $email, $phone, $hash);
    $stmt->execute();
    $user_id = $conn->insert_id;

    if ($role === 'Restaurant Owner') {
        $stmt = $conn->prepare("INSERT INTO restaurants (owner_id, name) VALUES (?, ?)");
        $stmt->bind_param("is", $user_id, $rname);
        $stmt->execute();
    }
    $conn->commit();
    header("Location: signin.php?registered=1"); exit();

} catch (mysqli_sql_exception $ex) {
    $conn->rollback();
    // 1062 = duplicate email / phone / restaurant name
    header("Location: $back&error=" . ($ex->getCode() == 1062 ? "duplicate" : "invalid")); exit();
}
