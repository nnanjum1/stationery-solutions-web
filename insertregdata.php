<?php
include 'connect.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

// Function to send verification email
function sendemail_verify($username, $email, $verify_token)
{
    $mail = new PHPMailer(true);

    try {

        $mail->SMTPDebug = 0; // Turn off debugging in production
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'najmunnanjum121@gmail.com';
        $mail->Password   = 'iqxyglkbcvzionll';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;


        $mail->setFrom('najmunnanjum121@gmail.com', 'Stationery Solutions');
        $mail->addAddress($email, $username);


        $mail->isHTML(true);
        $mail->Subject = 'Email Verification - Stationery Solutions';

        $email_template = "
            <h2>Hello $username,</h2>
            <p>Thank you for registering.</p>
            <p>Please verify your email address by clicking the link below:</p>
            <a href='http://localhost/finalassignment/verify.php?token=$verify_token'>Verify Now</a>
        ";

        $mail->Body    = $email_template;
        $mail->AltBody = "Hello $username,\nPlease verify your email by visiting:\nhttp://localhost/finalassignment/verify.php?token=$verify_token";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}


$r_name = $_POST['username'];
$r_email = $_POST['email'];
$r_phone = $_POST['phone'];
$r_pass = $_POST['pass'];
$r_cpass = $_POST['cpass'];
$verify_token = md5(rand());


// $emailpattern = "/(cse|eee|bua|law)_\d{16}@lus\.ac\.bd/";
$emailpattern = "/^[a-zA-Z0-9._%+-]+@gmail\.com$/";
$phonepattern = "/(\+88)?01[3-9]\d{8}/";
$passwordpattern = "/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[\W_]).{8,}$/";

$duplicate = mysqli_query($connect, "SELECT * FROM `register` WHERE email='$r_email'");
if (strlen($r_name) < 2 || strlen($r_name) > 20) {
    echo "<script>alert('Username must be between 2-20 characters'); location.href='register.php';</script>";
} else if (!preg_match($emailpattern, $r_email)) {
    echo "<script>alert('Email is invalid'); location.href='register.php';</script>";
} else if (!preg_match($phonepattern, $r_phone)) {
    echo "<script>alert('Phone number is invalid'); location.href='register.php';</script>";
} else if (!preg_match($passwordpattern, $r_pass)) {
    echo "<script>alert('Password must be at least 8 characters and include uppercase, lowercase, number, and special character'); location.href='register.php';</script>";
} else if ($r_pass !== $r_cpass) {
    echo "<script>alert('Passwords do not match'); location.href='register.php';</script>";
} else if (mysqli_num_rows($duplicate) > 0) {
    echo "<script>alert('Email already exists'); location.href='register.php';</script>";
} else {
    $hashed_pass = password_hash($r_pass, PASSWORD_DEFAULT);

    $insertquery = "INSERT INTO `register`(`username`, `email`, `phone`, `password`, `verify_token`) 
                    VALUES ('$r_name','$r_email','$r_phone','$hashed_pass','$verify_token')";

    if (!mysqli_query($connect, $insertquery)) {
        die('Registration failed.');
    } else {
        if (sendemail_verify($r_name, $r_email, $verify_token)) {
            echo "<script>alert('Registration Successful! Please verify your email address.'); location.href='register.php';</script>";
        } else {
            echo "<script>alert('Registration successful, but failed to send verification email. Please try again later.'); location.href='register.php';</script>";
        }
    }
}
