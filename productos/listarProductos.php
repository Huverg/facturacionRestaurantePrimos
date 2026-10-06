<?php
// Carga la conexión a la base de datos y obtiene todos los productos.
include("../conexion.php");
// Consulta los datos que se mostrarán en la tabla del catálogo.
$productos = $conexion->query("SELECT * FROM productos");

// Incluye la cabecera común de la aplicación.
include("../includes/header.php");
?>

<!-- Título y enlace para registrar un producto nuevo. -->
<h2 class="mb-4">Productos</h2>
<div class="d-flex justify-content-between mb-3">
  <a href="crearProducto.php" class="btn btn-success">Agregar nuevo producto</a>  
</div>
<!-- Enlace para volver al menú principal. -->
<a href="../index.php" class="btn btn-secondary">Regresar al Menú</a>


<!-- Tabla que muestra los productos recuperados de la base de datos. -->
<table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <!-- Recorre cada producto y crea una fila con sus datos y acciones. -->
        <?php while($row = $productos->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id_producto'] ?></td>
                <td><?= $row['nombre_producto'] ?></td>
                <td><?= $row['precio'] ?></td>
                <td>
                    <!-- Envía el identificador del producto a la pantalla de edición. -->
                    <a href="editarProducto.php?id_producto=<?= $row['id_producto'] ?>" class="btn btn-warning btn-sm">Editar</a>
                    <!-- Envía el identificador y la acción de eliminación al controlador. -->
                    <!-- El controlador recibe ambos datos por POST para identificar qué borrar. -->
                    <form action="controlProducto.php" method="POST" style="display:inline;">
                        <input type="hidden" name="id_producto" value="<?= $row['id_producto'] ?>">
                        <button type="submit" name="accion" value="eliminar" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>


<?php include("../includes/footer.php"); ?>
