<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

include('connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];


    $sql = "SELECT * FROM register WHERE email = '$email'";
    $result = mysqli_query($connect, $sql);

    if (mysqli_num_rows($result) > 0) {

        $token = bin2hex(random_bytes(50));

        $update = "UPDATE register SET reset_token='$token' WHERE email='$email'";
        mysqli_query($connect, $update);


        $mail = new PHPMailer(true);
        try {
            $mail->SMTPDebug  = 2;
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'najmunnanjum121@gmail.com';
            $mail->Password   = 'iqxyglkbcvzionll';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;

            $mail->setFrom('najmunnanjum121@gmail.com', 'Stationery Solutions');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Reset your password';
            $mail->Body    = "Click here to reset: <a href='http://localhost/finalassignment/resetpassword.php?token=$token'>Reset Password</a>";

            $mail->send();
            echo "<script>alert('Password reset link sent.'); window.location='login.php';</script>";
        } catch (Exception $e) {
            echo "<pre>Mailer Error: {$mail->ErrorInfo}</pre>";
            exit;
        }
    } else {
        echo "<script>alert('Email not found.'); window.location='forgotpassword.php';</script>";
    }
}
