<?php
require 'db.php'; require_once 'auth.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT name, description, is_open FROM restaurants WHERE restaurant_id = ?");
$stmt->bind_param("i", $id); $stmt->execute();
$r = $stmt->get_result()->fetch_assoc();
if (!$r) { header("Location: restaurants.php"); exit(); }
$title = $r['name']; include 'head.php';

$stmt = $conn->prepare(
  "SELECT item_id, name, price, image_url, is_available, NULL AS restaurant_name
   FROM menu_items WHERE restaurant_id = ? ORDER BY name");
$stmt->bind_param("i", $id); $stmt->execute();
$items = $stmt->get_result();
?>
<div class="container">
  <div class="row">
    <h1 class="text-center mt-4"><?php echo e($r['name']); ?></h1>
    <h6 class="text-center"><?php echo e($r['description']); ?> · <?php echo $r['is_open'] ? 'Open' : 'Closed'; ?></h6>
    <?php while ($it = $items->fetch_assoc()) { if (!$r['is_open']) $it['is_available'] = 0; include 'item_card.php'; } ?>
  </div>
</div>
<?php include 'foot.php'; ?>
