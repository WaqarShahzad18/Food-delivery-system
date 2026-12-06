<?php
require 'auth.php'; require 'db.php'; require 'cart_helpers.php';
requireRole(['Customer']);

$cart_id = getCartId($conn, (int)$_SESSION['user_id']);
$action  = $_GET['action'] ?? '';
$ci      = (int)($_GET['id'] ?? 0);      // cart_item_id (only items of MY cart can be touched)

switch ($action) {
  case 'increase':
    $s = $conn->prepare("UPDATE cart_items SET quantity = quantity + 1 WHERE cart_item_id = ? AND cart_id = ?");
    $s->bind_param("ii", $ci, $cart_id); $s->execute(); break;
  case 'decrease':
    $s = $conn->prepare("UPDATE cart_items SET quantity = quantity - 1 WHERE cart_item_id = ? AND cart_id = ? AND quantity > 1");
    $s->bind_param("ii", $ci, $cart_id); $s->execute();
    if ($s->affected_rows === 0) {   // quantity was 1 -> remove the line
        $s = $conn->prepare("DELETE FROM cart_items WHERE cart_item_id = ? AND cart_id = ?");
        $s->bind_param("ii", $ci, $cart_id); $s->execute();
    }
    break;
  case 'remove':
    $s = $conn->prepare("DELETE FROM cart_items WHERE cart_item_id = ? AND cart_id = ?");
    $s->bind_param("ii", $ci, $cart_id); $s->execute(); break;
  case 'clear':
    $s = $conn->prepare("DELETE FROM cart_items WHERE cart_id = ?");
    $s->bind_param("i", $cart_id); $s->execute(); break;
}
header("Location: cart.php");
exit();
