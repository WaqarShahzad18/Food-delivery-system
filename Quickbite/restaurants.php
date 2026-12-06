<?php
$title = "Restaurants"; include 'head.php'; require 'db.php';
$rs = $conn->query(
  "SELECT r.restaurant_id, r.name, r.image_url, r.is_open,
          ROUND(AVG(rv.rating),1) AS avg_rating, COUNT(rv.review_id) AS reviews
   FROM restaurants r
   LEFT JOIN orders o   ON o.restaurant_id = r.restaurant_id
   LEFT JOIN reviews rv ON rv.order_id = o.order_id
   GROUP BY r.restaurant_id ORDER BY r.name");
?>
<div class="container">
  <div class="row">
    <h6 class="text-danger mt-5">Nearby</h6>
    <h1 class="mb-5">Top Restaurants</h1>
    <?php while ($r = $rs->fetch_assoc()): ?>
      <div class="col-12 col-sm-6 col-md-4 mb-5">
        <a href="restaurant.php?id=<?php echo (int)$r['restaurant_id']; ?>" class="text-decoration-none text-dark d-block">
          <div class="card custom-card h-100">
            <img src="<?php echo e($r['image_url']); ?>" class="card-img-top">
            <div class="card-body text-center">
              <h5><?php echo e($r['name']); ?></h5>
              <p class="mb-0">
                <?php echo $r['reviews'] ? '⭐ '.e($r['avg_rating']).' ('.(int)$r['reviews'].')' : 'No reviews yet'; ?>
                · <?php echo $r['is_open'] ? '<span class="text-success">Open</span>' : '<span class="text-danger">Closed</span>'; ?>
              </p>
            </div>
          </div>
        </a>
      </div>
    <?php endwhile; ?>
  </div>
</div>
<?php include 'foot.php'; ?>
