<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Mesero</title>
    <?php
    // Incluye la cabecera común de la aplicación.
    include("../includes/header.php");
    ?>
</head>
<body>
    <!-- Título de la pantalla para registrar un mesero. -->
    <h2>Agregar Mesero</h2>

    <!-- Formulario que envía los datos al controlador de meseros. -->
    <form action="controlMesero.php" method="POST">
        <!-- Campo obligatorio para introducir el nombre del mesero. -->
        <label>Nombre:</label>
        <input type="text" name="nombre" required><br><br>

        <!-- Envía la acción de creación al controlador. -->
        <button type="submit" name="accion" value="crear">Guardar</button>
    </form>

    <!-- Enlace para regresar al listado de meseros. -->
    <br>
    <a href="listarMeseros.php">Volver a la lista</a>

</body>
</html>
<!-- Incluye el pie común de la aplicación. -->
<?php include("../includes/footer.php"); ?>