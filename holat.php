<?php
// json formatda javob qaytarishini bildirish
header("Content-Type: application/json; charset=utf-8");
include_once("db.php");
require_once("email_yubor.php");
$bId = $_POST["id"] ?? null;
$yHolat = $_POST["holat"] ?? null;

if (!$bId || !$yHolat) {
    echo json_encode([ "success" => false, "xabar" => "ID yoki status kelmadi" ]);
    exit;
}
else {
if ($yHolat == 1) {
    $holatMatni = "Rad etildi";
}
elseif ($yHolat == 2) {
    $holatMatni = "Qabul qilindi";
}
elseif ($yHolat == 3) {
    $holatMatni = "Yetkazilmoqda";
}
else {
    $holatMatni = "Tugallanadi";
}
$users = $link->prepare("SELECT buyurtmachi, email FROM buyurtmalar WHERE id = ?");
$users->bind_param("i", $bId);
$users->execute();
$user = $users->get_result();
if ($user->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "xabar" => "Foydalanuvchi topilmadi"
    ]);
    exit;
}

$user = $user->fetch_assoc();


$hus = $link->prepare("UPDATE buyurtmalar SET holat = ? WHERE id = ?");
$hus->bind_param("si", $yHolat, $bId);

if ($hus->execute()) {
    echo json_encode([ "success" => true, "xabar" => "Status yangilandi"]);
    emailYubor(
        $user['email'],
        $user['buyurtmachi'],
        $holatMatni
    );
} else {
    echo json_encode([ "success" => false, "xabar" => "Yangilashda xatolik" ]);
}

$hus->close();
$link->close();
}
?>