<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Cliente</title>
    <?php
    // Incluye la cabecera común de la aplicación.
    include("../includes/header.php");
    ?>
</head>
<body>
    <h2>Registrar Cliente</h2>
    <!-- Envía nombre, correo y la acción crear al controlador del módulo. -->
    <form action="controlCliente.php" method="POST">
        <!-- Campo de texto para el nombre -->
        <label>Nombre:</label>
        <input type="text" name="nombre" required><br><br>
        
        <!-- Campo de texto para el correo -->
        <label>Correo:</label>
        <input type="email" name="correo" required><br><br>
        
        <!-- Botón que envía la acción "crear" -->
        <button type="submit" name="accion" value="crear">Guardar</button>
    </form>

    <!-- Enlace para volver a la lista de clientes -->
    <a href="listarClientes.php">Volver a la lista</a>
</body>
</html>
<!-- Incluye el pie común de la aplicación. -->
<?php include("../includes/footer.php"); ?>