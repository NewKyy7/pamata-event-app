<?php
require "../src/config/env.php";
require "../vendor/autoload.php";

$mail = new PHPMailer\PHPMailer\PHPMailer();

$mail->isSMTP();
$mail->Host = $_ENV['MAIL_HOST'];
$mail->SMTPAuth = true;
$mail->Username = $_ENV['MAIL_USER'];
$mail->Password = $_ENV['MAIL_PASS'];
$mail->SMTPSecure = "ssl";
$mail->Port = 465;

$mail->setFrom($_ENV['MAIL_USER'], 'TEST');
$mail->addAddress($_ENV['MAIL_USER']);
$mail->Subject = "TEST EMAIL";
$mail->Body = "TESTING EMAIL";

if ($mail->send()) {
    echo "BERHASIL!";
} else {
    echo "GAGAL: " . $mail->ErrorInfo;
}
