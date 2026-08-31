<?php
// Incluir conexión
include("../conexion.php");

// Recibir el ID desde la URL
$id = $_GET['id_producto'];

// Consultar el producto por ID
$result = $conexion->query("SELECT * FROM productos WHERE id_producto=$id");

// Validar si existe el producto
if ($result && $result->num_rows > 0) {
    $producto = $result->fetch_assoc();
} else {
    echo "❌ Producto no encontrado";
    exit; // Detener ejecución si no existe
}
?>
<?php   include("../includes/header.php");?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
</head>
<body>
    <h2>Editar Producto</h2>

    <!-- Formulario con datos cargados -->
    <form action="controlProducto.php" method="POST">
        <input type="hidden" name="id_producto" value="<?= $producto['id_producto'] ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre_producto" value="<?= $producto['nombre_producto'] ?>" required><br><br>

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
<?php include("../includes/footer.php"); ?>