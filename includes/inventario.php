<?php
// Bloquea el producto y su fila de inventario para coordinar ventas y reposiciones concurrentes.
function bloquearProductoInventario(mysqli $conexion, int $idProducto): array
{
    $productoStmt = $conexion->prepare(
        'SELECT nombre_producto FROM productos WHERE id_producto = ? FOR UPDATE'
    );
    $productoStmt->bind_param('i', $idProducto);
    $productoStmt->execute();
    $producto = $productoStmt->get_result()->fetch_assoc();
    $productoStmt->close();

    if (!$producto) {
        throw new InvalidArgumentException('El producto seleccionado no existe.');
    }

    $nombreProducto = $producto['nombre_producto'];
    $inventarioStmt = $conexion->prepare(
        'SELECT id, cantidad FROM inventario WHERE nombre_producto = ? ORDER BY id LIMIT 1 FOR UPDATE'
    );
    $inventarioStmt->bind_param('s', $nombreProducto);
    $inventarioStmt->execute();
    $existencia = $inventarioStmt->get_result()->fetch_assoc();
    $inventarioStmt->close();

    if (!$existencia) {
        throw new InvalidArgumentException(
            'El producto ' . $nombreProducto . ' no está registrado en el inventario.'
        );
    }

    return $existencia;
}

// Descuenta unidades de una venta; debe llamarse dentro de una transacción.
function descontarExistenciasInventario(mysqli $conexion, int $idProducto, int $cantidad): void
{
    $existencia = bloquearProductoInventario($conexion, $idProducto);
    if ((int) $existencia['cantidad'] < $cantidad) {
        throw new InvalidArgumentException(
            'Existencias insuficientes para el producto seleccionado.'
        );
    }

    $stmt = $conexion->prepare('UPDATE inventario SET cantidad = cantidad - ? WHERE id = ?');
    $stmt->bind_param('ii', $cantidad, $existencia['id']);
    $stmt->execute();
    $stmt->close();
}

// Devuelve al stock las unidades de un detalle que se reemplaza o elimina.
function reintegrarExistenciasInventario(mysqli $conexion, int $idProducto, int $cantidad): void
{
    $existencia = bloquearProductoInventario($conexion, $idProducto);
    $stmt = $conexion->prepare('UPDATE inventario SET cantidad = cantidad + ? WHERE id = ?');
    $stmt->bind_param('ii', $cantidad, $existencia['id']);
    $stmt->execute();
    $stmt->close();
}

// Repone todas las líneas de una factura antes de editarla o eliminarla.
function reintegrarDetallesFactura(mysqli $conexion, int $idFactura): void
{
    $stmt = $conexion->prepare(
        'SELECT idproducto, cantidad FROM detallepedido WHERE idfactura = ? ORDER BY idproducto FOR UPDATE'
    );
    $stmt->bind_param('i', $idFactura);
    $stmt->execute();
    $detalles = $stmt->get_result();

    while ($detalle = $detalles->fetch_assoc()) {
        reintegrarExistenciasInventario(
            $conexion,
            (int) $detalle['idproducto'],
            (int) $detalle['cantidad']
        );
    }
    $stmt->close();
}