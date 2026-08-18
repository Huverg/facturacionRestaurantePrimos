<?php
$host = "localhost: 3308";
$bd = "restaurante_primos";
$usuario = "root";
$contrasenia = "";

// Instanciar conexión a la base de datos
$conexion = new mysqli($host, $usuario, $contrasenia, $bd);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
} 
?>
