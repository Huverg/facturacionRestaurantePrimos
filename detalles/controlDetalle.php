<?php
// controlDetalle.php - Controlador para CRUD de detallepedido
include("../conexion.php");
// El CRUD de detalles también modifica stock, incluso si no se usa el formulario de factura.
include("../includes/inventario.php");

try {
    // POST crea o edita una línea de producto dentro de una factura.
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idFactura = filter_input(INPUT_POST, 'idfactura', FILTER_VALIDATE_INT);
        $idProducto = filter_input(INPUT_POST, 'idproducto', FILTER_VALIDATE_INT);
        $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);
        $idDetalle = filter_input(INPUT_POST, 'iddetalle', FILTER_VALIDATE_INT);

        if (!$idFactura || !$idProducto || !$cantidad || $cantidad <= 0) {
            throw new InvalidArgumentException('Factura, producto o cantidad no válidos.');
        }

        // El ID del detalle solo viene al editar; sin él, el controlador crea uno nuevo.
        $conexion->begin_transaction();
        if ($idDetalle) {
            // Si es una edición, primero recupera las unidades del detalle anterior.
            $anteriorStmt = $conexion->prepare(
                'SELECT idproducto, cantidad FROM detallepedido WHERE iddetalle = ? FOR UPDATE'
            );
            $anteriorStmt->bind_param('i', $idDetalle);
            $anteriorStmt->execute();
            $anterior = $anteriorStmt->get_result()->fetch_assoc();
            $anteriorStmt->close();
            if (!$anterior) {
                throw new InvalidArgumentException('El detalle no existe.');
            }
            reintegrarExistenciasInventario($conexion, (int) $anterior['idproducto'], (int) $anterior['cantidad']);
        }

        // El precio guardado se toma del catálogo, no del valor enviado por el navegador.
        $stmtProd = $conexion->prepare('SELECT precio FROM productos WHERE id_producto = ?');
        $stmtProd->bind_param('i', $idProducto);
        $stmtProd->execute();
        $producto = $stmtProd->get_result()->fetch_assoc();
        $stmtProd->close();
        if (!$producto) {
            throw new InvalidArgumentException('El producto seleccionado no existe.');
        }

        // Reserva las unidades nuevas antes de insertar o actualizar el detalle.
        descontarExistenciasInventario($conexion, $idProducto, $cantidad);
        $precio = (float) $producto['precio'];
        if ($idDetalle) {
            $stmt = $conexion->prepare(
                'UPDATE detallepedido SET idfactura = ?, idproducto = ?, cantidad = ?, precio = ? WHERE iddetalle = ?'
            );
            $stmt->bind_param('iiidi', $idFactura, $idProducto, $cantidad, $precio, $idDetalle);
        } else {
            $stmt = $conexion->prepare(
                'INSERT INTO detallepedido (idfactura, idproducto, cantidad, precio) VALUES (?, ?, ?, ?)'
            );
            $stmt->bind_param('iiid', $idFactura, $idProducto, $cantidad, $precio);
        }
        $stmt->execute();
        $stmt->close();
        // Confirma al mismo tiempo el detalle y el cambio de existencias.
        $conexion->commit();
        header('Location: listarDetalles.php');
        exit;
    }

    if (isset($_GET['eliminar'])) {
        $idDetalle = filter_input(INPUT_GET, 'eliminar', FILTER_VALIDATE_INT);
        if (!$idDetalle) {
            throw new InvalidArgumentException('El detalle no es válido.');
        }

        // Bloquea la línea mientras consulta su producto y cantidad para devolver el stock.
        $conexion->begin_transaction();
        $stmt = $conexion->prepare('SELECT idproducto, cantidad FROM detallepedido WHERE iddetalle = ? FOR UPDATE');
        $stmt->bind_param('i', $idDetalle);
        $stmt->execute();
        $detalle = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$detalle) {
            throw new InvalidArgumentException('El detalle no existe.');
        }

        // Al eliminar un detalle, las unidades que representaba vuelven al inventario.
        reintegrarExistenciasInventario($conexion, (int) $detalle['idproducto'], (int) $detalle['cantidad']);
        $stmt = $conexion->prepare('DELETE FROM detallepedido WHERE iddetalle = ?');
        $stmt->bind_param('i', $idDetalle);
        $stmt->execute();
        $stmt->close();
        $conexion->commit();
        header('Location: listarDetalles.php');
        exit;
    }

    throw new InvalidArgumentException('Acción no válida.');
} catch (Throwable $error) {
    // Si una validación o consulta falla, revierte la operación para no dejar stock desajustado.
    $conexion->rollback();
    http_response_code(400);
    exit(htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8'));
}
