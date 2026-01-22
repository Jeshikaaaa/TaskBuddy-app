<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "taskbuddy";

$conn = mysqli_connect($host, $username, $password, $db);

if (!$conn) {
    die("Database connection failed");
}
?>
