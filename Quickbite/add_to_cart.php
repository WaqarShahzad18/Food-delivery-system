<?php
require 'auth.php'; require 'db.php'; require 'cart_helpers.php';
requireRole(['Customer']);

if (isset($_POST['addCart'])) {
    $item_id = (int)($_POST['item_id'] ?? 0);

    // item must exist, be available, and its restaurant must be open
    $stmt = $conn->prepare(
      "SELECT 1 FROM menu_items m JOIN restaurants r ON r.restaurant_id = m.restaurant_id
       WHERE m.item_id = ? AND m.is_available = 1 AND r.is_open = 1");
    $stmt->bind_param("i", $item_id); $stmt->execute();

    if ($stmt->get_result()->num_rows === 1) {
        $cart_id = getCartId($conn, (int)$_SESSION['user_id']);
        $stmt = $conn->prepare(
          "INSERT INTO cart_items (cart_id, item_id, quantity) VALUES (?, ?, 1)
           ON DUPLICATE KEY UPDATE quantity = quantity + 1");
        $stmt->bind_param("ii", $cart_id, $item_id); $stmt->execute();
    }
}
header("Location: cart.php");
exit();
