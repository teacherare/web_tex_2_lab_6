<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Tort buyurtma berish</title>
   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="css/bootstrap.min.css">

</head>

<body>

   <?php
   $idLar = $_POST['id'];
   $sonLar = $_POST['soni'];
   include_once("db.php");
   echo "<div class='container'>
       <div class='row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4'>";
   for ($i = 0; $i < count($idLar); $i++) {
      $tortlar = $link->query("SELECT * FROM tortlar WHERE id = $idLar[$i]");
      $tort = $tortlar->fetch_array();
      $rasm = $tort['rasm'];
      $rasm = ltrim($rasm, "|");
      $arr_rasm = explode("|", $rasm);
      echo "
   <div class='col'>
    <img class='img-fluid' src='$arr_rasm[0]' style='height: 130px;'>
    <h5 class='text-uppercase m-3'>" . $tort['turi'] . " № " . $tort['id'] . "</h5>
    <h4 class='text-primary m-3'>" . $tort['narxi'] . "so'm</h4>
   </div>
   ";
   }
   ?>
   </div>

   <h4 class="text-center">Buyurtmani davom ettirish uchun quyidagi ma'lumotlarni kiriting</h4>




   <form action="buyurtma1.php" method="post" enctype="multipart/form-data">
      <div class="row g-3 container-fluid mt-5">
         <div class="col-12 col-sm-6 col-md-4">
            <label for="c" class="form-label"><b>Ismingiz:</b></label>
            <input type="text" name="c" id="c" class="form-control">
         </div>
         <div class="col-12 col-sm-6 col-md-4">
            <label for="f" class="form-label"><b>Emailingiz:</b></label>
            <input type="text" name="f" id="f" class="form-control">
         </div>
         <div class="col-12 col-sm-6 col-md-4">
            <label for="t_t1" class="form-label"><b>Telefon raqamingiz:</b></label>
            <input type="text" name="g" id="t_t1" class="form-control">
         </div>
         <div class="col-12 col-sm-6 col-md-4">
            <label for="t_t2" class="form-label"><b>Telefon raqamingizni tasdiqlang:</b></label>
            <input type="text" name="h" id="t_t2" class="form-control">
         </div>
         <p id="t_xabar"></p>
         <div class="col-12 col-sm-12 col-md-12 text-center">
            <button type="submit" class="btn btn-primary mt-2" disabled id="t_btn" style="cursor: default;">Buyurtma berish</button>
         </div>
      </div>
   </form>
   </div>

   <script src="js/bootstrap.bundle.min.js"></script>
   <script src="js/users.js"></script>

</body>

</html>