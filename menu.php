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
  include_once("db.php");
  $_SESSION['user_id'] = 100;
  $s1 = "SELECT * FROM tortlar WHERE turi = 'Tug`ilgan kun uchun'";
  $surov1 = $link->query($s1);
  $s2 = "SELECT * FROM tortlar WHERE turi = 'Nikoh to`y uchun'";
  $surov2 = $link->query($s2);
  $s3 = "SELECT * FROM tortlar WHERE turi = 'Maxsus'";
  $surov3 = $link->query($s3);
  ?>


  <!-- Products Start -->
  <div class="container-fluid about py-2">
    <div class="container">
      <div class="section-title position-relative text-center mx-auto mb-3 pb-2">
        <h3 class="display-6 text-uppercase">Tortlarimizni o'zingiz uchun kashf eting</h3>
      </div>
      <div class="tab-class text-center">
        <ul class="nav nav-pills d-inline-flex justify-content-center bg-dark border-inner p-4 mb-5">
          <li class="nav-item">
            <a class="nav-link text-white active" data-bs-toggle="pill" href="#tab-1">TUG'ILGAN KUN UCHUN</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white" data-bs-toggle="pill" href="#tab-2">NIKOH TO'Y UCHUN</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white" data-bs-toggle="pill" href="#tab-3">MAXSUS</a>
          </li>
        </ul>
        <div class="tab-content">
          <div id="tab-1" class="tab-pane fade show p-0 active">
            <div class="row g-3">
              <?php while ($satr1 = $surov1->fetch_assoc()): 
                $likes = $link->query("SELECT COUNT(*) AS soni FROM tort_likes WHERE tort_id = {$satr1['id']}");
                $like = $likes->fetch_assoc(); 
                $liked = 0;
                $users_liked = $link->query("SELECT * FROM tort_likes WHERE user_id = {$_SESSION['user_id']} AND tort_id = {$satr1['id']}");
                if ($users_liked->num_rows > 0) $liked = 1;
                ?>
                <div class="col-lg-6 border">
                  <div class="d-flex h-100 ">
                    <div class="flex-shrink-0 ">
                      <?php
                      $str = $satr1['rasm'];
                      $str = ltrim($str, "|");
                      $arr = explode("|", $str); // $satrni '|' belgisi yordamida massivga ajratish
                      ?>
                      <img class="img-fluid" src="<?= $arr[0] ?>" style="height: 130px;">
                      <h4 class="bg-dark text-primary p-2 m-0"><?= $satr1['narxi'] ?> so'm</h4>
                    </div>
                    <div class="d-flex flex-column justify-content-center text-start bg-info border-inner px-4 w-100">
                      <h5 class="text-uppercase"><?= $satr1['turi'] . " № " . $satr1['id'] ?> </h5>
                      <span><?= $satr1['xususiyati'] ?></span>
                      <div class="row">
                        <div class="col-3">
                          <span style="cursor: pointer;" title="nusxalash">
                            <img src="rasmlar/copy.svg" class="c_btn">
                          </span>
                        </div>
                        <div class="col-3 like-soha">
                          <span style="cursor: pointer;">
                            <img src="<?php if ($liked) echo "rasmlar/like-fill.svg"; else echo "rasmlar/like.svg"; ?>" class="like_btn" data-id = "<?=  $satr1['id']; ?>">
                          </span>
                          <span class="like_son">
                            <?= $like['soni'] ?>
                          </span>
                        </div>
                        <div class="col-6">
                          <input type="hidden" name="id_tort" value="<?= $satr1['id']; ?>">
                          <button class="btn btn-primary xarid">
                            Savatchaga qo'shish
                          </button>

                        </div>
                      </div>

                    </div>
                  </div>
                </div>
              <?php endwhile;  ?>
            </div>
          </div>
          <div id="tab-2" class="tab-pane fade show p-0">
            <div class="row g-3">
              <?php while ($satr2 = $surov2->fetch_assoc()): 
                $likes = $link->query("SELECT COUNT(*) AS soni FROM tort_likes WHERE tort_id = {$satr2['id']}");
                $like = $likes->fetch_assoc(); 
                $liked = 0;
                $users_liked = $link->query("SELECT * FROM tort_likes WHERE user_id = {$_SESSION['user_id']} AND tort_id = {$satr2['id']}");
                if ($users_liked->num_rows > 0) $liked = 1;
                ?>
                <div class="col-lg-6">
                  <div class="d-flex h-100">
                    <div class="flex-shrink-0">
                      <?php
                      $str2 = $satr2['rasm'];
                      $str2 = ltrim($str2, "|");
                      $arr2 = explode("|", $str2);
                      ?>
                      <img class="img-fluid" src="<?= $arr2[0] ?>" style="height: 130px;">
                      <h4 class="bg-dark text-primary p-2 m-0"><?= $satr2['narxi'] ?> so'm</h4>
                    </div>
                    <div class="d-flex flex-column justify-content-center text-start bg-info border-inner px-4 w-100">
                      <h5 class="text-uppercase"><?= $satr2['turi'] . " № " . $satr2['id'] ?> </h5>
                      <span> <?= $satr2['xususiyati'] ?></span>
                      <div class="row">
                        <div class="col-3">
                          <span style="cursor: pointer;" title="nusxalash">
                            <img src="rasmlar/copy.svg" class="c_btn">
                          </span>
                        </div>
                        <div class="col-3 like-soha">
                          <span style="cursor: pointer;">
                            <img src="<?php if ($liked) echo "rasmlar/like-fill.svg"; else echo "rasmlar/like.svg"; ?>" class="like_btn" data-id = "<?=  $satr2['id']; ?>">
                          </span>
                          <span class="like_son">
                            <?= $like['soni'] ?>
                          </span>
                        </div>
                        <div class="col-6">
                          <input type="hidden" name="id_tort" value="<?= $satr2['id']; ?>">
                          <button class="btn btn-primary xarid">
                            Savatchaga qo'shish
                          </button>

                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endwhile;  ?>
            </div>
          </div>
          <div id="tab-3" class="tab-pane fade show p-0">
            <div class="row g-3">
              <?php while ($satr3 = $surov3->fetch_assoc()): 
                $likes = $link->query("SELECT COUNT(*) AS soni FROM tort_likes WHERE tort_id = {$satr3['id']}");
                $like = $likes->fetch_assoc(); 
                $liked = 0;
                $users_liked = $link->query("SELECT * FROM tort_likes WHERE user_id = {$_SESSION['user_id']} AND tort_id = {$satr3['id']}");
                if ($users_liked->num_rows > 0) $liked = 1;
                ?>
                <div class="col-lg-6">
                  <div class="d-flex h-100">
                    <div class="flex-shrink-0">
                      <?php
                      $str3 = $satr3['rasm'];
                      $str3 = ltrim($str3, "|");
                      $arr3 = explode("|", $str3);
                      ?>
                      <img class="img-fluid" src="<?= $arr3[0] ?>" style="height: 130px;">
                      <h4 class="bg-dark text-primary p-2 m-0"><?= $satr3['narxi'] ?> so'm</h4>
                    </div>
                    <div class="d-flex flex-column justify-content-center text-start bg-info border-inner px-4 w-100">
                      <h5 class="text-uppercase"><?= $satr3['turi'] . " № " . $satr3['id'] ?> </h5>
                      <span><?= $satr3['xususiyati'] ?></span>
                      <div class="row">
                        <div class="col-3">
                          <span style="cursor: pointer;" title="nusxalash">
                            <img src="rasmlar/copy.svg" class="c_btn">
                          </span>
                        </div>
                        <div class="col-3 like-soha">
                          <span style="cursor: pointer;">
                            <img src="<?php if ($liked) echo "rasmlar/like-fill.svg"; else echo "rasmlar/like.svg"; ?>" class="like_btn" data-id = "<?=  $satr3['id']; ?>">
                          </span>
                          <span class="like_son">
                            <?= $like['soni'] ?>
                          </span>
                        </div>
                        <div class="col-6">
                          <input type="hidden" name="id_tort" value="<?= $satr3['id']; ?>">
                          <button class="btn btn-primary xarid">
                            Savatchaga qo'shish
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endwhile; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Products End -->

  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="js/users.js"></script>
  <script src="js/main.js"></script>

</body>

</html>