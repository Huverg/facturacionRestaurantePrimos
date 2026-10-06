<?php
// Incluir conexión
include("../conexion.php");

// El enlace de la lista envía el ID del producto que se quiere editar.
$id = $_GET['id_producto'];

// Carga los valores actuales para mostrarlos en el formulario.
$result = $conexion->query("SELECT * FROM productos WHERE id_producto=$id");

// Validar si existe el producto
if ($result && $result->num_rows > 0) {
    $producto = $result->fetch_assoc();
} else {
    echo "❌ Producto no encontrado";
    exit; // Detener ejecución si no existe
}
?>
<?php
// Incluye la cabecera común de la aplicación.
include("../includes/header.php");
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
</head>
<body>
    <!-- Muestra el título de la pantalla de edición. -->
    <h2>Editar Producto</h2>

    <!-- Al enviar, el controlador recibe el ID junto con los nuevos valores. -->
    <form action="controlProducto.php" method="POST">
        <!-- Conserva el ID para que el controlador sepa qué producto actualizar. -->
        <input type="hidden" name="id_producto" value="<?= $producto['id_producto'] ?>">

        <!-- Campo editable para el nombre actual del producto. -->
        <label>Nombre:</label>
        <input type="text" name="nombre_producto" value="<?= $producto['nombre_producto'] ?>" required><br><br>

        <!-- Campo editable para el precio actual del producto. -->
        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" value="<?= $producto['precio'] ?>" required><br><br>

        <!-- Botón que envía la acción "editar" -->
        <button type="submit" name="accion" value="editar">Actualizar</button>
    </form>

    <!-- Enlace para volver a la lista -->
    <br>
    <a href="listarProductos.php">Volver a la lista</a>
</body>
</html>
<!-- Incluye el pie común de la aplicación. -->
<?php include("../includes/footer.php"); ?>