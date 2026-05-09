<?php

$servername = "localhost";
$username = "root";
$password = "";
$databasename = "finalassignment";

$connect = mysqli_connect($servername, $username, $password, $databasename);


if (!$connect) {
    die("Connection failed:" . mysqli_connect_error());
} else {
    echo "<script>alert('Database Connected');</script>";
}
