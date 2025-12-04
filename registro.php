<?php
require "conexion.php";

$usuario = $_POST['usuario'] ?? '';
$password = $_POST['password'] ?? '';
$rol = "usuario";

if(empty($usuario) || empty($password)){
    echo "error";
    exit;
}

$password_encriptada = hash("sha256", $password);

// Verificar si existe
$sql = "SELECT * FROM usuarios WHERE usuario=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    echo "existe";
} else {
    $sql = "INSERT INTO usuarios (usuario, password, rol) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $usuario, $password_encriptada, $rol);
    if($stmt->execute()){
        echo "ok";
    } else {
        echo "error";
    }
}

$stmt->close();
$conn->close();
?>
