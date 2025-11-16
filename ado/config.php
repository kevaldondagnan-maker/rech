<?php
$host = "localhost";
$user = "u768714111_recharge";
$pass = "Ganesha@002255";
$dbname = "u768714111_recharge";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
