<?php
session_start();
require "conexion.php";

$usuario = $_POST['usuario'] ?? '';
$password = $_POST['password'] ?? '';
$tipo = $_POST['tipo'] ?? 'cliente';

if(empty($usuario) || empty($password)){
    echo "error";
    exit;
}

$password_encriptada = hash("sha256", $password);

$sql = "SELECT * FROM usuarios WHERE usuario=? AND password=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $usuario, $password_encriptada);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 1){
    $fila = $result->fetch_assoc();

    // Guardar sesión
    $_SESSION['usuario'] = $fila['usuario'];
    $_SESSION['rol'] = $fila['rol'];

    if($tipo === "cliente"){
        if($fila['rol'] === "usuario") echo "usuario";
        else echo "no_admin_en_cliente";
    }
    else if($tipo === "admin"){
        if($fila['rol'] === "admin") echo "admin";
        else echo "no_es_admin";
    }

} else {
    echo "error";
}

$stmt->close();
$conn->close();
?>
