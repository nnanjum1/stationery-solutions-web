<?php

session_start();
if (isset($_POST['login'])) {
    include 'connect.php';

    $l_email = mysqli_real_escape_string($connect, $_POST['email']);
    $l_pass = $_POST['pass'];

    $admin_email = 'admin@stationery.com';
    $admin_password = 'Admin@123';

    if (empty($l_email) || empty($l_pass)) {
        echo "<script>alert('All fields are required'); location.href='login.php';</script>";
    } else if ($l_email === $admin_email && $l_pass === $admin_password) {
        $_SESSION['admin'] = true;
        $_SESSION['admin_email'] = $admin_email;
        echo "<script>alert('Welcome, Admin!'); location.href='admin_dashboard.php';</script>";
    } else {
        $check = mysqli_query($connect, "SELECT * FROM `register` WHERE email='$l_email' LIMIT 1");

        if (mysqli_num_rows($check) > 0) {
            $user = mysqli_fetch_assoc($check);

            if ($user['verified'] == 1) {

                if (password_verify($l_pass, $user['password'])) {
                    $_SESSION['uemail'] = $user['email'];
                    echo "<script>location.href='index.php'</script>";
                } else {
                    echo "<script>alert('Incorrect password'); location.href='login.php';</script>";
                }
            } else {
                echo "<script>alert('Please verify your email before logging in.'); location.href='login.php';</script>";
            }
        } else {
            echo "<script>alert('No account found with this email'); location.href='login.php';</script>";
        }
    }
}
