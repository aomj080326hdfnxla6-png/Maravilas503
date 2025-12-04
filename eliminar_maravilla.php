<?php
require "conexion.php";

$nombre = $_POST['nombre'];

$sql = "DELETE FROM maravillas WHERE nombre=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $nombre);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "ok";
    } else {
        echo "no_encontrado";
    }
} else {
    echo "error";
}

$stmt->close();
$conn->close();
?>
