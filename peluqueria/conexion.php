<?php
$host = "localhost";
$user = "root";
$pass = "1234";
$db = "dvbeaber";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>