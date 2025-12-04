<?php
$host = "localhost";
$user = "root"; // tu usuario de MySQL
$pass = "";     // tu contraseña de MySQL
$db   = "maravilla";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error al conectar: " . $conn->connect_error);
}

mysqli_set_charset($conn, "utf8");
?>
