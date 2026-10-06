<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Producto</title>
    <?php   include("../includes/header.php");?>
</head>
<body>
    <h2>Agregar Producto</h2>

    <!-- Envía nombre y precio al controlador, que inserta el producto en el catálogo. -->
    <form action="controlProducto.php" method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre_producto" required><br><br>

        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" required><br><br>

        <!-- Botón que envía la acción "crear" -->
        <button type="submit" name="accion" value="crear">Guardar</button>
    </form>

    <!-- Enlace para volver a la lista -->
    <br>
    <a href="listarProductos.php">Volver a la lista</a>
</body>
</html>
<?php include("../includes/footer.php"); ?>