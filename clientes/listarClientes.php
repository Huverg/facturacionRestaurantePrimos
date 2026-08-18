<?php
// Incluimos la conexión
include("../conexion.php");
// Consultamos todos los clientes
$result = $conexion->query("SELECT * FROM cliente");

// Incluimos el header
include("../includes/header.php");
?>

<h2 class="mb-4">Clientes Registrados</h2>
<!-- Enlace para crear un nuevo cliente -->
<a href="crearCliente.php" class="btn btn-success mb-3">Nuevo Cliente</a>

<!-- Tabla que muestra los clientes -->
<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>ID</th><th>Nombre</th><th>Correo</th><th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['idcliente'] ?></td>
                <td><?= $row['nombre'] ?></td>
                <td><?= $row['correo'] ?></td>
                <td>
                    <!-- Formulario para eliminar -->
                    <form action="controlCliente.php" method="POST" style="display:inline;">
                        <input type="hidden" name="idcliente" value="<?= $row['idcliente'] ?>">
                        <button type="submit" name="accion" value="eliminar" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                    
                    <!-- Formulario para editar -->
                    <form action="editarCliente.php" method="GET" style="display:inline;">
                        <input type="hidden" name="idcliente" value="<?= $row['idcliente'] ?>">
                        <button type="submit" class="btn btn-primary btn-sm">Editar</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<!-- Enlace para regresar al menú principal -->
<a href="../index.php" class="btn btn-secondary mt-3">Regresar al Menú</a>

<?php
// Incluimos el footer
include("../includes/footer.php");
?>
