<?php
// Carga la conexión y consulta todos los meseros registrados.
include("../conexion.php");

// Consulta de meseros
$meseros = $conexion->query("SELECT * FROM mesero");

// Incluye la cabecera común de la aplicación.
include("../includes/header.php");
?>

<!-- Título y enlace para registrar un mesero nuevo. -->
    <h2 class="mb-4">Meseros</h2>
    <a href="crearMesero.php" class="btn btn-success mb-3">Agregar nuevo mesero</a>

    <!-- Tabla con los meseros recuperados de la base de datos. -->
      <table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <!-- Recorre cada mesero y crea una fila con sus datos y acciones. -->
        <?php while($row = $meseros->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['idmesero'] ?></td>
                <td><?= $row['nombre'] ?></td>
                <td>
                    <!-- Enlace para editar el mesero seleccionado. -->
                    <a href="editarMesero.php?idmesero=<?= $row['idmesero'] ?>" class="btn btn-warning btn-sm">Editar</a>
                    <!-- Formulario que solicita eliminar el mesero seleccionado. -->
                    <form action="controlMesero.php" method="POST" style="display:inline;">
                        <input type="hidden" name="idmesero" value="<?= $row['idmesero'] ?>">
                        <button type="submit" name="accion" value="eliminar"class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
    <br>
    <!-- Enlace para regresar al menú principal. -->
    <a href="../index.php" class="btn btn-secondary mt-3">Regresar al Menú</a>

<!-- Incluye el pie común de la aplicación. -->
<?php include("../includes/footer.php"); ?>
