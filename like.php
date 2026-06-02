<?php
session_start();

header("Content-Type: application/json; charset=utf-8");

if (!isset($_SESSION['user_id'])) {
  echo json_encode([
    "success" => false,
    "xabar" => "Like bosish uchun avval tizimga kiring."
  ]);
  exit;
}

$user_id = $_SESSION['user_id'];
$tId = $_POST["t_id"];
$lFayl = $_POST["l_fayl"];

include_once("db.php");

if ($lFayl == "rasmlar/like.svg") {
  $s1 = $link->query("INSERT INTO tort_likes (tort_id, user_id) VALUES ($tId, $user_id)");
  if (!$s1) {
    echo json_encode([
      "success" => false,
      "xabar" => "Bazaga ma'lumot qo'shishda xatolik"
    ]);
  }
  else {
    echo json_encode([
      "success" => true
    ]);
  }

} else {
  $s2 = $link->query("DELETE FROM tort_likes WHERE tort_id = $tId AND user_id = $user_id");
  if (!$s2) {
    echo json_encode([
      "success" => false,
      "xabar" => "Bazaga ma'lumot qo'shishda xatolik"
    ]);
  }
   else {
    echo json_encode([
      "success" => true
    ]);
  }
}
$link->close();