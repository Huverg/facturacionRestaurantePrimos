<?php
// Incluimos la conexión a la base de datos
include("../conexion.php");

// Verificamos que el formulario haya enviado datos por POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = $_POST['accion']; // Recibimos la acción (crear, eliminar, editar)

    // Crear nuevo cliente
    if ($accion == "crear") {
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];
        // Insertamos en la tabla clientes
        $sql = "INSERT INTO cliente (nombre, correo) VALUES ('$nombre', '$correo')";
        $conexion->query($sql);
        // Redirigimos a la lista
        header("Location: listarClientes.php");
    }

    // Eliminar cliente
    if ($accion == "eliminar") {
        $id = $_POST['idcliente'];
        $sql = "DELETE FROM cliente WHERE idcliente=$id";
        $conexion->query($sql);
        header("Location: listarClientes.php");
    }

    // Editar cliente
    if ($accion == "editar") {
        $id = $_POST['idcliente'];
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];
        $sql = "UPDATE cliente SET nombre='$nombre', correo='$correo' WHERE idcliente=$id";
        $conexion->query($sql);
        header("Location: listarClientes.php");
    }
}
?>
