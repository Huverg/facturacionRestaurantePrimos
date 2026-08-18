<?php
include("../conexion.php");
$productos = $conexion->query("SELECT * FROM productos");
include("../includes/header.php");
?>

<h2 class="mb-4">Productos</h2>
<a href="crearProducto.php" class="btn btn-success mb-3">Agregar nuevo producto</a>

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
        <?php while($row = $productos->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id_producto'] ?></td>
                <td><?= $row['nombre_producto'] ?></td>
                <td><?= $row['precio'] ?></td>
                <td>
                    <a href="editarProducto.php?id_producto=<?= $row['id_producto'] ?>" class="btn btn-warning btn-sm">Editar</a>
                    <form action="controlProducto.php" method="POST" style="display:inline;">
                        <input type="hidden" name="id_producto" value="<?= $row['id_producto'] ?>">
                        <button type="submit" name="accion" value="eliminar" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<a href="../index.php" class="btn btn-secondary mt-3">Regresar al Menú</a>

<?php include("../includes/footer.php"); ?>
