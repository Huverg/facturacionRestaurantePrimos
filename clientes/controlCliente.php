<?php
// Incluimos la conexión a la base de datos.
include("../conexion.php");

// Este controlador recibe los formularios y ejecuta la operación indicada por "accion".
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = $_POST['accion']; // Recibimos la acción (crear, eliminar, editar)

    // Crear: toma el nombre y correo enviados por el formulario y agrega una fila.
    if ($accion == "crear") {
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];
        // Insertamos en la tabla clientes
        $sql = "INSERT INTO cliente (nombre, correo) VALUES ('$nombre', '$correo')";
        $conexion->query($sql);
        // Redirigimos a la lista
        header("Location: listarClientes.php");
    }

    // Eliminar: usa el ID oculto enviado desde la lista para identificar al cliente.
    if ($accion == "eliminar") {
        $id = $_POST['idcliente'];
        $sql = "DELETE FROM cliente WHERE idcliente=$id";
        $conexion->query($sql);
        header("Location: listarClientes.php");
    }

    // Editar: reemplaza los datos del cliente cuyo ID conserva el formulario.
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
