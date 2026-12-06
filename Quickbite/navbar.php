<?php require_once 'auth.php'; ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-black sticky-top p-1">
  <div class="container">
    <a class="navbar-brand text-danger" href="home.php"><h1>Quick<span class="text-white">Bite</span></h1></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto gap-2 align-items-center">
        <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="restaurants.php">Restaurants</a></li>

        <?php if (!isset($_SESSION['user_id'])): ?>
          <li class="nav-item"><a href="UserAuthentication.php"><button class="btn btn-outline-light btn-sm">Register</button></a></li>
          <li class="nav-item"><a href="signin.php"><button class="btn btn-outline-light btn-sm">Login</button></a></li>
          <li class="nav-item"><a href="signin.php"><button class="btn btn-secondary btn-sm">Cart</button></a></li>
        <?php else: ?>
          <?php if (isRole('Customer')): ?>
            <li class="nav-item"><a class="nav-link" href="orders.php">My Orders</a></li>
            <li class="nav-item"><a href="cart.php"><button class="btn btn-outline-light btn-sm">Cart</button></a></li>
          <?php elseif (isRole('Restaurant Owner') || isRole('Rider')): ?>
            <li class="nav-item"><a href="staff_orders.php"><button class="btn btn-outline-light btn-sm">Dashboard</button></a></li>
          <?php endif; ?>
          <li class="nav-item"><span class="text-secondary small"><?php echo e($_SESSION['username']); ?></span></li>
          <li class="nav-item"><a href="logout.php"><button class="btn btn-danger btn-sm">Logout</button></a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
