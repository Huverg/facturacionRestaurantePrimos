<?php
// Incluimos la conexión
include("../conexion.php");
// El ID llega desde la lista y se usa para cargar el cliente que se editará.
$id = $_GET['idcliente'];
// Busca una sola fila para precargar sus valores en el formulario.
$result = $conexion->query("SELECT * FROM cliente WHERE idcliente=$id");
$cliente = $result->fetch_assoc();
?>
<?php include("../includes/header.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>
</head>
<body>
    <h2>Editar Cliente</h2>
    <!-- Envía los nuevos datos y el ID oculto para que el controlador actualice la fila correcta. -->
    <form action="controlCliente.php" method="POST">
        <!-- Campo oculto con el ID del cliente -->
        <input type="hidden" name="idcliente" value="<?= $cliente['idcliente'] ?>">
        
        <!-- Campo para nombre -->
        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= $cliente['nombre'] ?>" required><br><br>
        
        <!-- Campo para correo -->
        <label>Correo:</label>
        <input type="email" name="correo" value="<?= $cliente['correo'] ?>" required><br><br>
        
        <!-- Botón para actualizar -->
        <button type="submit" name="accion" value="editar">Actualizar</button>
    </form>

    <!-- Enlace para volver a la lista -->
    <a href="listarClientes.php">Volver a la lista</a>
</body>
</html>
<?php include("../includes/footer.php"); ?>
