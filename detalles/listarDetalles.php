<?php
include("../conexion.php");

// Une cada detalle con su factura y producto para mostrar nombres en vez de solo IDs.
$sql = "SELECT d.iddetalle, f.idfactura, p.nombre_producto AS producto, d.cantidad, d.precio
        FROM detallepedido d
        INNER JOIN factura f ON d.idfactura = f.idfactura
        INNER JOIN productos p ON d.idproducto = p.id_producto";

$resultado = $conexion->query($sql);
include("../includes/header.php");
?>


<div class="container mt-4">
    <h1>Listado de Detalles</h1>
    <!-- Abre el formulario para agregar una línea a una factura existente. -->
    <a href="crearDetalle.php" class="btn btn-primary mb-3">Agregar Detalle</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID Detalle</th>
                <th>ID Factura</th>
                <th>ID Producto</th>
                <th>Cantidad</th>
                <th>Precio unitario</th>
            </tr>
        </thead>
        <tbody>
            <!-- Cada fila representa un producto y cantidad incluidos en una factura. -->
            <?php while($fila = $resultado->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $fila['iddetalle']; ?></td>
                    <td><?php echo $fila['idfactura']; ?></td>
                    <td><?php echo $fila['producto']; ?></td>
                    <td><?php echo $fila['cantidad']; ?></td>
                    <td><?php echo number_format((float) $fila['precio'], 2, ',', '.'); ?></td>
                    <td>
                    <a href="editarDetalle.php?id=<?php echo $fila['iddetalle']; ?>" 
               class="btn btn-warning btn-sm">Editar</a>
            <a href="controlDetalle.php?eliminar=<?php echo $fila['iddetalle']; ?>" 
               class="btn btn-danger btn-sm" 
               onclick="return confirm('¿Seguro que deseas eliminar este detalle?');">
               Eliminar
            </a>
            </td>
                </tr>
                
            <?php } ?>
        </tbody>
    </table>
</div>
   <a href="../index.php" class="btn btn-secondary mt-3">Regresar al Menú</a>
   <?php
// Incluimos el footer
include("../includes/footer.php");
?>
