<?php
$host = "localhost";
$puerto = 3308;
$bd = "restaurante_primos";
$usuario = "root";
$contrasenia = "";

// Instanciar conexión a la base de datos
$conexion = new mysqli($host, $usuario, $contrasenia, $bd, $puerto);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>
