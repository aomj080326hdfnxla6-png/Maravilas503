<?php
require "conexion.php";

$sql = "SELECT * FROM maravillas ORDER BY id ASC";
$result = $conn->query($sql);

$maravillas = array();

while ($row = $result->fetch_assoc()) {
    $maravillas[] = $row;
}

echo json_encode($maravillas);

$conn->close();
?>
