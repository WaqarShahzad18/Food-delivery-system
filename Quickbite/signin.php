<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Quickbite — Sign In</title>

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

  <div class="qb-page d-flex align-items-center justify-content-center min-vh-100">
    <div class="qb-card d-grid">

      <!-- ===== LEFT PANEL ===== -->
      <div class="qb-left d-flex flex-column justify-content-center gap-4 p-5">

        <!-- Brand -->
       
        <!-- Headline -->
        <div class="qb-headline">
          Welcome<br/>back to<br/> <div class="qb-brand">
          <span class="qb-brand-quick">Quick</span><span class="qb-brand-bite">bite</span>
        </div>

        </div>

        <p class="qb-desc">
          Your favourite meals are waiting. Sign in and pick up right where you left off.
        </p>

        <!-- Promo card -->
        <div class="qb-promo d-flex align-items-center gap-3">
          <div class="qb-promo-icon d-flex align-items-center justify-content-center">
            <i class="ti ti-discount-2" aria-hidden="true"></i>
          </div>
          <div>
            <div class="qb-promo-title">20% off your next order</div>
            <div class="qb-promo-sub">Sign in today and claim your discount</div>
          </div>
        </div>

        <!-- Tags -->
        <div class="qb-tags d-flex flex-wrap gap-2">
          <span class="qb-tag">Free first order</span>
          <span class="qb-tag">50+ restaurants</span>
          <span class="qb-tag">30 min delivery</span>
        </div>

      </div>

      <!-- ===== RIGHT PANEL ===== -->
      <div class="qb-right d-flex flex-column justify-content-center p-5">

        <h2 class="qb-form-title mb-1">Sign in</h2>
       

        <!-- Social buttons -->
          
        <!-- Divider -->
        

        <!-- Email -->
         <?php if (isset($_GET['error'])): ?><div class="alert alert-danger py-2">Wrong email or password.</div><?php endif; ?>
        <?php if (isset($_GET['registered'])): ?><div class="alert alert-success py-2">Account created. Please sign in.</div><?php endif; ?>
        <form  METHOD="POST" ACTION="signin_logic.php">
        <div class="mb-3">
          <label class="qb-label">Email address</label>
          <input type="email" class="qb-input w-100" placeholder="you@example.com" name="email" />
        </div>

        <!-- Password -->
        <div class="mb-3">
          <label class="qb-label">Password</label>
          <div class="qb-pw-wrap position-relative">
            <input type="password" class="qb-input w-100" id="qbPass" placeholder="Enter your password" name="password"/>
            <button class="qb-eye-btn" id="qbEye" type="button" aria-label="Toggle password visibility" >
              <i class="ti ti-eye" id="qbEyeIcon"></i>
            </button>
          </div>
        </div>

        <!-- Remember + Forgot -->
        <div class="d-flex align-items-center justify-content-between mb-4">
          <label class="qb-remember d-flex align-items-center gap-2">
            <input type="checkbox" /> Remember me
          </label>
          <a href="#" class="qb-forgot">Forgot password?</a>
        </div>

        <!-- Submit -->
        <button class="qb-btn w-100 d-flex align-items-center justify-content-center gap-2" name="login">
          <i class="ti ti-login" aria-hidden="true"></i>
          Sign in
        </button>
</form>
        <p class="qb-signup text-center mt-3">
          Don't have an account? <a href="UserAuthentication.php">Sign up free</a>
        </p>

      </div>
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
