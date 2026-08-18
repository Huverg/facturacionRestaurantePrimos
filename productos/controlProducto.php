<?php
// Incluir conexión a la base de datos
include("../conexion.php");

// Verificar si el formulario fue enviado por POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = $_POST['accion']; // Recibimos la acción (crear, eliminar, editar)

    // Crear producto
    if ($accion == "crear") {
        $nombre = $_POST['nombre_producto'];
        $precio = $_POST['precio'];

        // Ejecutar consulta
        $sql = "INSERT INTO productos (nombre_producto, precio) VALUES ('$nombre', '$precio')";
        if ($conexion->query($sql)) {
            echo "✅ Producto creado con éxito";
        } else {
            echo "❌ Error al crear: " . $conexion->error;
        }

        // Redirigir después de 2 segundos
        header("refresh:2;url=listarProductos.php");
    }

    // Eliminar producto
    if ($accion == "eliminar") {
        $id = $_POST['id_producto'];
        $sql = "DELETE FROM productos WHERE id_producto=$id";
        if ($conexion->query($sql)) {
            echo "✅ Producto eliminado con éxito";
        } else {
            echo "❌ Error al eliminar: " . $conexion->error;
        }
        header("refresh:2;url=listarProductos.php");
    }

    // Editar producto
    if ($accion == "editar") {
        $id = $_POST['id_producto'];
        $nombre = $_POST['nombre_producto'];
        $precio = $_POST['precio'];
        $sql = "UPDATE productos SET nombre_producto='$nombre', precio='$precio' WHERE id_producto=$id";
        if ($conexion->query($sql)) {
            echo "✅ Producto actualizado con éxito";
        } else {
            echo "❌ Error al actualizar: " . $conexion->error;
        }
        header("refresh:2;url=listarProductos.php");
    }
}
?>
