<?php
include("../conexion.php");

// Consulta: traemos el detalle con su factura y producto
$sql = "SELECT d.iddetalle, f.idfactura, p.nombre_producto AS producto, d.cantidad, d.precio
        FROM detallepedido d
        INNER JOIN factura f ON d.idfactura = f.idfactura
        INNER JOIN productos p ON d.idproducto = p.id_producto";

$resultado = $conexion->query($sql);
include("../includes/header.php");
?>


<div class="container mt-4">
    <h1>Listado de Detalles</h1>
    <a href="crearDetalle.php" class="btn btn-primary mb-3">Agregar Detalle</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID Detalle</th>
                <th>ID Factura</th>
                <th>ID Producto</th>
                <th>Cantidad</th>
                <th>Precio</th>
            </tr>
        </thead>
        <tbody>
            <?php while($fila = $resultado->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $fila['iddetalle']; ?></td>
                    <td><?php echo $fila['idfactura']; ?></td>
                    <td><?php echo $fila['producto']; ?></td>
                    <td><?php echo $fila['cantidad']; ?></td>
                    <td><?php echo $fila['precio']; ?></td>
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
