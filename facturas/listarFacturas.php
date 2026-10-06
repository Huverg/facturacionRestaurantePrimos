<?php
include("../conexion.php");

// Une cada factura con los nombres de cliente y mesero para mostrar una lista legible.
$sql = "SELECT f.idfactura, f.fecha, c.nombre AS cliente, m.nombre AS mesero
        FROM factura f
        INNER JOIN cliente c ON f.idcliente = c.idcliente
        INNER JOIN mesero m ON f.idmesero = m.idmesero";
$facturas = $conexion->query($sql);

include("../includes/header.php");
?>

<h2 class="mb-4">Facturas</h2>
<!-- Abre el formulario para registrar una factura nueva. -->
<a href="crearFactura.php" class="btn btn-success mb-3">Nueva factura</a>

<table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Fecha</th>
            <th>Cliente</th>
            <th>Mesero</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $facturas->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['idfactura'] ?></td>
                <td><?= $row['fecha'] ?></td>
                <td><?= $row['cliente'] ?></td>
                <td><?= $row['mesero'] ?></td>
                <td>
                    <!-- Cada acción utiliza el ID para abrir, borrar o imprimir esta factura. -->
                    <a href="editarFactura.php?idfactura=<?= $row['idfactura'] ?>" class="btn btn-warning btn-sm">Editar</a>

                    <!-- Botón Eliminar -->
                    <form action="controlFactura.php" method="POST" style="display:inline;">
                        <input type="hidden" name="idfactura" value="<?= $row['idfactura'] ?>">
                        <button type="submit" name="accion" value="eliminar" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>

                    <!-- ✅ Nuevo botón Imprimir -->
                    <a href="imprimirFactura.php?idfactura=<?= $row['idfactura'] ?>" class="btn btn-info btn-sm">Imprimir</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<a href="../index.php" class="btn btn-secondary mt-3">Regresar al Menú</a>

<?php include("../includes/footer.php"); ?>
