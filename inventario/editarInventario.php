<?php
include("../conexion.php");

// El parámetro id identifica la fila de inventario que se va a corregir.
$idInventario = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idInventario) {
    header('Location: listarInventario.php?estado=datos_invalidos');
    exit;
}

$stmt = $conexion->prepare(
    'SELECT id, nombre_producto, cantidad FROM inventario WHERE id = ?'
);
$stmt->bind_param('i', $idInventario);
$stmt->execute();
$registro = $stmt->get_result()->fetch_assoc();

if (!$registro) {
    header('Location: listarInventario.php?estado=datos_invalidos');
    exit;
}

include("../includes/header.php");
?>

<h2 class="mb-4">Editar inventario</h2>
<form action="controlInventario.php" method="POST" class="col-md-6">
    <input type="hidden" name="id" value="<?= (int) $registro['id'] ?>">
    <div class="mb-3">
        <label class="form-label">Producto</label>
        <!-- El nombre no se edita aquí: debe seguir coincidiendo con el catálogo de productos. -->
        <div class="form-control-plaintext"><?= htmlspecialchars($registro['nombre_producto'], ENT_QUOTES, 'UTF-8') ?></div>
    </div>
    <div class="mb-3">
        <label for="cantidad" class="form-label">Existencias</label>
        <input id="cantidad" type="number" name="cantidad" class="form-control" min="0" step="1" value="<?= (int) $registro['cantidad'] ?>" required>
    </div>
    <button type="submit" name="accion" value="editar" class="btn btn-primary">Actualizar</button>
    <a href="listarInventario.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include("../includes/footer.php"); ?>