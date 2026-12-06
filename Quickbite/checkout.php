<?php
require 'auth.php'; requireRole(['Customer']); require 'db.php'; require 'cart_helpers.php';
$uid = (int)$_SESSION['user_id'];
$cart_id = getCartId($conn, $uid);
$error = '';

// load cart lines
$stmt = $conn->prepare(
  "SELECT m.item_id, m.restaurant_id, m.price, m.name, m.is_available, ci.quantity
   FROM cart_items ci JOIN menu_items m ON m.item_id = ci.item_id WHERE ci.cart_id = ?");
$stmt->bind_param("i", $cart_id); $stmt->execute();
$lines = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
if (!$lines) { header("Location: cart.php"); exit(); }

// saved addresses
$stmt = $conn->prepare("SELECT address_id, label, address_line, city FROM addresses WHERE user_id = ? ORDER BY is_default DESC, address_id");
$stmt->bind_param("i", $uid); $stmt->execute();
$addresses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$methods = ['Cash on Delivery', 'Card', 'Easypaisa', 'JazzCash'];

if (isset($_POST['placeOrder'])) {
    $method = $_POST['method'] ?? '';
    $addr_id = (int)($_POST['address_id'] ?? 0);
    $new_line = trim($_POST['new_address'] ?? '');
    $new_city = trim($_POST['new_city'] ?? '') ?: 'Lahore';

    if (!in_array($method, $methods, true)) $error = "Please choose a payment method.";
    foreach ($lines as $l) if (!$l['is_available']) $error = "“".$l['name']."” is no longer available. Please remove it from the cart.";
    if (!$error && $new_line === '' && !$addr_id) $error = "Please select or enter a delivery address.";

    if (!$error) {
        try {
            $conn->begin_transaction();

            if ($new_line !== '') {                       // save new address
                $s = $conn->prepare("INSERT INTO addresses (user_id, label, address_line, city, is_default) VALUES (?, 'Home', ?, ?, ?)");
                $def = $addresses ? 0 : 1;
                $s->bind_param("issi", $uid, $new_line, $new_city, $def); $s->execute();
                $addr_id = $conn->insert_id;
            } else {                                      // address must belong to this user
                $s = $conn->prepare("SELECT 1 FROM addresses WHERE address_id = ? AND user_id = ?");
                $s->bind_param("ii", $addr_id, $uid); $s->execute();
                if (!$s->get_result()->num_rows) throw new Exception("Invalid address");
            }

            // group lines per restaurant -> one order each
            $byRest = [];
            foreach ($lines as $l) $byRest[$l['restaurant_id']][] = $l;

            foreach ($byRest as $rest_id => $items) {
                $s = $conn->prepare("INSERT INTO orders (user_id, restaurant_id, address_id) VALUES (?, ?, ?)");
                $s->bind_param("iii", $uid, $rest_id, $addr_id); $s->execute();
                $order_id = $conn->insert_id;

                $sum = 0;
                $s = $conn->prepare("INSERT INTO order_items (order_id, item_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
                foreach ($items as $l) {
                    $s->bind_param("iiid", $order_id, $l['item_id'], $l['quantity'], $l['price']); $s->execute();
                    $sum += $l['price'] * $l['quantity'];
                }
                $amount = $sum + 150;                     // + delivery fee
                $p = $conn->prepare("INSERT INTO payments (order_id, method, amount) VALUES (?, ?, ?)");
                $p->bind_param("isd", $order_id, $method, $amount); $p->execute();
            }

            $s = $conn->prepare("DELETE FROM cart_items WHERE cart_id = ?");
            $s->bind_param("i", $cart_id); $s->execute();

            $conn->commit();
            header("Location: orders.php?placed=1"); exit();
        } catch (Throwable $ex) {
            $conn->rollback();
            $error = "Could not place the order. Please try again.";
        }
    }
}

$title = "Checkout"; include 'head.php';
$total = 0; foreach ($lines as $l) $total += $l['price'] * $l['quantity'];
$nRest = count(array_unique(array_column($lines, 'restaurant_id')));
?>
<div class="container py-5" style="max-width:760px">
  <h1 class="mb-4">Check<span class="text-danger">out</span></h1>
  <?php if ($error): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>

  <form method="POST" class="card custom-card p-4">
    <h5 class="mb-3">Delivery address</h5>
    <?php foreach ($addresses as $i => $a): ?>
      <div class="form-check mb-2">
        <input class="form-check-input" type="radio" name="address_id" id="a<?php echo $a['address_id']; ?>" value="<?php echo (int)$a['address_id']; ?>" <?php echo $i===0?'checked':''; ?>>
        <label class="form-check-label" for="a<?php echo $a['address_id']; ?>"><b><?php echo e($a['label']); ?></b> — <?php echo e($a['address_line']); ?>, <?php echo e($a['city']); ?></label>
      </div>
    <?php endforeach; ?>
    <p class="mt-3 mb-1 small text-muted"><?php echo $addresses ? 'Or add a new address:' : 'Enter your delivery address:'; ?></p>
    <input class="form-control mb-2" name="new_address" placeholder="House / street / area">
    <input class="form-control mb-4" name="new_city" placeholder="City (default Lahore)">

    <h5 class="mb-3">Payment method</h5>
    <?php foreach ($methods as $i => $m): ?>
      <div class="form-check mb-1">
        <input class="form-check-input" type="radio" name="method" id="m<?php echo $i; ?>" value="<?php echo e($m); ?>" <?php echo $i===0?'checked':''; ?>>
        <label class="form-check-label" for="m<?php echo $i; ?>"><?php echo e($m); ?></label>
      </div>
    <?php endforeach; ?>

    <hr>
    <div class="d-flex justify-content-between"><span>Items</span><span>Rs <?php echo number_format($total,0); ?></span></div>
    <div class="d-flex justify-content-between"><span>Delivery (<?php echo $nRest; ?> × Rs 150)</span><span>Rs <?php echo number_format(150*$nRest,0); ?></span></div>
    <div class="d-flex justify-content-between fw-bold fs-5 mb-3"><span>Total</span><span class="text-danger">Rs <?php echo number_format($total + 150*$nRest,0); ?></span></div>
    <button name="placeOrder" class="btn btn-danger w-100 py-2 fw-bold">Place Order</button>
    <a href="cart.php" class="btn btn-link w-100 mt-1">Back to cart</a>
  </form>
</div>
<?php include 'foot.php'; ?>
