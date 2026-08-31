<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("../conexion.php"); // Conexión a la BD

// 1. Validar ID de factura recibido por GET
$idfactura = $_GET['idfactura'] ?? null;
if (!$idfactura) {
    die("❌ ID de factura no proporcionado");
}

// 2. Traer cabecera de factura
$sqlFactura = "SELECT * FROM factura WHERE idfactura=$idfactura";
$factura = $conexion->query($sqlFactura)->fetch_assoc();
if (!$factura) {
    die("❌ Factura no encontrada");
}

// 3. Traer clientes, meseros y productos
$clientes  = $conexion->query("SELECT * FROM cliente");
$meseros   = $conexion->query("SELECT * FROM mesero");
$productos = $conexion->query("SELECT * FROM productos");

// 4. Traer detalles actuales de la factura
$detalles = $conexion->query("SELECT d.*, p.nombre_producto, p.precio AS precio_base
                              FROM detallepedido d 
                              INNER JOIN productos p ON d.idproducto=p.id_producto 
                              WHERE d.idfactura=$idfactura");
?>

<?php include("../includes/header.php"); ?>

<div class="container mt-4">
    <h2>Editar Factura #<?php echo $factura['idfactura']; ?></h2>
    <form action="controlFactura.php" method="POST">
        <!-- Campos ocultos para identificar acción y factura -->
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="idfactura" value="<?php echo $factura['idfactura']; ?>">

        <!-- Cliente -->
        <div class="mb-3">
            <label>Cliente</label>
            <select name="idcliente" class="form-control" required>
                <?php while ($c = $clientes->fetch_assoc()) { ?>
                    <option value="<?php echo $c['idcliente']; ?>" 
                        <?php if ($c['idcliente'] == $factura['idcliente']) echo "selected"; ?>>
                        <?php echo $c['nombre']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- Mesero -->
        <div class="mb-3">
            <label>Mesero</label>
            <select name="idmesero" class="form-control" required>
                <?php while ($m = $meseros->fetch_assoc()) { ?>
                    <option value="<?php echo $m['idmesero']; ?>" 
                        <?php if ($m['idmesero'] == $factura['idmesero']) echo "selected"; ?>>
                        <?php echo $m['nombre']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- Fecha -->
        <div class="mb-3">
            <label>Fecha</label>
            <input type="date" name="fecha" class="form-control" 
                   value="<?php echo $factura['fecha']; ?>" required>
        </div>

        <!-- Detalles -->
        <h4>Detalles</h4>
        <div id="detalles">
            <!-- Botón para agregar nuevas filas dinámicamente -->
            <button type="button" class="btn btn-info mb-3" onclick="agregarDetalle()">Agregar producto/bebida</button>

            <!-- Mostrar detalles ya existentes -->
            <?php while ($d = $detalles->fetch_assoc()) { ?>
                <div class="row mb-2">
                    <!-- Select de productos con precio en data-precio -->
                    <div class="col-md-6">
                        <select name="producto[]" class="form-control producto" required>
                            <?php 
                            $productos->data_seek(0); // Reiniciar puntero de productos
                            while ($p = $productos->fetch_assoc()) { ?>
                                <option value="<?php echo $p['id_producto']; ?>" 
                                        data-precio="<?php echo $p['precio']; ?>"
                                    <?php if ($p['id_producto'] == $d['idproducto']) echo "selected"; ?>>
                                    <?php echo $p['nombre_producto']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <!-- Cantidad -->
                    <div class="col-md-3">
                        <input type="number" name="cantidad[]" class="form-control" 
                               value="<?php echo $d['cantidad']; ?>" required>
                    </div>
                    <!-- Precio unitario (se llena automáticamente) -->
                    <div class="col-md-3">
                        <input type="number" step="0.01" name="precio_unitario[]" class="form-control" 
                               value="<?php echo $d['precio']; ?>" required>
                    </div>
                </div>
            <?php } ?>
        </div>

        <!-- Botones de acción -->
        <button type="submit" class="btn btn-primary">Actualizar Factura</button>
        <a href="listarFacturas.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<script>
// Función para agregar nuevas filas de detalle dinámicamente
function agregarDetalle() {
    let contenedor = document.getElementById("detalles");

    let fila = document.createElement("div");
    fila.className = "row mb-2";
    fila.innerHTML = `
        <div class="col-md-6">
            <select name="producto[]" class="form-control producto" required>
                <?php 
                $productos->data_seek(0);
                while ($p = $productos->fetch_assoc()) { ?>
                    <option value="<?php echo $p['id_producto']; ?>" 
                            data-precio="<?php echo $p['precio']; ?>">
                        <?php echo $p['nombre_producto']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="col-md-3">
            <input type="number" name="cantidad[]" class="form-control" value="1" required>
        </div>
        <div class="col-md-3">
            <input type="number" step="0.01" name="precio_unitario[]" class="form-control" value="0.00" required>
        </div>
    `;
    contenedor.appendChild(fila);
}

// Script para actualizar precio automáticamente al seleccionar producto
document.addEventListener("change", function(e) {
    if (e.target && e.target.classList.contains("producto")) {
        let precio = e.target.options[e.target.selectedIndex].getAttribute("data-precio");
        let fila = e.target.closest(".row");
        fila.querySelector("input[name='precio_unitario[]']").value = precio;
    }
});
</script>