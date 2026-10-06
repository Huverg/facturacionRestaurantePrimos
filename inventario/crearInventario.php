<?php
include("../conexion.php");
// Lista los productos del catálogo y muestra cuánto inventario tiene cada uno, si existe.
$productos = $conexion->query(
    'SELECT p.id_producto, p.nombre_producto,
            (SELECT i.cantidad FROM inventario i WHERE i.nombre_producto = p.nombre_producto ORDER BY i.id LIMIT 1) AS existencias
     FROM productos p ORDER BY p.nombre_producto'
);
include("../includes/header.php");
?>

<h2 class="mb-4">Agregar existencias</h2>
<!-- El usuario elige un producto existente y la cantidad que va a reponer. -->
<form action="controlInventario.php" method="POST" class="col-md-6">
    <div class="mb-3">
        <label for="id_producto" class="form-label">Producto</label>
        <select id="id_producto" name="id_producto" class="form-select" required>
            <option value="">Selecciona un producto</option>
            <?php while ($producto = $productos->fetch_assoc()) { ?>
                <option value="<?= (int) $producto['id_producto'] ?>">
                    <?= htmlspecialchars($producto['nombre_producto'], ENT_QUOTES, 'UTF-8') ?>
                    (existencias: <?= $producto['existencias'] === null ? 'sin registro' : (int) $producto['existencias'] ?>)
                </option>
            <?php } ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="cantidad" class="form-label">Cantidad a agregar</label>
        <input id="cantidad" type="number" name="cantidad" class="form-control" min="1" step="1" value="1" required>
    </div>
    <button type="submit" name="accion" value="agregar_existencias" class="btn btn-success">Agregar existencias</button>
    <a href="listarInventario.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include("../includes/footer.php"); ?>