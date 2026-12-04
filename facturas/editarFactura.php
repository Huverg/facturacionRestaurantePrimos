<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("../conexion.php"); // Conexión a la BD

// El ID llega desde el enlace Editar del listado y determina qué factura cargar.
$idfactura = filter_input(INPUT_GET, 'idfactura', FILTER_VALIDATE_INT);
if (!$idfactura || $idfactura <= 0) {
    die("❌ ID de factura no proporcionado");
}

// Carga los datos principales de la factura; si no existe, no hay nada que editar.
$consultaFactura = $conexion->prepare("SELECT * FROM factura WHERE idfactura = ?");
$consultaFactura->bind_param('i', $idfactura);
$consultaFactura->execute();
$factura = $consultaFactura->get_result()->fetch_assoc();
$consultaFactura->close();
if (!$factura) {
    die("❌ Factura no encontrada");
}

// Prepara las opciones disponibles para modificar cliente, mesero o productos.
$clientes  = $conexion->query("SELECT * FROM cliente");
$meseros   = $conexion->query("SELECT * FROM mesero");
$productos = $conexion->query("SELECT * FROM productos");

// Recupera cada línea existente para mostrarla seleccionada en el formulario.
$consultaDetalles = $conexion->prepare("SELECT d.*, p.nombre_producto, p.precio AS precio_base
                                        FROM detallepedido d
                                        INNER JOIN productos p ON d.idproducto = p.id_producto
                                        WHERE d.idfactura = ?");
$consultaDetalles->bind_param('i', $idfactura);
$consultaDetalles->execute();
$detalles = $consultaDetalles->get_result();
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

        <!-- Al guardar, el controlador reemplaza todas las líneas y ajusta el inventario dentro de una transacción. -->
        <h4>Detalles</h4>
        <div id="detalles">
            <!-- Botón para agregar nuevas filas dinámicamente -->
            <button type="button" class="btn btn-info mb-3" onclick="agregarDetalle()">Agregar producto/bebida</button>

            <!-- Muestra las líneas actuales; al guardar, el controlador reemplaza el conjunto completo. -->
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
                    <!-- Precio unitario (se llena automáticamente ) -->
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
// Agrega una nueva línea al formulario; al guardar, el controlador vuelve a validar producto y precio.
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

// Actualiza solo la vista previa; el servidor consulta de nuevo el precio vigente al persistir la factura.
document.addEventListener("change", function(e) {
    if (e.target && e.target.classList.contains("producto")) {
        let precio = e.target.options[e.target.selectedIndex].getAttribute("data-precio");
        let fila = e.target.closest(".row");
        fila.querySelector("input[name='precio_unitario[]']").value = precio;
    }
});
</script>