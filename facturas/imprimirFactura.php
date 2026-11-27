<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("../conexion.php"); // Conexión a la BD

// El identificador viene del listado o del controlador después de guardar la factura.
$idfactura = filter_input(INPUT_GET, 'idfactura', FILTER_VALIDATE_INT);
if (!$idfactura || $idfactura <= 0) {
    die("❌ ID de factura no proporcionado");
}

// Carga cliente, mesero y fecha que aparecen en la parte superior del comprobante.
$consultaFactura = $conexion->prepare(
    "SELECT f.idfactura, f.fecha, c.nombre AS cliente, m.nombre AS mesero
     FROM factura f
     INNER JOIN cliente c ON f.idcliente = c.idcliente
     INNER JOIN mesero m ON f.idmesero = m.idmesero
     WHERE f.idfactura = ?"
);
$consultaFactura->bind_param('i', $idfactura);
$consultaFactura->execute();
$factura = $consultaFactura->get_result()->fetch_assoc();
$consultaFactura->close();
if (!$factura) {
    die("❌ Factura no encontrada");
}

// Obtiene los productos vendidos para construir las filas y sus subtotales.
$consultaDetalles = $conexion->prepare(
    "SELECT d.cantidad, d.precio, p.nombre_producto
     FROM detallepedido d
     INNER JOIN productos p ON d.idproducto = p.id_producto
     WHERE d.idfactura = ?"
);
$consultaDetalles->bind_param('i', $idfactura);
$consultaDetalles->execute();
$detalles = $consultaDetalles->get_result();

$total = 0; // acumulador de subtotal
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Factura #<?= $factura['idfactura'] ?></title>
<style>
/* Estilo tipo ticket compacto */
body { font-family: monospace; width: 280px; margin: auto; }
h2 { text-align: center; font-size: 16px; margin-bottom: 10px; }
table { width: 100%; font-size: 12px; border-collapse: collapse; }
td, th { padding: 2px; text-align: left; }
hr { border: 1px dashed #000; margin: 8px 0; }
</style>
<script>
// Recalcula los importes visibles en el comprobante; estos valores no modifican la factura en la base de datos.
function recalcular() {
    let subtotal = parseFloat(document.getElementById("subtotal").dataset.valor);
    let iva = subtotal * 0.19;
    let ipoconsumo = subtotal * 0.08;
    let propina = document.getElementById("propinaCheck").checked ? subtotal * 0.10 : 0;
    let total = subtotal + iva + ipoconsumo + propina;

    // Actualizar valores en pantalla con formato colombiano
    document.getElementById("iva").innerText = new Intl.NumberFormat("es-CO").format(iva);
    document.getElementById("ipoconsumo").innerText = new Intl.NumberFormat("es-CO").format(ipoconsumo);
    document.getElementById("propina").innerText = new Intl.NumberFormat("es-CO").format(propina);
    document.getElementById("totalFinal").innerText = new Intl.NumberFormat("es-CO").format(total);
}
</script>
</head>
<body>
<h2>Factura #<?= (int) $factura['idfactura'] ?></h2>
<p>Cliente: <?= htmlspecialchars($factura['cliente'], ENT_QUOTES, 'UTF-8') ?><br>
Mesero: <?= htmlspecialchars($factura['mesero'], ENT_QUOTES, 'UTF-8') ?><br>
Fecha: <?= htmlspecialchars($factura['fecha'], ENT_QUOTES, 'UTF-8') ?></p>

<!-- Tabla de productos -->
<table>
<tr><th>Prod</th><th>Cant</th><th>PU</th><th>Sub</th></tr>
<?php while($d = $detalles->fetch_assoc()) { 
    $subtotal = $d['cantidad'] * $d['precio']; // calcular subtotal por producto
    $total += $subtotal; // acumular subtotal general
?>
<tr>
<td><?= htmlspecialchars($d['nombre_producto'], ENT_QUOTES, 'UTF-8') ?></td>
<td><?= (int) $d['cantidad'] ?></td>
<td><?= number_format($d['precio'], 0, ',', '.') ?></td>
<td><?= number_format($subtotal, 0, ',', '.') ?></td>
</tr>
<?php } ?>
</table>

<?php
// Calcula los valores iniciales del comprobante a partir de los subtotales consultados.
$iva = $total * 0.19;
$ipoconsumo = $total * 0.08;
$propina = 0; // por defecto no incluida
$totalFinal = $total + $iva + $ipoconsumo + $propina;
?>

<hr>
<p>
Subtotal: $<span id="subtotal" data-valor="<?= $total ?>"><?= number_format($total, 0, ',', '.') ?></span><br>
IVA (19%): $<span id="iva"><?= number_format($iva, 0, ',', '.') ?></span><br>
Ipoconsumo (8%): $<span id="ipoconsumo"><?= number_format($ipoconsumo, 0, ',', '.') ?></span><br>
Propina (10%): $<span id="propina"><?= number_format($propina, 0, ',', '.') ?></span><br>
<strong>Total: $<span id="totalFinal"><?= number_format($totalFinal, 0, ',', '.') ?></span></strong>
</p>

<!-- Checkbox para propina opcional -->
<label>
    <input type="checkbox" id="propinaCheck" onchange="recalcular()"> Incluir propina (10%)
</label>

<hr>
<!-- Botones de acción -->
<button onclick="window.print()">Imprimir</button>
<a href="listarFacturas.php" class="btn btn-secondary">Volver</a>
</body>
</html>
