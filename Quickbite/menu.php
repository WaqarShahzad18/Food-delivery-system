<?php
$title = "Menu"; include 'head.php'; require 'db.php';
$cats = $conn->query("SELECT category_id, name, tagline, image_url FROM categories ORDER BY category_id");
?>
<div class="container">
  <div class="row p-3">
    <h6 class="heading text-danger text-center mt-5">Our Menu</h6>
    <h1 class="heading text-center mb-5">Popular Right Now</h1>
  </div>
</div>
<section class="py-5" id="main">
  <div class="container" id="categories">
    <div class="row g-4">
      <?php while ($c = $cats->fetch_assoc()): ?>
        <div class="col-12 col-sm-6 col-md-4">
          <a href="category.php?id=<?php echo (int)$c['category_id']; ?>" class="text-decoration-none text-dark d-block">
            <div class="card custom-card h-100">
              <img src="<?php echo e($c['image_url']); ?>" class="card-img-top">
              <div class="card-body text-center">
                <h5><?php echo e($c['name']); ?></h5>
                <p><?php echo e($c['tagline']); ?></p>
              </div>
            </div>
          </a>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>
<?php include 'foot.php'; ?>
