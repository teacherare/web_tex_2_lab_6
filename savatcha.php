<?php
session_start();
header("Content-Type: application/json; charset=utf-8");
if (!isset($_SESSION['user_id'])) {
  echo json_encode([
    "success" => false,
    "xabar" => "Tortlarni savatchaga qo`shish uchun avval tizimga kiring!"
  ]);
  exit;
}

$user_id = $_SESSION['user_id'];
$tId = $_POST["t_id"];
include_once("db.php");

$ss = $link->query("INSERT INTO savatcha (tort_id, user_id) VALUES ($tId, $user_id)");
  if (!$ss) {
    echo json_encode([
      "success" => false,
      "xabar" => "Bazaga ma`lumot qo`shishda xatolik"
    ]);
  }
  else {
    echo json_encode([
      "success" => true
    ]);
  }

$link->close();