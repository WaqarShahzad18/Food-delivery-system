<?php
// Returns the cart_id of a customer, creating the cart on first use.
function getCartId(mysqli $conn, int $user_id): int {
    $stmt = $conn->prepare("SELECT cart_id FROM carts WHERE user_id = ?");
    $stmt->bind_param("i", $user_id); $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row) return (int)$row['cart_id'];
    $stmt = $conn->prepare("INSERT INTO carts (user_id) VALUES (?)");
    $stmt->bind_param("i", $user_id); $stmt->execute();
    return (int)$conn->insert_id;
}
