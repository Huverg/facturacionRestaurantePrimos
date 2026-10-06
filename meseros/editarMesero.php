<?php
// Carga la conexión a la base de datos.
include("../conexion.php");

// Recibe desde la URL el identificador del mesero que se va a editar.
$id = $_GET['idmesero'];

// Consulta los datos del mesero seleccionado.
$result = $conexion->query("SELECT * FROM mesero WHERE idmesero=$id");

// Verifica que el mesero exista antes de mostrar el formulario.
if ($result && $result->num_rows > 0) {
    $mesero = $result->fetch_assoc();
} else {
    // Detiene la página si no se encuentra ningún mesero con ese ID.
    echo "❌ Mesero no encontrado";
    exit;
}
?>
<?php
// Incluye la cabecera común de la aplicación.
include("../includes/header.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Mesero</title>
</head>
<body>
    <!-- Título de la pantalla de edición. -->
    <h2>Editar Mesero</h2>

    <!-- Formulario que envía los cambios al controlador de meseros. -->
    <form action="controlMesero.php" method="POST">
        <!-- Conserva el ID para identificar el registro que se actualizará. -->
        <input type="hidden" name="idmesero" value="<?= $mesero['idmesero'] ?>">

        <!-- Campo con el nombre actual del mesero. -->
        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= $mesero['nombre'] ?>" required><br><br>

        <!-- Envía la acción de actualización al controlador. -->
        <button type="submit" name="accion" value="editar">Actualizar</button>
    </form>

    <!-- Enlace para regresar al listado de meseros. -->
    <br>
    <a href="listarMeseros.php">Volver a la lista</a>
</body>
</html>
<!-- Incluye el pie común de la aplicación. -->
<?php include("../includes/footer.php"); ?>