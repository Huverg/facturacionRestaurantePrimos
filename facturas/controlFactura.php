<?php
include("../conexion.php");
// Funciones compartidas para descontar y devolver existencias.
include("../includes/inventario.php");

// Lee un numero entero positivo enviado por el formulario; se usa para IDS obligatorios.
function enteroPost(string $campo): int
{
    $valor = filter_input(INPUT_POST, $campo, FILTER_VALIDATE_INT);
    if ($valor === false || $valor === null || $valor <= 0) {
        throw new InvalidArgumentException("El campo $campo no es válido.");
    }

    return $valor;
}

// Acepta solo fechas reales con el formato que envía el campo HTML de tipo date.
function fechaPost(): string
{
    $fecha = trim($_POST['fecha'] ?? '');
    $fechaValida = DateTime::createFromFormat('Y-m-d', $fecha);
    if (!$fechaValida || $fechaValida->format('Y-m-d') !== $fecha) {
        throw new InvalidArgumentException('La fecha no es válida.');
    }

    return $fecha;
}

// Guarda las líneas de una factura y descuenta el stock de cada producto.
function insertarDetalles(mysqli $conexion, int $idfactura, array $productos, array $cantidades): void
{
    // Cada producto debe venir acompañado por una cantidad correspondiente.
    if (count($productos) !== count($cantidades)) {
        throw new InvalidArgumentException('Los detalles de la factura están incompletos.');
    }

    $buscarPrecio = $conexion->prepare('SELECT precio FROM productos WHERE id_producto = ?');
    $insertarDetalle = $conexion->prepare(
        'INSERT INTO detallepedido (idfactura, idproducto, cantidad, precio) VALUES (?, ?, ?, ?)'
    );
    $detallesInsertados = 0;
    $productosEnFactura = [];

    foreach ($productos as $indice => $producto) {
        $idproducto = filter_var($producto, FILTER_VALIDATE_INT);
        $cantidad = filter_var($cantidades[$indice], FILTER_VALIDATE_INT);

        if ($idproducto === false || $idproducto <= 0 || $cantidad === false || $cantidad <= 0) {
            throw new InvalidArgumentException('Cada producto debe tener una cantidad válida.');
        }
        if (isset($productosEnFactura[$idproducto])) {
            throw new InvalidArgumentException('No repita productos dentro de una misma factura.');
        }
        $productosEnFactura[$idproducto] = true;

        $buscarPrecio->bind_param('i', $idproducto);
        $buscarPrecio->execute();
        $productoDB = $buscarPrecio->get_result()->fetch_assoc();
        if (!$productoDB) {
            throw new InvalidArgumentException('Uno de los productos seleccionados no existe.');
        }

        $precio = (float) $productoDB['precio'];
        // La venta y el descuento ocurren en la misma transacción: si falta stock, se revierte todo.
        descontarExistenciasInventario($conexion, $idproducto, (int) $cantidad);
        $insertarDetalle->bind_param('iiid', $idfactura, $idproducto, $cantidad, $precio);
        $insertarDetalle->execute();
        $detallesInsertados++;
    }

    $buscarPrecio->close();
    $insertarDetalle->close();

    if ($detallesInsertados === 0) {
        throw new InvalidArgumentException('La factura debe tener al menos un producto.');
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: listarFacturas.php');
    exit;
}

$accion = $_POST['accion'] ?? '';
$transaccionIniciada = false;

try {
    // CREAR: registra o encuentra el cliente, crea la factura y guarda sus productos.
    if ($accion === 'crear') {
        $nombre = trim($_POST['cliente_nombre'] ?? '');
        $correo = trim($_POST['cliente_correo'] ?? '');
        $idmesero = enteroPost('idmesero');
        $fecha = fechaPost();

        if ($nombre === '') {
            throw new InvalidArgumentException('El cliente es obligatorio.');
        }
        if ($correo !== '' && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('El correo no es válido.');
        }

        $conexion->begin_transaction();
        $transaccionIniciada = true;
        // Si ya existe un cliente con ese nombre se reutiliza; si no, se crea uno nuevo.
        $buscarCliente = $conexion->prepare('SELECT idcliente FROM cliente WHERE nombre = ? LIMIT 1');
        $buscarCliente->bind_param('s', $nombre);
        $buscarCliente->execute();
        $cliente = $buscarCliente->get_result()->fetch_assoc();
        $buscarCliente->close();

        if ($cliente) {
            $idcliente = (int) $cliente['idcliente'];
            if ($correo !== '') {
                $actualizarCorreo = $conexion->prepare('UPDATE cliente SET correo = ? WHERE idcliente = ?');
                $actualizarCorreo->bind_param('si', $correo, $idcliente);
                $actualizarCorreo->execute();
                $actualizarCorreo->close();
            }
        } else {
            $crearCliente = $conexion->prepare('INSERT INTO cliente (nombre, correo) VALUES (?, ?)');
            $crearCliente->bind_param('ss', $nombre, $correo);
            $crearCliente->execute();
            $idcliente = $conexion->insert_id;
            $crearCliente->close();
        }

        // La cabecera se guarda primero para obtener el ID que necesitan sus detalles.
        $crearFactura = $conexion->prepare('INSERT INTO factura (idcliente, idmesero, fecha) VALUES (?, ?, ?)');
        $crearFactura->bind_param('iis', $idcliente, $idmesero, $fecha);
        $crearFactura->execute();
        $idfactura = $conexion->insert_id;
        $crearFactura->close();

        insertarDetalles($conexion, $idfactura, $_POST['producto'] ?? [], $_POST['cantidad'] ?? []);
        // Confirma cliente, factura, detalles y stock como una sola operación.
        $conexion->commit();
        $transaccionIniciada = false;
        header("Location: imprimirFactura.php?idfactura=$idfactura");
        exit;
    }

    // EDITAR: repone las líneas anteriores y luego guarda/descuenta las nuevas.
    if ($accion === 'editar') {
        $idfactura = enteroPost('idfactura');
        $idcliente = enteroPost('idcliente');
        $idmesero = enteroPost('idmesero');
        $fecha = fechaPost();

        $conexion->begin_transaction();
        $transaccionIniciada = true;
        $actualizarFactura = $conexion->prepare(
            'UPDATE factura SET idcliente = ?, idmesero = ?, fecha = ? WHERE idfactura = ?'
        );
        $actualizarFactura->bind_param('iisi', $idcliente, $idmesero, $fecha, $idfactura);
        $actualizarFactura->execute();
        $actualizarFactura->close();

        // Al reemplazar los detalles, primero devuelve el stock vendido por la versión anterior.
        reintegrarDetallesFactura($conexion, $idfactura);
        $borrarDetalles = $conexion->prepare('DELETE FROM detallepedido WHERE idfactura = ?');
        $borrarDetalles->bind_param('i', $idfactura);
        $borrarDetalles->execute();
        $borrarDetalles->close();

        insertarDetalles($conexion, $idfactura, $_POST['producto'] ?? [], $_POST['cantidad'] ?? []);
        $conexion->commit();
        $transaccionIniciada = false;
        header("Location: imprimirFactura.php?idfactura=$idfactura");
        exit;
    }

        // ELIMINAR: devuelve las existencias antes de borrar detalles y cabecera.
    if ($accion === 'eliminar') {
        $idfactura = enteroPost('idfactura');
        $conexion->begin_transaction();
        $transaccionIniciada = true;

        // Anular la factura devuelve al inventario las cantidades de todos sus detalles.
        reintegrarDetallesFactura($conexion, $idfactura);
        $borrarDetalles = $conexion->prepare('DELETE FROM detallepedido WHERE idfactura = ?');
        $borrarDetalles->bind_param('i', $idfactura);
        $borrarDetalles->execute();
        $borrarDetalles->close();

        $borrarFactura = $conexion->prepare('DELETE FROM factura WHERE idfactura = ?');
        $borrarFactura->bind_param('i', $idfactura);
        $borrarFactura->execute();
        $borrarFactura->close();
        $conexion->commit();
        $transaccionIniciada = false;
        header('Location: listarFacturas.php');
        exit;
    }

    throw new InvalidArgumentException('Acción no válida.');
} catch (Throwable $error) {
    // Una falla en cualquier paso revierte todos los cambios de esta factura.
    if ($transaccionIniciada) {
        $conexion->rollback();
    }
    http_response_code(400);
    exit('No fue posible guardar la factura: ' . htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8'));
}
