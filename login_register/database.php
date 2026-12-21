<?php

$hostName = "localhost";
// $dbUser = "peterca5_root";
$dbUser = "root";
$dbPassword = "";
// $dbPassword = "diogoJota20!";
$dbName = "peterca5_login_register";
$dbPort =3308;
$conn = mysqli_connect($hostName, $dbUser, $dbPassword, $dbName, $dbPort);
if (!$conn) {
    die("Something went wrong: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

?>
