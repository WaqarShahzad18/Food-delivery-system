<?php
require 'db.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Quickbite — Sign Up</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet" />

  <!-- Tabler Icons -->
  <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" rel="stylesheet" />

  <!-- Custom CSS -->
  <link rel="stylesheet" href="style.css" />
</head>
<body>


<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-black sticky-top p-1">
  <div class="container">
    <a class="navbar-brand text-danger" href="home.php">
     <h1> Quick<span class="text-white">Bite</h1></span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto gap-2">
        <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="restaurants.php">Restaurants</a></li>
         <a href="UserAuthentication.php" class="text-decoration-none" > <button class="btn btn-outline-light btn-sm"> Register</button></a>

        <li class="nav-item">
         <a href="cart.php" class="text-decoration-none"> <button class="btn btn-outline-light btn-sm"> Cart</button></a>
        </li>
      </ul>
    </div>
  </div>
</nav>

  <div class="qb-page d-flex align-items-center justify-content-center min-vh-100">
    <div class="qb-card d-grid">

      <!-- LEFT PANEL -->
      <div class="qb-left d-flex flex-column justify-content-center gap-4 p-5">

        <div class="qb-headline">
          Your next meal,
          <em>delivered fast.</em>
        </div>

        <p class="qb-sub">
          Join thousands of food lovers ordering from the best local restaurants.
          Sign up and get your first delivery free.
        </p>

        <div class="qb-tags d-flex flex-wrap gap-2">
          <span class="qb-tag">Free first order</span>
          <span class="qb-tag">50+ restaurants</span>
          <span class="qb-tag">30 min delivery</span>
        </div>

      </div>

      <!-- RIGHT PANEL -->
      <div class="qb-right d-flex flex-column justify-content-center p-5">

        <h2 class="qb-form-title mb-1">Create your account</h2>
        <p class="qb-form-sub mb-4">Takes less than a minute</p>

        <div class="row g-3 mb-3">
<?php $role = $_GET['role'] ?? 'Customer'; if (!in_array($role, ['Customer','Restaurant Owner','Rider'], true)) $role = 'Customer'; ?>
        <?php if (isset($_GET['error'])): ?>
          <div class="alert alert-danger py-2"><?php echo $_GET['error']==='duplicate' ? 'Email, phone or restaurant name is already registered.' : 'Please fill all fields correctly (password min. 8 characters).'; ?></div>
        <?php endif; ?>
<form  METHOD="POST"  ACTION="logic.php">
          <div class="mb-3">
            <label class="qb-label">Register as</label>
            <select name="role" id="roleSel" class="qb-input w-100" onchange="document.getElementById('rn').style.display=this.value==='Restaurant Owner'?'block':'none'">
              <?php foreach (['Customer','Restaurant Owner','Rider'] as $r): ?>
                <option value="<?php echo $r; ?>" <?php echo $r===$role?'selected':''; ?>><?php echo $r; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3" id="rn" style="display:<?php echo $role==='Restaurant Owner'?'block':'none'; ?>">
            <label class="qb-label">Restaurant name</label>
            <input type="text" class="qb-input w-100" name="restaurant_name" placeholder="Your restaurant name" />
          </div>
          <div class="col-6" >
            <label class="qb-label">Full name</label>
            <input type="text" class="qb-input w-100" placeholder="Enter your full name" name="username" required />
          </div>
              <div class="mb-3">
          <label class="qb-label">Email address</label>
          <input type="email" class="qb-input w-100" placeholder="you@example.com" name="email" required />
        </div>
          <div class="col-6">
            <label class="qb-label">Phone</label>
            <input type="tel" class="qb-input w-100" placeholder="0303XXXXXXX" name="phone_no" required />
          </div>
        </div>

    

        <div class="mb-4">
          <label class="qb-label">Password</label>
          <div class="qb-pw-wrap position-relative">
            <input type="password" class="qb-input w-100" id="qbPass" placeholder="Min. 8 characters" name="password" minlength="8" required />
            <button class="qb-eye-btn" id="qbEye" type="button" aria-label="Toggle password" >
              <i class="ti ti-eye" id="qbEyeIcon"></i>
            </button>
          </div>
        </div>

        <button class="qb-btn w-100"   name="postData">
          Create account &nbsp;↗
        </button>

        <p class="qb-signin text-center mt-3">
          Already have an account? <a href="signin.php">Sign in</a>
        </p>

      </div>
</form>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const pass = document.getElementById('qbPass');
    const eyeIcon = document.getElementById('qbEyeIcon');
    document.getElementById('qbEye').addEventListener('click', () => {
      const show = pass.type === 'password';
      pass.type = show ? 'text' : 'password';
      eyeIcon.className = show ? 'ti ti-eye-off' : 'ti ti-eye';
    });
  </script>

</body>
</html>
