<?php
use PHPMailer\PHPMailer\PHPMailer;

class Mailer {
    public function sendOtp($email, $otp){
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = $_ENV["MAIL_HOST"];
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV["MAIL_USER"];
        $mail->Password = $_ENV["MAIL_PASS"];
        $mail->SMTPSecure = "ssl";
        $mail->Port = $_ENV["MAIL_PORT"];

        $mail->setFrom($_ENV["MAIL_USER"], "PAMATA");
        $mail->addAddress($email);

        $mail->Subject = "Kode OTP Anda";
        $mail->Body = "Kode OTP anda adalah: $otp (berlaku 5 menit)";

        return $mail->send();
    }
        public function sendResetPassword($email, $link){
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = $_ENV["MAIL_HOST"];
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV["MAIL_USER"];
        $mail->Password = $_ENV["MAIL_PASS"];
        $mail->SMTPSecure = "ssl";
        $mail->Port = $_ENV["MAIL_PORT"];

        $mail->setFrom($_ENV["MAIL_USER"], "PAMATA");
        $mail->addAddress($email);

        $mail->Subject = "Reset Password PAMATA";
        $mail->Body = "Klik link berikut untuk mengatur ulang password:\n\n$link\n\nLink berlaku 15 menit.";

        return $mail->send();
    }

}
