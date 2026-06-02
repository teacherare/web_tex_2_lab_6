<?php
session_start();
include "db.php";
header('Content-Type: application/json; charset=utf-8');
$user_id = $_SESSION['user_id'];
$tort_id = intval($_POST['tort_id']);
$sql = "DELETE FROM savatcha WHERE user_id = $user_id AND tort_id = $tort_id";
if ($link->query($sql)) {
 $sql1 = $link->query("SELECT * FROM savatcha WHERE user_id = $user_id");
 if ($sql1->num_rows == 0) $sSatr = 0;
 else  $sSatr = 1;
 echo json_encode([
  "success" => true,
  "message" => "Tort savatchadan o'chirildi",
  "tort_id" => $tort_id,
  "sSatr" => $sSatr
 ]);
} else {
 echo json_encode([
  "success" => false,
  "message" => "O'chirishda xatolik yuz berdi"
 ]);
}
exit;
