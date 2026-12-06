<?php include 'navbar.php'; ?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
  <link rel="stylesheet" href="style.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
<!-- ================= NAVBAR ================= -->

       <!-- ............................................. -->

<div class="container p-4">
    <h1 class="text-center   mb-4   ">   User Authentication</h1>
        <a  href="Customer_signup.php?role=Customer" style="text-decoration:none  ! important">    <div class=" mx-auto w-50   bg-dark  text-danger   form-control mb-4 text-center p-3" ><h1>Register As Customer </h1></div></a>
        <a href="Customer_signup.php?role=Restaurant+Owner" style="text-decoration:none  ! important"  >    <div class=" mx-auto w-50  bg-dark  text-danger   form-control mb-4 text-center p-3" ><h1>Register As Restaurant Owner</h1> </div></a>
       <a  href="Customer_signup.php?role=Rider" style="text-decoration:none  ! important">     <div class=" mx-auto  w-50 bg-dark  text-danger   form-control mb-4 text-center p-3" ><h1>Register As Rider</h1> </div></a>

 
</div>






    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>