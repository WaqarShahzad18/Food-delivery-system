
<?php
session_start();
?>
<?php include 'navbar.php'; ?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Quickbite</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- CSS -->
  <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- ================= NAVBAR ================= -->



<!-- ================= HERO ================= -->
<section class="bg-dark text-white py-5">
  <div class="container">
    <div class="row align-items-center">

      <!-- TEXT -->
      <div class="col-lg-6 col-12 text-center text-md-start mb-4 mb-lg-0">
        <h1>Craving</h1>
        <h1><span class="text-danger">Something</span></h1>
        <h1>Delicious</h1>

        <p class="mt-3">
          Order from your favourite restaurants and enjoy fast delivery.
        </p>
      </div>

      <!-- IMAGE -->
      <div class="col-lg-6 col-12 text-center">
        <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092"
             class="img-fluid hero-img">
      </div>

    </div>

    <!-- SEARCH -->
    <div class="row mt-4">
      <div class="col-12 col-md-8 col-lg-6 mx-auto">
        <input type="search" class="form-control search-bar" id="searchInput" placeholder="Search food or restaurants...">
      </div>
    </div>

  </div>
</section>

<!-- ================= CATEGORIES ================= -->
<section class="py-5" id="main">
  <div class="container" id="categories">

    <div class="text-center mb-4">
      <h6 class="text-danger">Browse Categories</h6>
      <h2>What Are You Craving Today?</h2>
    </div>

    <div class="row g-4" >

      <!-- CARD 1 -->
    <div class="col-12 col-sm-6 col-md-4">
      <a href="category.php?id=1" class="text-decoration-none text-dark d-block"> 
        <div class="card custom-card h-100">
          <img src="https://images.pexels.com/photos/6088519/pexels-photo-6088519.jpeg" class="card-img-top">
          <div class="card-body text-center " >
            <h5>Burger</h5>
           
          </div>
        </div></a>
      </div>


      <!-- CARD 2 -->
    <div class="col-12 col-sm-6 col-md-4">
      <a href="category.php?id=2" class="text-decoration-none text-dark d-block"> 
        <div class="card custom-card h-100">
          <img src="https://images.pexels.com/photos/905847/pexels-photo-905847.jpeg" class="card-img-top">
          <div class="card-body text-center">
            <h5>Pizza</h5>
            
          </div>
        </div></a>
      </div>


      <!-- CARD 3 -->
     <div class="col-12 col-sm-6 col-md-4">
      <a href="category.php?id=3" class="text-decoration-none text-dark d-block"> 
        <div class="card custom-card h-100">
          <img src="https://images.pexels.com/photos/18177331/pexels-photo-18177331.jpeg" class="card-img-top">
          <div class="card-body text-center">
            <h5>Wraps and shawarma</h5>
           
          </div>
        </div></a>
      </div>


      <!-- CARD 4 -->
    <div class="col-12 col-sm-6 col-md-4">
      <a href="category.php?id=4" class="text-decoration-none text-dark d-block"> 
        <div class="card custom-card h-100">
          <img src="https://images.pexels.com/photos/34452168/pexels-photo-34452168.jpeg" class="card-img-top">
          <div class="card-body text-center">
            <h5>Sandwiches</h5>
           
          </div>
        </div></a>
      </div>

      <!-- CARD 5 -->
     <div class="col-12 col-sm-6 col-md-4">
      <a href="category.php?id=5" class="text-decoration-none text-dark d-block"> 
        <div class="card custom-card h-100">
          <img src="https://images.pexels.com/photos/145804/pexels-photo-145804.jpeg" class="card-img-top">
          <div class="card-body text-center">
            <h5>Fried Chicken</h5>
            
          </div>
        </div></a>
      </div>


      <!-- CARD 6 -->
     <div class="col-12 col-sm-6 col-md-4">
      <a href="category.php?id=6" class="text-decoration-none text-dark d-block"> 
        <div class="card custom-card h-100">
          <img src="https://images.pexels.com/photos/30458532/pexels-photo-30458532.jpeg" class="card-img-top">
          <div class="card-body text-center">
            <h5>Pasta</h5>
          
          </div>
        </div></a>
      </div>

    </div>
    
  <div class="row  bg-dark mt-5" id="down">
    <div class="col-12 " id="download">
     <div class="col-12  text-light p-0  mt-2"> Download The App</div>
     <div class="col-12  text-light p-0  "> <h1>Order smarter,</h1></div>
     <div class="col-12  text-light p-0  mb-5"><h1> Get better </h1></div>
     <div class="col-12   p-0  mb-5  d-b-text"><p>Exclusive app-only deals, real-time tracking, and a smoother <br>experience on iOS and Android.</p></div>

    </div>
    <div class="col-12    " id="d-buttons">
    <div class="text-light m-2" id="d-button1"><span  class="d-b-text">Get it on</span><br>
     <b>  App store</b>
      </div>
    <div class="text-light m-2" id="d-button2">  <span class="d-b-text">Download on</span><br>
       <b>playstore</b>
      </div>
  </div>
  </div>
  </div>
</section>

 


<!-- ================= FOOTER ================= -->
<footer class="bg-black text-white pt-5 pb-3 mt-5">

  <div class="container">

    <div class="row text-center text-md-start">

      <!-- LOGO -->
      <div class="col-md-4 mb-4">
        <h3 class="text-danger">
        <a href="home.php"  class="footer-link">  Quick<span class="text-white">Bite</span></a>
        </h3>
        <p class="text-secondary">
          Delicious food delivered fast to your door. Order anytime, anywhere.
        </p>
      </div>

      <!-- LINKS -->
      <div class="col-md-4 mb-4">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="home.php" class="footer-link">Home</a></li>
          <li><a href="menu.php" class="footer-link">Menu</a></li>
          <li><a href="restaurants.php" class="footer-link">Restaurants</a></li>
          <li><a href="#" class="footer-link">Contact</a></li>
        </ul>
      </div>

      <!-- CONTACT -->
      <div class="col-md-4 mb-4">
        <h5>Contact</h5>
        <p class="text-secondary mb-1">📍 Pakistan</p>
        <p class="text-secondary mb-1">📞 +92 3038757468</p>
        <p class="text-secondary">📧 WAQARSHAHZAD@gmail.com</p>
      </div>

    </div>

    <hr class="text-secondary">

    <div class="text-center">
      <small class="text-secondary">
        © 2026 QuickBite. All Rights Reserved.
      </small>
    </div>

  </div>

</footer>
<script>
  document.getElementById('searchInput').addEventListener('input', function() {
    const query = this.value.toLowerCase().trim();
    const cards = document.querySelectorAll('#categories .col-12.col-sm-6');

    cards.forEach(function(col) {
      const name = col.querySelector('h5').textContent.toLowerCase();
      if (query === '' || name.includes(query)) {
        col.style.display = '';
      } else {
        col.style.display = 'none';
      }
    });
  });
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>