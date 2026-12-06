<?php
$title = "Category"; require 'db.php'; require_once 'auth.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT name, tagline FROM categories WHERE category_id = ?");
$stmt->bind_param("i", $id); $stmt->execute();
$cat = $stmt->get_result()->fetch_assoc();
if (!$cat) { header("Location: menu.php"); exit(); }
$title = $cat['name'];
include 'head.php';

$stmt = $conn->prepare(
  "SELECT m.item_id, m.name, m.price, m.image_url, m.is_available, r.name AS restaurant_name
   FROM menu_items m JOIN restaurants r ON r.restaurant_id = m.restaurant_id
   WHERE m.category_id = ? AND r.is_open = 1 ORDER BY m.name");
$stmt->bind_param("i", $id); $stmt->execute();
$items = $stmt->get_result();
?>
<div class="container">
  <div class="row">
    <h1 class="text-center mt-4"><?php echo e($cat['name']); ?></h1>
    <h6 class="text-center"><?php echo e($cat['tagline']); ?></h6>
    <?php while ($it = $items->fetch_assoc()) { include 'item_card.php'; } ?>
  </div>
</div>
<?php include 'foot.php'; ?>
