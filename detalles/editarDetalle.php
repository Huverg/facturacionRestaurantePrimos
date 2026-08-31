<?php
// editarDetalle.php - Formulario para editar un detalle existente
// Recibe el iddetalle por GET y carga los datos actuales

include("../conexion.php");

$id = $_GET['id'];
$sql = "SELECT * FROM detallepedido WHERE iddetalle = $id";
$resultado = $conexion->query($sql);
$detalle = $resultado->fetch_assoc();

// Obtener productos para el select
$productos = $conexion->query("SELECT id_producto, nombre_producto FROM productos");
?>
 <?php   include("../includes/header.php");?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Detalle</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h1>Editar Detalle</h1>
    <form action="controlDetalle.php" method="POST">
        <!-- Campo oculto para identificar el detalle -->
        <input type="hidden" name="iddetalle" value="<?php echo $detalle['iddetalle']; ?>">

        <div class="mb-3">
            <label for="idproducto" class="form-label">Producto</label>
            <select name="idproducto" class="form-select" required>
                <?php while($p = $productos->fetch_assoc()) { ?>
                    <option value="<?php echo $p['id_producto']; ?>"
                        <?php if($p['id_producto'] == $detalle['idproducto']) echo "selected"; ?>>
                        <?php echo $p['nombre_producto']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="cantidad" class="form-label">Cantidad</label>
            <input type="number" name="cantidad" class="form-control" value="<?php echo $detalle['cantidad']; ?>" required>
        </div>

        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" step="0.01" name="precio" class="form-control" value="<?php echo $detalle['precio']; ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
    </form>
</div>
</body>
</html>
<?php include("../includes/footer.php"); ?>