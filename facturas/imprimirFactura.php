<?php
include("../conexion.php");

// Recibir el idfactura
$idfactura = $_GET['idfactura'];

// Consultar datos de la factura
$sqlFactura = "SELECT f.idfactura, f.fecha, c.nombre AS cliente, m.nombre AS mesero
               FROM factura f
               INNER JOIN cliente c ON f.idcliente = c.idcliente
               INNER JOIN mesero m ON f.idmesero = m.idmesero
               WHERE f.idfactura = $idfactura";
$factura = $conexion->query($sqlFactura)->fetch_assoc();

// Consultar detalles
$sqlDetalles = "SELECT d.cantidad, d.precio, p.nombre_producto
                FROM detallepedido d
                INNER JOIN productos p ON d.idproducto = p.id_producto
                WHERE d.idfactura = $idfactura";
$detalles = $conexion->query($sqlDetalles);

$total = 0;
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
// Recalcular totales con propina opcional
function recalcular() {
    let subtotal = parseFloat(document.getElementById("subtotal").dataset.valor);
    let iva = subtotal * 0.19;
    let consumo = subtotal * 0.08;
    let propina = document.getElementById("propinaCheck").checked ? subtotal * 0.10 : 0;
    let total = subtotal + iva + consumo + propina;

    document.getElementById("iva").innerText = new Intl.NumberFormat("es-CO").format(iva);
    document.getElementById("consumo").innerText = new Intl.NumberFormat("es-CO").format(consumo);
    document.getElementById("propina").innerText = new Intl.NumberFormat("es-CO").format(propina);
    document.getElementById("totalFinal").innerText = new Intl.NumberFormat("es-CO").format(total);
}
</script>
</head>
<body>
<h2>Factura #<?= $factura['idfactura'] ?></h2>
<p>Cliente: <?= $factura['cliente'] ?><br>
Mesero: <?= $factura['mesero'] ?><br>
Fecha: <?= $factura['fecha'] ?></p>

<table>
<tr><th>Prod</th><th>Cant</th><th>PU</th><th>Sub</th></tr>
<?php while($d = $detalles->fetch_assoc()) { 
    $subtotal = $d['cantidad'] * $d['precio'];
    $total += $subtotal;
?>
<tr>
<td><?= $d['nombre_producto'] ?></td>
<td><?= $d['cantidad'] ?></td>
<td><?= number_format($d['precio'], 0, ',', '.') ?></td>
<td><?= number_format($subtotal, 0, ',', '.') ?></td>
</tr>
<?php } ?>
</table>

<?php
$iva = $total * 0.19;
$consumo = $total * 0.08;
$propina = 0; // por defecto no incluida
$totalFinal = $total + $iva + $consumo + $propina;
?>

<hr>
<p>
Subtotal: $<span id="subtotal" data-valor="<?= $total ?>"><?= number_format($total, 0, ',', '.') ?></span><br>
IVA (19%): $<span id="iva"><?= number_format($iva, 0, ',', '.') ?></span><br>
Consumo (8%): $<span id="consumo"><?= number_format($consumo, 0, ',', '.') ?></span><br>
Propina (10%): $<span id="propina"><?= number_format($propina, 0, ',', '.') ?></span><br>
<strong>Total: $<span id="totalFinal"><?= number_format($totalFinal, 0, ',', '.') ?></span></strong>
</p>

<!-- Checkbox para propina opcional -->
<label>
    <input type="checkbox" id="propinaCheck" onchange="recalcular()"> Incluir propina (10%)
</label>

<hr>
<button onclick="window.print()">Imprimir</button>
<a href="listarFacturas.php" class="btn btn-secondary">Volver</a>
</body>
</html>
