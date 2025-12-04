<?php
require "conexion.php";

$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$imagen = $_POST['imagen'];

$sql = "INSERT INTO maravillas (nombre, descripcion, imagen_url) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nombre, $descripcion, $imagen);

if ($stmt->execute()) {
    echo "ok";
} else {
    echo "error";
}

$stmt->close();
$conn->close();
?>
