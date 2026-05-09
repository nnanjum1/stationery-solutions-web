<?php
include('connect.php');

if (isset($_POST['reset'])) {
    $token = mysqli_real_escape_string($connect, $_POST['token']);
    $newpass = mysqli_real_escape_string($connect, $_POST['newpass']);
    $confirmpass = mysqli_real_escape_string($connect, $_POST['confirmpass']);

    if ($newpass !== $confirmpass) {
        echo "<script>alert('Passwords do not match'); window.history.back();</script>";
        exit;
    }


    $hashedPassword = password_hash($newpass, PASSWORD_DEFAULT);

    $query = "SELECT * FROM register WHERE reset_token='$token' LIMIT 1";
    $result = mysqli_query($connect, $query);

    if (mysqli_num_rows($result) == 1) {
        $update = "UPDATE register 
           SET password='$hashedPassword', reset_token=NULL 
           WHERE reset_token='$token'";
        if (mysqli_query($connect, $update)) {
            echo "<script>alert('Password has been reset successfully'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Failed to reset password'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Invalid or expired token'); window.location='login.php';</script>";
    }
} else {
    header("Location: login.php");
    exit;
}
