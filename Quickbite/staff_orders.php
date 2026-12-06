<?php
// Dashboard for Restaurant Owners (prepare orders) and Riders (deliver orders)
$title = "Dashboard"; require 'auth.php'; requireRole(['Restaurant Owner', 'Rider']); require 'db.php';
$uid = (int)$_SESSION['user_id'];
$isOwner = isRole('Restaurant Owner');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oid = (int)($_POST['order_id'] ?? 0);
    $do  = $_POST['do'] ?? '';

    if ($isOwner) {
        // allowed owner transitions: from -> to
        $flow = ['confirm'=>['Pending','Confirmed'], 'prepare'=>['Confirmed','Preparing'], 'ready'=>['Preparing','Ready'], 'cancel'=>['Pending','Cancelled']];
        if (isset($flow[$do])) {
            [$from, $to] = $flow[$do];
            $s = $conn->prepare("UPDATE orders o JOIN restaurants r ON r.restaurant_id=o.restaurant_id
                                 SET o.status=? WHERE o.order_id=? AND o.status=? AND r.owner_id=?");
            $s->bind_param("sisi", $to, $oid, $from, $uid); $s->execute();
        }
        if ($do === 'toggle_open') {
            $conn->query("UPDATE restaurants SET is_open = 1 - is_open WHERE owner_id = $uid");
        }
        if ($do === 'toggle_item') {
            $iid = (int)$_POST['item_id'];
            $s = $conn->prepare("UPDATE menu_items m JOIN restaurants r ON r.restaurant_id=m.restaurant_id
                                 SET m.is_available = 1 - m.is_available WHERE m.item_id=? AND r.owner_id=?");
            $s->bind_param("ii", $iid, $uid); $s->execute();
        }
    } else {
        if ($do === 'accept') {     // atomic: only one rider can take a Ready order
            $s = $conn->prepare("UPDATE orders SET rider_id=?, status='Out for Delivery' WHERE order_id=? AND status='Ready' AND rider_id IS NULL");
            $s->bind_param("ii", $uid, $oid); $s->execute();
        } elseif ($do === 'deliver') {
            $conn->begin_transaction();
            $s = $conn->prepare("UPDATE orders SET status='Delivered', delivered_at=NOW() WHERE order_id=? AND rider_id=? AND status='Out for Delivery'");
            $s->bind_param("ii", $oid, $uid); $s->execute();
            if ($s->affected_rows === 1) {
                $s = $conn->prepare("UPDATE payments SET status='Paid', paid_at=NOW() WHERE order_id=? AND method='Cash on Delivery'");
                $s->bind_param("i", $oid); $s->execute();
            }
            $conn->commit();
        }
    }
    header("Location: staff_orders.php"); exit();
}

include 'head.php';
if ($isOwner) {
    $stmt = $conn->prepare(
      "SELECT o.order_id, o.status, o.placed_at, u.full_name AS customer, u.phone, a.address_line
       FROM orders o JOIN restaurants r ON r.restaurant_id=o.restaurant_id
       JOIN users u ON u.user_id=o.user_id JOIN addresses a ON a.address_id=o.address_id
       WHERE r.owner_id=? ORDER BY o.order_id DESC");
    $stmt->bind_param("i", $uid);
} else {
    $stmt = $conn->prepare(
      "SELECT o.order_id, o.status, o.placed_at, r.name AS restaurant, u.full_name AS customer, u.phone, a.address_line
       FROM orders o JOIN restaurants r ON r.restaurant_id=o.restaurant_id
       JOIN users u ON u.user_id=o.user_id JOIN addresses a ON a.address_id=o.address_id
       WHERE (o.status='Ready' AND o.rider_id IS NULL) OR o.rider_id=? ORDER BY o.order_id DESC");
    $stmt->bind_param("i", $uid);
}
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$is = $conn->prepare("SELECT m.name, oi.quantity FROM order_items oi JOIN menu_items m ON m.item_id=oi.item_id WHERE oi.order_id=?");

function actionBtn($label, $do, $oid, $cls = 'btn-dark') {
    return '<form method="POST" class="d-inline"><input type="hidden" name="order_id" value="'.(int)$oid.'">'
         . '<button name="do" value="'.$do.'" class="btn btn-sm '.$cls.' me-1">'.$label.'</button></form>';
}
?>
<div class="container py-5">
  <h1 class="mb-4"><?php echo $isOwner ? 'Restaurant' : 'Rider'; ?> <span class="text-danger">Dashboard</span></h1>

  <?php if ($isOwner): ?>
    <form method="POST" class="mb-4"><button name="do" value="toggle_open" class="btn btn-outline-dark btn-sm">Open / Close my restaurant</button></form>
  <?php endif; ?>

  <?php if (!$orders): ?><p class="text-muted">No orders to show.</p><?php endif; ?>
  <?php foreach ($orders as $o):
    $is->bind_param("i", $o['order_id']); $is->execute();
    $lines = $is->get_result()->fetch_all(MYSQLI_ASSOC); ?>
  <div class="card custom-card mb-3 p-3">
    <div class="d-flex justify-content-between">
      <h5>#<?php echo (int)$o['order_id']; ?><?php echo !$isOwner ? ' · '.e($o['restaurant']) : ''; ?></h5>
      <span class="badge bg-dark align-self-start"><?php echo e($o['status']); ?></span>
    </div>
    <small class="text-muted"><?php echo e($o['placed_at']); ?> · <?php echo e($o['customer']); ?> (<?php echo e($o['phone']); ?>) · <?php echo e($o['address_line']); ?></small>
    <ul class="mt-2 mb-2"><?php foreach ($lines as $l) echo '<li>'.(int)$l['quantity'].' × '.e($l['name']).'</li>'; ?></ul>
    <div>
      <?php
      if ($isOwner) {
          if ($o['status']==='Pending')   echo actionBtn('Confirm','confirm',$o['order_id']), actionBtn('Cancel','cancel',$o['order_id'],'btn-outline-danger');
          if ($o['status']==='Confirmed') echo actionBtn('Start preparing','prepare',$o['order_id']);
          if ($o['status']==='Preparing') echo actionBtn('Mark ready for pickup','ready',$o['order_id'],'btn-success');
      } else {
          if ($o['status']==='Ready')            echo actionBtn('Accept delivery','accept',$o['order_id'],'btn-primary');
          if ($o['status']==='Out for Delivery') echo actionBtn('Mark delivered','deliver',$o['order_id'],'btn-success');
      }
      ?>
    </div>
  </div>
  <?php endforeach; ?>

  <?php if ($isOwner):
    $s = $conn->prepare("SELECT m.item_id, m.name, m.price, m.is_available FROM menu_items m JOIN restaurants r ON r.restaurant_id=m.restaurant_id WHERE r.owner_id=? ORDER BY m.name");
    $s->bind_param("i", $uid); $s->execute(); $menu = $s->get_result(); ?>
    <h3 class="mt-5 mb-3">My menu items</h3>
    <table class="table table-sm align-middle">
      <?php while ($m = $menu->fetch_assoc()): ?>
        <tr><td><?php echo e($m['name']); ?></td><td>Rs <?php echo number_format($m['price'],0); ?></td>
        <td><form method="POST"><input type="hidden" name="item_id" value="<?php echo (int)$m['item_id']; ?>">
          <button name="do" value="toggle_item" class="btn btn-sm <?php echo $m['is_available']?'btn-outline-success':'btn-outline-secondary'; ?>">
          <?php echo $m['is_available']?'Available':'Unavailable'; ?></button></form></td></tr>
      <?php endwhile; ?>
    </table>
  <?php endif; ?>
</div>
<?php include 'foot.php'; ?>
