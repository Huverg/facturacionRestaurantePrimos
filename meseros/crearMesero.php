<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Mesero</title>
 <?php   include("../includes/header.php");?>
</head>
<body>
    <h2>Agregar Mesero</h2>
    <form action="controlMesero.php" method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre" required><br><br>

        <button type="submit" name="accion" value="crear">Guardar</button>
    </form>
    <br>
    <a href="listarMeseros.php">Volver a la lista</a>

</body>
</html>
<?php include("../includes/footer.php"); ?>