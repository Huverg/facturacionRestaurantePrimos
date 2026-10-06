<?php
include("../conexion.php");       // Conexión a la BD
include("../includes/header.php"); // Encabezado común

// Carga las opciones que el usuario puede asociar a la nueva factura.
$clientes = $conexion->query("SELECT idcliente, nombre FROM cliente");
$meseros  = $conexion->query("SELECT idmesero, nombre FROM mesero");

// El precio viaja al navegador para mostrar subtotales; el servidor lo vuelve a consultar al guardar.
$productos = $conexion->query("SELECT id_producto, nombre_producto, precio FROM productos");
?>

<h2 class="mb-4">Nueva Factura</h2>

<!-- Formulario principal -->
<form action="controlFactura.php" method="POST">
    <input type="hidden" name="accion" value="crear">

    <!-- Cliente con datalist: permite escribir o elegir -->
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label">Cliente:</label>
            <input list="clientes" name="cliente_nombre" class="form-control" required>
            <datalist id="clientes">
                <?php while($c = $clientes->fetch_assoc()) { ?>
                    <option value="<?= $c['nombre'] ?>">
                <?php } ?>
            </datalist>
        </div>
        <div class="col-md-6">
              <label class="form-label">Correo del Cliente:</label>
              <input type="email" name="cliente_correo" class="form-control">
         </div>

        <!-- Mesero -->
        <div class="col-md-6">
            <label class="form-label">Mesero:</label>
            <select name="idmesero" class="form-select" required>
                <option value="">Seleccione un mesero</option>
                <?php while($m = $meseros->fetch_assoc()) { ?>
                    <option value="<?= $m['idmesero'] ?>"><?= $m['nombre'] ?></option>
                <?php } ?>
            </select>
        </div>
    </div>

    <!-- Fecha -->
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label">Fecha:</label>
            <input type="date" name="fecha" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>
    </div>

    <!-- JavaScript agrega una fila por producto; los nombres producto[] y cantidad[] llegan al controlador. -->
    <h5>Productos</h5>
    <table class="table table-bordered" id="tablaProductos">
        <thead class="table-dark">
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Subtotal</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <!-- Filas dinámicas -->
        </tbody>
    </table>
    <button type="button" class="btn btn-info mb-3" onclick="agregarProducto()">Agregar Producto</button>

    <!-- Totales de vista previa: el controlador no confía en estos campos enviados por el navegador. -->
    <div class="mt-4">
        <label>IVA (19%):</label>
        <input type="text" id="iva" class="form-control" readonly>

        <label>Impuesto al consumo (8%):</label>
        <input type="text" id="hipoconsumo" class="form-control" readonly>

        <label>Propina (10%):</label>
        <input type="text" id="propina" class="form-control" readonly>

        <label>Total:</label>
        <input type="text" id="total" class="form-control" readonly>
    </div>

    <!-- Botón único para guardar -->
    <button type="submit" class="btn btn-success mt-4">Guardar Factura</button>
</form>

<script>
// Agregar fila de producto
function agregarProducto() {
    let fila = `
        <tr>
            <td>
                <select name="producto[]" class="form-select" onchange="setPrecio(this)">
                    <option value="">Seleccione</option>
                    <?php 
                    $productos->data_seek(0); 
                    while($p = $productos->fetch_assoc()) { ?>
                        <option value="<?= $p['id_producto'] ?>" data-precio="<?= $p['precio'] ?>">
                            <?= $p['nombre_producto'] ?>
                        </option>
                    <?php } ?>
                </select>
            </td>
            <td><input type="number" name="cantidad[]" class="form-control" min="1" value="1" oninput="calcularTotales()"></td>
            <td><input type="number" name="precio_unitario[]" class="form-control" step="0.01" oninput="calcularTotales()"></td>
            <td><input type="text" name="subtotal[]" class="form-control" readonly></td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove();calcularTotales();">X</button></td>
        </tr>`;
    document.querySelector("#tablaProductos tbody").insertAdjacentHTML("beforeend", fila);
}

// Copia el precio del catálogo a la fila seleccionada para actualizar la vista previa.
function setPrecio(select) {
    let precio = select.options[select.selectedIndex].getAttribute("data-precio");
    let fila = select.closest("tr");
    fila.querySelector("input[name='precio_unitario[]']").value = precio;
    calcularTotales();
}

// Calcula subtotal, impuestos y propina únicamente para mostrarlos antes de guardar.
function calcularTotales() {
    let total = 0;
    let filas = document.querySelectorAll("#tablaProductos tbody tr");

    filas.forEach(fila => {
        let cantidad = parseFloat(fila.querySelector("input[name='cantidad[]']").value) || 0;
        let precio   = parseFloat(fila.querySelector("input[name='precio_unitario[]']").value) || 0;
        let subtotal = cantidad * precio;
        fila.querySelector("input[name='subtotal[]']").value = subtotal.toFixed(2);
        total += subtotal;
    });

    let iva = total * 0.19;
    let hipoconsumo = total * 0.08;
    let propina = total * 0.10;
    let totalFinal = total + iva + hipoconsumo + propina;

    document.getElementById("iva").value = iva.toFixed(2);
    document.getElementById("hipoconsumo").value = hipoconsumo.toFixed(2);
    document.getElementById("propina").value = propina.toFixed(2);
    document.getElementById("total").value = totalFinal.toFixed(2);
}
</script>

<a href="../index.php" class="btn btn-secondary mt-3">Regresar al Menú</a>

<?php include("../includes/footer.php"); ?>
