<?php
include("../conexion.php");       // Conexión a la BD
include("../includes/header.php"); // Encabezado común

// Carga las opciones que el usuario puede asociar a la nueva factura.
$clientes = $conexion->query("SELECT idcliente, nombre FROM cliente");
$meseros  = $conexion->query("SELECT idmesero, nombre FROM mesero");

// Consulta el stock junto con el precio para mostrar disponibilidad; el controlador valida el stock al guardar.
$productos = $conexion->query(
    "SELECT p.id_producto, p.nombre_producto, p.precio,
            COALESCE(SUM(i.cantidad), 0) AS stock
     FROM productos p
     LEFT JOIN inventario i ON i.nombre_producto = p.nombre_producto
     GROUP BY p.id_producto, p.nombre_producto, p.precio
     ORDER BY p.nombre_producto"
);
?>

<main class="invoice-page py-3">
    <h2 class="mb-3">Nueva factura</h2>

    <!-- El formulario calcula una vista previa; el controlador vuelve a validar todo en el servidor. -->
    <form id="formFactura" action="controlFactura.php" method="POST" class="invoice-card invoice-form">
        <input type="hidden" name="accion" value="crear">

        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-3">
                <label for="clienteNombre" class="form-label">Cliente</label>
                <input id="clienteNombre" list="clientes" name="cliente_nombre" class="form-control" required>
                <datalist id="clientes">
                    <?php while ($c = $clientes->fetch_assoc()) { ?>
                        <option value="<?= htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                    <?php } ?>
                </datalist>
            </div>
            <div class="col-md-6 col-xl-3">
                <label for="clienteCorreo" class="form-label">Correo del cliente</label>
                <input id="clienteCorreo" type="email" name="cliente_correo" class="form-control">
            </div>
            <div class="col-md-6 col-xl-3">
                <label for="mesero" class="form-label">Mesero</label>
                <select id="mesero" name="idmesero" class="form-select" required>
                    <option value="">Seleccione un mesero</option>
                    <?php while ($m = $meseros->fetch_assoc()) { ?>
                        <option value="<?= (int) $m['idmesero'] ?>">
                            <?= htmlspecialchars($m['nombre'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-6 col-xl-3">
                <label for="fecha" class="form-label">Fecha</label>
                <input id="fecha" type="date" name="fecha" class="form-control"
                       value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">Productos</h5>
            <button type="button" class="btn btn-secondary btn-sm" onclick="agregarProducto()">
                Agregar producto
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered mb-3" id="tablaProductos">
                <thead class="table-dark">
                    <tr>
                        <th>Producto</th>
                        <th style="min-width: 100px;">Cantidad</th>
                        <th style="min-width: 140px;">Precio unitario</th>
                        <th style="min-width: 130px;">Subtotal</th>
                        <th aria-label="Acciones"></th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Las filas se agregan en la vista, sin cambiar de página. -->
                </tbody>
            </table>
        </div>

        <div class="invoice-totals">
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <label for="iva" class="form-label">IVA (19%)</label>
                    <input type="text" id="iva" class="form-control" value="0.00" readonly>
                </div>
                <div class="col-6 col-lg-3">
                    <label for="hipoconsumo" class="form-label">Impuesto al consumo (8%)</label>
                    <input type="text" id="hipoconsumo" class="form-control" value="0.00" readonly>
                </div>
                <div class="col-6 col-lg-3">
                    <label for="propina" class="form-label">Propina (10%)</label>
                    <div class="form-check mb-2">
                        <input type="checkbox" id="incluirPropina" name="incluir_propina" value="1"
                               class="form-check-input" onchange="calcularTotales()">
                        <label for="incluirPropina" class="form-check-label">Incluir propina</label>
                    </div>
                    <input type="text" id="propina" class="form-control" value="0.00" readonly>
                </div>
                <div class="col-6 col-lg-3">
                    <label for="total" class="form-label fw-bold">Total</label>
                    <input type="text" id="total" class="form-control fw-bold" value="0.00" readonly>
                </div>
            </div>
        </div>

        <div class="invoice-actions">
            <a href="../index.php" class="btn btn-secondary">Regresar al menú</a>
            <button type="submit" id="guardarFactura" class="btn btn-success">Guardar factura</button>
        </div>
    </form>
</main>

<script>
// Crea una fila con los productos del catálogo y sus datos de precio y stock para la vista previa.
function agregarProducto() {
    let fila = `
        <tr>
            <td>
                <select name="producto[]" class="form-select" required onchange="setPrecio(this)">
                    <option value="">Seleccione un producto</option>
                    <?php
                    $productos->data_seek(0);
                    while ($p = $productos->fetch_assoc()) { ?>
                        <option value="<?= (int) $p['id_producto'] ?>"
                                data-precio="<?= htmlspecialchars($p['precio'], ENT_QUOTES, 'UTF-8') ?>"
                                data-stock="<?= (int) $p['stock'] ?>">
                            <?= htmlspecialchars($p['nombre_producto'], ENT_QUOTES, 'UTF-8') ?> -
                            stock <?= (int) $p['stock'] ?>
                        </option>
                    <?php } ?>
                </select>
                <small class="invoice-stock"></small>
            </td>
            <td><input type="number" name="cantidad[]" class="form-control" min="1" value="1" required oninput="calcularTotales()"></td>
            <td><input type="number" name="precio_unitario[]" class="form-control" step="0.01" readonly></td>
            <td><input type="text" name="subtotal[]" class="form-control" value="0.00" readonly></td>
            <td><button type="button" class="btn btn-secondary btn-sm" aria-label="Quitar producto" onclick="this.closest('tr').remove();calcularTotales();">Quitar</button></td>
        </tr>`;
    document.querySelector("#tablaProductos tbody").insertAdjacentHTML("beforeend", fila);
}

// Copia el precio del catálogo a la fila seleccionada para actualizar la vista previa.
function setPrecio(select) {
    let opcion = select.options[select.selectedIndex];
    let precio = opcion.getAttribute("data-precio");
    let stock = parseInt(opcion.getAttribute("data-stock") || "0", 10);
    let fila = select.closest("tr");
    let cantidad = fila.querySelector("input[name='cantidad[]']");
    let aviso = fila.querySelector(".invoice-stock");

    fila.querySelector("input[name='precio_unitario[]']").value = precio || "";
    cantidad.max = stock;
    aviso.textContent = opcion.value ? `Stock disponible: ${stock}` : "";
    aviso.className = "invoice-stock";
    validarProducto(fila);
    calcularTotales();
}

// Valida duplicados y stock en el navegador; el servidor repite estas comprobaciones antes de guardar.
function validarProducto(fila) {
    let select = fila.querySelector("select[name='producto[]']");
    let cantidad = fila.querySelector("input[name='cantidad[]']");
    let opcion = select.options[select.selectedIndex];
    let stock = parseInt(opcion.getAttribute("data-stock") || "0", 10);
    let cantidadSolicitada = parseInt(cantidad.value || "0", 10);
    let duplicado = false;

    document.querySelectorAll("select[name='producto[]']").forEach(otro => {
        if (otro !== select && otro.value !== "" && otro.value === select.value) {
            duplicado = true;
        }
    });

    let valido = opcion.value !== ""
        && !duplicado
        && cantidadSolicitada >= 1
        && cantidadSolicitada <= stock;

    select.classList.toggle("is-invalid", duplicado);
    cantidad.classList.toggle("is-invalid", cantidadSolicitada > stock);

    let aviso = fila.querySelector(".invoice-stock");
    if (duplicado) {
        aviso.textContent = "Este producto ya fue agregado.";
    } else if (cantidadSolicitada > stock) {
        aviso.textContent = `Solo hay ${stock} unidades disponibles.`;
    } else if (opcion.value) {
        aviso.textContent = `Stock disponible: ${stock}`;
    }

    return valido;
}

// Calcula subtotal, impuestos y propina únicamente para mostrarlos antes de guardar.
function calcularTotales() {
    let total = 0;
    let filas = document.querySelectorAll("#tablaProductos tbody tr");
    let todasValidas = filas.length > 0;

    filas.forEach(fila => {
        let cantidad = parseFloat(fila.querySelector("input[name='cantidad[]']").value) || 0;
        let precio   = parseFloat(fila.querySelector("input[name='precio_unitario[]']").value) || 0;
        let subtotal = cantidad * precio;
        fila.querySelector("input[name='subtotal[]']").value = subtotal.toFixed(2);
        total += subtotal;
        todasValidas = todasValidas && validarProducto(fila);
    });

    let iva = total * 0.19;
    let hipoconsumo = total * 0.08;
    let propina = document.getElementById("incluirPropina").checked ? total * 0.10 : 0;
    let totalFinal = total + iva + hipoconsumo + propina;

    document.getElementById("iva").value = iva.toFixed(2);
    document.getElementById("hipoconsumo").value = hipoconsumo.toFixed(2);
    document.getElementById("propina").value = propina.toFixed(2);
    document.getElementById("total").value = totalFinal.toFixed(2);
    document.getElementById("guardarFactura").disabled = !todasValidas;
}

// Evita envíos repetidos y confirma que todas las filas tengan un producto válido.
document.getElementById("formFactura").addEventListener("submit", function(event) {
    let filas = document.querySelectorAll("#tablaProductos tbody tr");
    let valida = filas.length > 0;

    filas.forEach(fila => {
        valida = validarProducto(fila) && valida;
    });

    if (!valida) {
        event.preventDefault();
        alert("Revisa los productos, las cantidades y el stock antes de guardar.");
        return;
    }

    document.getElementById("guardarFactura").disabled = true;
    document.getElementById("guardarFactura").textContent = "Guardando...";
});

agregarProducto();
</script>

<?php include("../includes/footer.php"); ?>
