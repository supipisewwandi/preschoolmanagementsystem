<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "preschool";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
