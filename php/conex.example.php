<?php
$dbhost = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "animezi";

$conn = mysqli_connect($dbhost, $dbusername, $dbpassword, $dbname);

if (!$conn) {
    die("No hay conexion:" . mysqli_connect_error());
}

?>
