<?php
session_start();
$t = 0;
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['b']) && !empty($_POST['c']) && !empty($_POST['d']) && !empty($_POST['e']) && !empty($_POST['f']) && !empty($_POST['g'])) {
    $b = filter_input(INPUT_POST, "b", FILTER_SANITIZE_NUMBER_INT);
    if (!(filter_var($b, FILTER_VALIDATE_INT))) {
        echo "Tort id raqami xato kiritilgan";
        include_once("buyurtma.php");
    } else {
        $c = filter_input(INPUT_POST, "c", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $d = filter_input(INPUT_POST, "d", FILTER_SANITIZE_NUMBER_INT);
        if (!(filter_var($d, FILTER_VALIDATE_INT))) {
            echo "Tortlar soni  xato kiritilgan";
            include_once("buyurtma.php");
        } else {
            $e = filter_input(INPUT_POST, "e", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $g = filter_input(INPUT_POST, "g", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $f = filter_var($_POST['f'], FILTER_SANITIZE_EMAIL);
            if (!(filter_var($f, FILTER_VALIDATE_EMAIL) && $_POST['f'] == $f)) {
                echo "email darchasiga xato ma'lumot kiritilgan";
                include_once("buyurtma.php");
            } else {
                $t = 1;
            }
        }
    }
} else {
    echo "Formadagi majburiy darchalar to'ldirilmagan";
    include_once "buyurtma.php";
}
// Ma'lumotlarni MB saqlab qolish
if ($t == 1) {
    include_once("admin/db.php");
    $t_surov = $link->prepare("INSERT INTO buyurtmalar (id_tort, buyurtmachi, soni, manzil, tel, email) VALUES (?, ?, ?, ?, ?, ?)");
    $t_surov->bind_param("isisss", $b, $c, $d, $e, $g, $f);
    if ($t_surov->execute()) {
        $t_surov->close();
        $link->close();
        // 1 soniyadan keyin add.php fayliga o'tish
        header("Refresh: 1; URL=buyurtma.php");
        echo "<h3 style='color: green;'>Ma'lumotlar muvaffaqiyatli qo'shildi!</h3>";
        exit;
    } else {
        echo "So'rovni amalga oshirishda xatolik yuz berdi: " . $t_surov->error;
        $t_surov->close();
        $link->close();
        include_once("buyurtma.php");
    }
}
?>
