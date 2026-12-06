<?php
// Renders one menu item card. Expects $it = row from menu_items (+ restaurant_name)
?>
<div class="col-12 col-sm-6 col-md-4 mb-5 mt-5">
  <div class="card h-100">
    <img src="<?php echo e($it['image_url']); ?>" class="card-img-top">
    <div class="card-body text-center">
      <h5><?php echo e($it['name']); ?></h5>
      <?php if (!empty($it['restaurant_name'])): ?>
        <small class="text-muted d-block mb-1"><?php echo e($it['restaurant_name']); ?></small>
      <?php endif; ?>
      <p>Rs <?php echo number_format($it['price'], 0); ?></p>
      <?php if ($it['is_available']): ?>
        <form action="add_to_cart.php" method="POST">
          <input type="hidden" name="item_id" value="<?php echo (int)$it['item_id']; ?>">
          <button type="submit" name="addCart" class="btn btn-dark">Add To Cart</button>
        </form>
      <?php else: ?>
        <button class="btn btn-secondary" disabled>Unavailable</button>
      <?php endif; ?>
    </div>
  </div>
</div>
