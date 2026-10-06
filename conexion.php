<?php
// Datos de conexión local usados por las páginas del sistema.
$host = "localhost";
$puerto = 3308;
$bd = "restaurante_primos";
$usuario = "root";
$contrasenia = "";

// Crea el objeto compartido que los módulos usan para consultar y modificar MySQL.
$conexion = new mysqli($host, $usuario, $contrasenia, $bd, $puerto);

// Detiene la página si MySQL no está disponible o los datos de conexión son incorrectos.
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Mantiene acentos y caracteres especiales correctamente al leer o guardar texto.
$conexion->set_charset("utf8mb4");
?>
