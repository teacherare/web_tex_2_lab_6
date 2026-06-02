<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . "/vendor/autoload.php";

function emailYubor($oluvchiEmaili, $oluvchi, $holatMatni)
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = "smtp.gmail.com";
        $mail->SMTPAuth   = true;

        // Testda ishlagan emailingiz va App Password shu yerga yoziladi
        $mail->Username   = "forstudentsand@gmail.com";
        $mail->Password   = "knvgqrozjiemzglf";

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->CharSet = "UTF-8";

        $mail->setFrom("forstudentsand@gmail.com", "Buyurtma tizimi");
        $mail->addAddress($oluvchiEmaili, $oluvchi);

        $safeName = htmlspecialchars($oluvchi, ENT_QUOTES, "UTF-8");
        $safeStatus = htmlspecialchars($holatMatni, ENT_QUOTES, "UTF-8");

        $mail->isHTML(true);
        $mail->Subject = "Buyurtma holati o'zgardi";

        $mail->Body = "
            <h3>Assalomu alaykum, {$safeName}</h3>
            <p>Sizning buyurtmangiz holati o'zgardi.</p>
            <p>Yangi holat: <b>{$safeStatus}</b></p>
        ";

        $mail->send();

        return true;

    } catch (Exception $e) {
        return false;
    }
}
?>