<?php
session_start();

if(isset($_SESSION['usuario'])){
    echo json_encode([
        "estado" => "ok",
        "usuario" => $_SESSION['usuario'],
        "rol" => $_SESSION['rol']
    ]);
} else {
    echo json_encode(["estado" => "none"]);
}
