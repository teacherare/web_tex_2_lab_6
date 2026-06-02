<?php
#error_reporting(0);
$link = new mysqli('mysql-8.4', 'root', '', '2-kitob-6-lab');
if ($link->connect_errno) {
  echo "MB ga bog'lanib bo'lmadi. Sababi: " . $link->connect_error;
  exit;
}
?>
