<?php
$title = "My Orders"; require 'auth.php'; requireRole(['Customer']); require 'db.php';
$uid = (int)$_SESSION['user_id'];

// cancel (only while Pending) / review (only Delivered, once)
if (isset($_POST['cancel'])) {
    $oid = (int)$_POST['order_id'];
    $s = $conn->prepare("UPDATE orders SET status='Cancelled' WHERE order_id=? AND user_id=? AND status='Pending'");
    $s->bind_param("ii", $oid, $uid); $s->execute();
    header("Location: orders.php"); exit();
}
if (isset($_POST['review'])) {
    $oid = (int)$_POST['order_id']; $rating = (int)$_POST['rating']; $comment = trim($_POST['comment'] ?? '');
    if ($rating >= 1 && $rating <= 5) {
        $s = $conn->prepare(
          "INSERT IGNORE INTO reviews (order_id, rating, comment)
           SELECT order_id, ?, ? FROM orders WHERE order_id=? AND user_id=? AND status='Delivered'");
        $s->bind_param("isii", $rating, $comment, $oid, $uid); $s->execute();
    }
    header("Location: orders.php"); exit();
}

include 'head.php';
$stmt = $conn->prepare(
  "SELECT o.order_id, o.status, o.placed_at, o.delivery_fee, r.name AS restaurant,
          a.address_line, p.method, p.status AS pay_status, rv.rating
   FROM orders o
   JOIN restaurants r ON r.restaurant_id = o.restaurant_id
   JOIN addresses a   ON a.address_id = o.address_id
   LEFT JOIN payments p ON p.order_id = o.order_id
   LEFT JOIN reviews rv ON rv.order_id = o.order_id
   WHERE o.user_id = ? ORDER BY o.order_id DESC");
$stmt->bind_param("i", $uid); $stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$is = $conn->prepare("SELECT m.name, oi.quantity, oi.unit_price FROM order_items oi JOIN menu_items m ON m.item_id=oi.item_id WHERE oi.order_id=?");
$badge = ['Pending'=>'secondary','Confirmed'=>'info','Preparing'=>'warning','Ready'=>'primary','Out for Delivery'=>'primary','Delivered'=>'success','Cancelled'=>'danger'];
?>
<div class="container py-5">
  <h1 class="mb-4">My <span class="text-danger">Orders</span></h1>
  <?php if (isset($_GET['placed'])): ?><div class="alert alert-success">Your order has been placed successfully!</div><?php endif; ?>
  <?php if (!$orders): ?><p class="text-muted">You have not placed any orders yet.</p><?php endif; ?>

  <?php foreach ($orders as $o):
    $is->bind_param("i", $o['order_id']); $is->execute();
    $lines = $is->get_result()->fetch_all(MYSQLI_ASSOC);
    $sum = 0; foreach ($lines as $l) $sum += $l['quantity'] * $l['unit_price'];
  ?>
  <div class="card custom-card mb-3 p-3">
    <div class="d-flex justify-content-between flex-wrap">
      <h5 class="mb-1">#<?php echo (int)$o['order_id']; ?> · <?php echo e($o['restaurant']); ?></h5>
      <span class="badge bg-<?php echo $badge[$o['status']]; ?> align-self-start"><?php echo e($o['status']); ?></span>
    </div>
    <small class="text-muted"><?php echo e($o['placed_at']); ?> · Deliver to: <?php echo e($o['address_line']); ?></small>
    <ul class="mt-2 mb-2">
      <?php foreach ($lines as $l): ?><li><?php echo (int)$l['quantity']; ?> × <?php echo e($l['name']); ?> — Rs <?php echo number_format($l['quantity']*$l['unit_price'],0); ?></li><?php endforeach; ?>
    </ul>
    <div class="fw-bold">Total: Rs <?php echo number_format($sum + $o['delivery_fee'],0); ?>
      <span class="text-muted fw-normal">(<?php echo e($o['method']); ?> · <?php echo e($o['pay_status']); ?>)</span></div>

    <?php if ($o['status'] === 'Pending'): ?>
      <form method="POST" class="mt-2"><input type="hidden" name="order_id" value="<?php echo (int)$o['order_id']; ?>">
        <button name="cancel" class="btn btn-sm btn-outline-danger">Cancel order</button></form>
    <?php elseif ($o['status'] === 'Delivered' && $o['rating'] === null): ?>
      <form method="POST" class="mt-2 d-flex gap-2 flex-wrap">
        <input type="hidden" name="order_id" value="<?php echo (int)$o['order_id']; ?>">
        <select name="rating" class="form-select form-select-sm w-auto">
          <?php for ($i=5;$i>=1;$i--) echo "<option value=\"$i\">$i ⭐</option>"; ?></select>
        <input name="comment" class="form-control form-control-sm w-auto" placeholder="Comment (optional)" maxlength="500">
        <button name="review" class="btn btn-sm btn-dark">Submit review</button>
      </form>
    <?php elseif ($o['rating'] !== null): ?>
      <small class="text-muted mt-2">Your rating: <?php echo (int)$o['rating']; ?> ⭐</small>
    <?php endif; ?>
  </div>
  <?php endforeach; ?>
</div>
<?php include 'foot.php'; ?>
