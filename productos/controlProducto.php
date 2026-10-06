<?php
// Incluir conexión a la base de datos
include("../conexion.php");

// Este archivo recibe los formularios de crear, eliminar y editar productos.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = $_POST['accion']; // Recibimos la acción (crear, eliminar, editar)

    // Crear un artículo del catálogo con su nombre y precio de venta.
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

    // Eliminar el artículo identificado por el formulario de la lista.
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

    // Editar también actualiza el nombre asociado al inventario.
    if ($accion == "editar") {
        $id = filter_input(INPUT_POST, 'id_producto', FILTER_VALIDATE_INT);
        $nombre = trim($_POST['nombre_producto'] ?? '');
        $precio = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);

        // Rechaza datos incompletos o fuera de los límites antes de consultar la base de datos.
        if (!$id || $nombre === '' || mb_strlen($nombre) > 100 || $precio === false || $precio === null || $precio < 0) {
            exit('Los datos del producto no son válidos.');
        }

        $conexion->begin_transaction();
        try {
            // Bloquea la fila y conserva el nombre anterior para encontrar su inventario.
            $buscar = $conexion->prepare('SELECT nombre_producto FROM productos WHERE id_producto = ? FOR UPDATE');
            $buscar->bind_param('i', $id);
            $buscar->execute();
            $productoAnterior = $buscar->get_result()->fetch_assoc();
            $buscar->close();

            if (!$productoAnterior) {
                throw new InvalidArgumentException('Producto no encontrado.');
            }

            // Cambia nombre y precio usando parámetros, no concatenando datos del formulario al SQL.
            $actualizar = $conexion->prepare(
                'UPDATE productos SET nombre_producto = ?, precio = ? WHERE id_producto = ?'
            );
            $actualizar->bind_param('sdi', $nombre, $precio, $id);
            $actualizar->execute();
            $actualizar->close();

            // Inventario se relaciona por nombre, por eso se renombra en la misma transacción.
            $actualizarInventario = $conexion->prepare(
                'UPDATE inventario SET nombre_producto = ? WHERE nombre_producto = ?'
            );
            $actualizarInventario->bind_param('ss', $nombre, $productoAnterior['nombre_producto']);
            $actualizarInventario->execute();
            $actualizarInventario->close();

            $conexion->commit();
            echo "✅ Producto actualizado con éxito";
        } catch (Throwable $error) {
            // Si falla cualquiera de las dos actualizaciones, ambas se cancelan.
            $conexion->rollback();
            echo "❌ Error al actualizar el producto.";
        }
        header("refresh:2;url=listarProductos.php");
    }
}
?>
