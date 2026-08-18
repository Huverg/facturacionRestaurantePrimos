<?php
include("../conexion.php");

// Consulta de meseros
$meseros = $conexion->query("SELECT * FROM mesero");

include("../includes/header.php");
?>


    <h2 class="mb-4">Meseros</h2>
    <a href="crearMesero.php" class="btn btn-success mb-3">Agregar nuevo mesero</a>
      <table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $meseros->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['idmesero'] ?></td>
                <td><?= $row['nombre'] ?></td>
                <td>
                    <a href="editarMesero.php?idmesero=<?= $row['idmesero'] ?>" class="btn btn-warning btn-sm">Editar</a>
                    <form action="controlMesero.php" method="POST" style="display:inline;">
                        <input type="hidden" name="idmesero" value="<?= $row['idmesero'] ?>">
                        <button type="submit" name="accion" value="eliminar"class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
    <br>
    <a href="../index.php" class="btn btn-secondary mt-3">Regresar al Menú</a>

<?php include("../includes/footer.php"); ?>
