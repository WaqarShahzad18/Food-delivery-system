<?php
$title = "Your Cart"; require 'auth.php'; requireRole(['Customer']); require 'db.php'; require 'cart_helpers.php';
include 'head.php';

$cart_id = getCartId($conn, (int)$_SESSION['user_id']);
$stmt = $conn->prepare(
  "SELECT ci.cart_item_id, ci.quantity, m.name, m.price, m.image_url, r.name AS restaurant_name, r.restaurant_id
   FROM cart_items ci
   JOIN menu_items m  ON m.item_id = ci.item_id
   JOIN restaurants r ON r.restaurant_id = m.restaurant_id
   WHERE ci.cart_id = ? ORDER BY r.name, m.name");
$stmt->bind_param("i", $cart_id); $stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$total = 0; $restaurants = [];
foreach ($rows as $r) { $total += $r['price'] * $r['quantity']; $restaurants[$r['restaurant_id']] = 1; }
$delivery = 150 * count($restaurants);   // one delivery fee per restaurant order
?>
<div class="container py-5">
  <h1 class="mb-1">Your <span class="text-danger">Cart</span></h1>
  <p class="text-muted mb-4">Review your items before placing the order</p>

  <?php if ($rows): ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <?php foreach ($rows as $it): ?>
      <div class="card custom-card mb-3">
        <div class="row g-0 align-items-center">
          <div class="col-3">
            <img src="<?php echo e($it['image_url']); ?>" class="img-fluid rounded-start" style="height:100px; object-fit:cover; width:100%;">
          </div>
          <div class="col-6 p-3">
            <h5 class="mb-1"><?php echo e($it['name']); ?></h5>
            <small class="text-muted"><?php echo e($it['restaurant_name']); ?></small>
            <p class="mb-0 text-muted">Rs <?php echo number_format($it['price'],0); ?> each</p>
            <p class="mb-0 fw-bold text-danger">Subtotal: Rs <?php echo number_format($it['price'] * $it['quantity'],0); ?></p>
          </div>
          <div class="col-3 p-3 text-center">
            <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
              <a href="cart_action.php?action=decrease&id=<?php echo (int)$it['cart_item_id']; ?>" class="btn btn-outline-secondary btn-sm">−</a>
              <span class="fw-bold"><?php echo (int)$it['quantity']; ?></span>
              <a href="cart_action.php?action=increase&id=<?php echo (int)$it['cart_item_id']; ?>" class="btn btn-outline-secondary btn-sm">+</a>
            </div>
            <a href="cart_action.php?action=remove&id=<?php echo (int)$it['cart_item_id']; ?>" class="btn btn-sm btn-outline-danger w-100">Remove</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="col-lg-4">
      <div class="card custom-card p-4">
        <h4 class="mb-3">Order Summary</h4>
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">Items Total</span><span>Rs <?php echo number_format($total,0); ?></span></div>
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">Delivery Fee (<?php echo count($restaurants); ?> restaurant<?php echo count($restaurants)>1?'s':''; ?>)</span><span>Rs <?php echo number_format($delivery,0); ?></span></div>
        <hr>
        <div class="d-flex justify-content-between mb-4"><span class="fw-bold fs-5">Grand Total</span><span class="fw-bold fs-5 text-danger">Rs <?php echo number_format($total + $delivery,0); ?></span></div>
        <a href="checkout.php" class="btn btn-danger w-100 py-2 fw-bold">Proceed to Checkout</a>
        <a href="menu.php" class="btn btn-outline-secondary w-100 mt-2">Continue Shopping</a>
        <a href="cart_action.php?action=clear" class="btn btn-link text-danger text-center d-block mt-2 small">Clear entire cart</a>
      </div>
    </div>
  </div>
  <?php else: ?>
  <div class="text-center py-5">
    <div style="font-size:80px;">🛒</div>
    <h3 class="mt-3">Your cart is empty</h3>
    <p class="text-muted">Add some delicious items from our menu!</p>
    <a href="menu.php" class="btn btn-danger mt-2 px-4">Browse Menu</a>
  </div>
  <?php endif; ?>
</div>
<?php include 'foot.php'; ?>
