<?php
include("../conexion.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = $_POST['accion'];

    // Crear mesero
    if ($accion == "crear") {
        $nombre = $_POST['nombre'];
        $sql = "INSERT INTO mesero (nombre) VALUES ('$nombre')";
        $conexion->query($sql);
        header("Location: listarMeseros.php");
    }

    // Eliminar mesero
    if ($accion == "eliminar") {
        $id = $_POST['idmesero'];
        $sql = "DELETE FROM mesero WHERE idmesero=$id";
        $conexion->query($sql);
        header("Location: listarMeseros.php");
    }

    // Editar mesero
    if ($accion == "editar") {
        $id = $_POST['idmesero'];
        $nombre = $_POST['nombre'];
        $sql = "UPDATE mesero SET nombre='$nombre' WHERE idmesero=$id";
        $conexion->query($sql);
        header("Location: listarMeseros.php");
    }
}
?>
