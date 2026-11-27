<?php
// crearDetalle.php - Formulario para crear un detalle de factura
// Este archivo muestra un formulario y envía los datos a controlDetalle.php

include("../conexion.php");

// Carga las facturas destino y el catálogo de productos disponibles.
$facturas = $conexion->query("SELECT idfactura FROM factura");
$productos = $conexion->query("SELECT id_producto, nombre_producto, precio FROM productos");
?>
 <?php   include("../includes/header.php");?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Detalle</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h1>Crear Detalle</h1>
    <!-- Envía el producto y su cantidad al controlador, que también descuenta el inventario. -->
    <form action="controlDetalle.php" method="POST">
        <div class="mb-3">
            <label for="idfactura" class="form-label">Factura</label>
            <select name="idfactura" class="form-select" required>
                <?php while($f = $facturas->fetch_assoc()) { ?>
                    <option value="<?php echo $f['idfactura']; ?>">
                        <?php echo "Factura #" . $f['idfactura']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
    <label for="producto" class="form-label">Producto</label>
    <select id="producto" name="idproducto" class="form-select" required>
        <?php while($p = $productos->fetch_assoc()) { ?>
            <option value="<?php echo $p['id_producto']; ?>" data-precio="<?php echo $p['precio']; ?>">
                <?php echo $p['nombre_producto']; ?>
            </option>
        <?php } ?>
    </select>
</div>


        <div class="mb-3">
            <label for="cantidad" class="form-label">Cantidad</label>
            <input type="number" name="cantidad" class="form-control" required>
        </div>

         <div class="mb-3">
        <label for="precio" class="form-label">Precio</label>
            <!-- Solo muestra el precio; el servidor vuelve a consultarlo antes de guardarlo. -->
        <input type="number" step="0.01" id="precio" name="precio" class="form-control" readonly>
    </div>
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>
<script>
// Actualiza el precio visible al cambiar producto; controlDetalle.php vuelve a consultar el precio al guardar.
document.getElementById('producto').addEventListener('change', function() {
    var precio = this.options[this.selectedIndex].getAttribute('data-precio');
    document.getElementById('precio').value = precio;
});
</script>

</body>
</html>
<?php include("../includes/footer.php"); ?>