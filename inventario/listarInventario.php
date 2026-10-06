<?php
include("../conexion.php");

// Obtiene las filas que se mostrarán en la tabla principal de Inventario.
$inventario = $conexion->query('SELECT id, nombre_producto, cantidad FROM inventario ORDER BY nombre_producto');

// Traduce el estado de la operación recibido por URL a un mensaje visible.
$mensajes = [
    'agregado' => 'Existencias agregadas correctamente.',
    'actualizado' => 'Registro de inventario actualizado.',
    'eliminado' => 'Registro de inventario eliminado.',
    'producto_facturado' => 'No se puede eliminar: este producto tiene ventas registradas.',
    'datos_invalidos' => 'Revisa los datos ingresados e inténtalo de nuevo.',
    'accion_invalida' => 'La acción solicitada no es válida.',
    'error' => 'No se pudo completar la operación.'
];
$estado = $_GET['estado'] ?? '';

include("../includes/header.php");
?>

<h2 class="mb-4">Inventario</h2>
<?php if (isset($mensajes[$estado])) { ?>
    <div class="alert <?= in_array($estado, ['agregado', 'actualizado', 'eliminado'], true) ? 'alert-success' : 'alert-danger' ?>" role="alert">
        <?= htmlspecialchars($mensajes[$estado], ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php } ?>

<div class="d-flex justify-content-between mb-3">
    <a href="crearInventario.php" class="btn btn-success">Agregar al inventario</a>
    <a href="../index.php" class="btn btn-secondary">Regresar al menú</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Producto</th>
                <th>Existencias</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <!-- Cada fila representa un producto y su cantidad disponible. -->
            <?php while ($row = $inventario->fetch_assoc()) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['nombre_producto'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= (int) $row['cantidad'] ?></td>
                    <td>
                        <a href="editarInventario.php?id=<?= (int) $row['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <form action="controlInventario.php" method="POST" class="d-inline">
                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                            <button type="submit" name="accion" value="eliminar" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include("../includes/footer.php"); ?>