<?php
include("../conexion.php");

$id = $_GET['idmesero'];
$result = $conexion->query("SELECT * FROM mesero WHERE idmesero=$id");

if ($result && $result->num_rows > 0) {
    $mesero = $result->fetch_assoc();
} else {
    echo "❌ Mesero no encontrado";
    exit;
}
?>
<?php   include("../includes/header.php");?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Mesero</title>
</head>
<body>
    <h2>Editar Mesero</h2>
    <form action="controlMesero.php" method="POST">
        <input type="hidden" name="idmesero" value="<?= $mesero['idmesero'] ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= $mesero['nombre'] ?>" required><br><br>

        <button type="submit" name="accion" value="editar">Actualizar</button>
    </form>
    <br>
    <a href="listarMeseros.php">Volver a la lista</a>
</body>
</html>
<?php include("../includes/footer.php"); ?>