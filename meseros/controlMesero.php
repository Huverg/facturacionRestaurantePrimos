<?php
// Recibe los formularios del módulo y comparte la conexión con la base de datos.
include("../conexion.php");

// Solo procesa cambios enviados desde un formulario por POST.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // El botón presionado indica qué operación debe ejecutar el controlador.
    $accion = $_POST['accion'];

    // Crear: agrega un nuevo nombre a la tabla de meseros.
    if ($accion == "crear") {
        $nombre = $_POST['nombre'];
        $sql = "INSERT INTO mesero (nombre) VALUES ('$nombre')";
        $conexion->query($sql);
        header("Location: listarMeseros.php");
    }

    // Eliminar: usa el ID oculto que envía el listado para elegir la fila.
    if ($accion == "eliminar") {
        $id = $_POST['idmesero'];
        $sql = "DELETE FROM mesero WHERE idmesero=$id";
        $conexion->query($sql);
        header("Location: listarMeseros.php");
    }

    // Editar: actualiza el nombre del mesero cuyo ID conserva el formulario.
    if ($accion == "editar") {
        $id = $_POST['idmesero'];
        $nombre = $_POST['nombre'];
        $sql = "UPDATE mesero SET nombre='$nombre' WHERE idmesero=$id";
        $conexion->query($sql);
        header("Location: listarMeseros.php");
    }
}
?>
