<?php
include 'connect.php';

if (isset($_GET['token'])) {
    $token = mysqli_real_escape_string($connect, $_GET['token']);

    $verify_query = "SELECT * FROM `register` WHERE verify_token='$token' LIMIT 1";
    $verify_query_run = mysqli_query($connect, $verify_query);

    if (mysqli_num_rows($verify_query_run) > 0) {
        $row = mysqli_fetch_assoc($verify_query_run);
        $is_verified = $row['verified'];

        if ($is_verified == 0) {
            $update_query = "UPDATE `register` SET verified=1, verify_token=NULL WHERE verify_token='$token' LIMIT 1";
            $update_query_run = mysqli_query($connect, $update_query);

            if ($update_query_run) {
                echo "<script>alert('Email has been successfully verified. You can now log in.');</script>";
                echo "<script>location.href='login.php'</script>";
            } else {
                echo "<script>alert('Verification failed. Try again later.');</script>";
                echo "<script>location.href='register.php'</script>";
            }
        } else {
            echo "<script>alert('Email is already verified. Please log in.');</script>";
            echo "<script>location.href='login.php'</script>";
        }
    } else {
        echo "<script>alert('Invalid verification token.');</script>";
        echo "<script>location.href='register.php'</script>";
    }
} else {
    echo "<script>alert('Access not allowed.');</script>";
    echo "<script>location.href='login.php'</script>";
}
