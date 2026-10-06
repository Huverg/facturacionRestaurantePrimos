<?php
// Este controlador recibe las acciones de los formularios de Inventario.
include("../conexion.php");

// Redirige al listado después de cada operación y comunica su resultado por la URL.
function redirigirInventario(string $estado): void
{
    header('Location: listarInventario.php?estado=' . urlencode($estado));
    exit;
}

// Las modificaciones solo se aceptan desde formularios enviados por POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigirInventario('accion_invalida');
}

$accion = $_POST['accion'] ?? '';
$transaccionIniciada = false;

try {
    // Reponer suma unidades al producto del catálogo; si aún no tiene fila, la crea.
    if ($accion === 'agregar_existencias') {
        $idProducto = filter_input(INPUT_POST, 'id_producto', FILTER_VALIDATE_INT);
        $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

        if (!$idProducto || $cantidad === false || $cantidad === null || $cantidad <= 0) {
            redirigirInventario('datos_invalidos');
        }

        // La transacción evita dejar un aumento de stock a medias si una consulta falla.
        $conexion->begin_transaction();
        $transaccionIniciada = true;
        $productoStmt = $conexion->prepare(
            'SELECT nombre_producto FROM productos WHERE id_producto = ? FOR UPDATE'
        );
        $productoStmt->bind_param('i', $idProducto);
        $productoStmt->execute();
        $producto = $productoStmt->get_result()->fetch_assoc();
        $productoStmt->close();
        if (!$producto) {
            throw new InvalidArgumentException('Producto no encontrado.');
        }

        // La tabla inventario no tiene id_producto: se relaciona usando el nombre del catálogo.
        $nombreProducto = $producto['nombre_producto'];
        $inventarioStmt = $conexion->prepare(
            'SELECT id FROM inventario WHERE nombre_producto = ? ORDER BY id LIMIT 1 FOR UPDATE'
        );
        $inventarioStmt->bind_param('s', $nombreProducto);
        $inventarioStmt->execute();
        $existencia = $inventarioStmt->get_result()->fetch_assoc();
        $inventarioStmt->close();

        // Si el producto ya existe, suma la reposición; de lo contrario, crea su registro.
        if ($existencia) {
            $stmt = $conexion->prepare('UPDATE inventario SET cantidad = cantidad + ? WHERE id = ?');
            $stmt->bind_param('ii', $cantidad, $existencia['id']);
        } else {
            $stmt = $conexion->prepare('INSERT INTO inventario (nombre_producto, cantidad) VALUES (?, ?)');
            $stmt->bind_param('si', $nombreProducto, $cantidad);
        }
        $stmt->execute();
        $stmt->close();
        $conexion->commit();
        $transaccionIniciada = false;
        redirigirInventario('agregado');
    }

    // Esta acción fija la cantidad actual; para sumar unidades se usa "Agregar existencias".
    if ($accion === 'editar') {
        $idInventario = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);
        if (!$idInventario || $cantidad === false || $cantidad === null || $cantidad < 0) {
            redirigirInventario('datos_invalidos');
        }

        // Bloquea la fila mientras se corrige el stock para no pisar una venta simultánea.
        $conexion->begin_transaction();
        $transaccionIniciada = true;
        $bloqueo = $conexion->prepare('SELECT id FROM inventario WHERE id = ? FOR UPDATE');
        $bloqueo->bind_param('i', $idInventario);
        $bloqueo->execute();
        $existe = $bloqueo->get_result()->fetch_assoc();
        $bloqueo->close();
        if (!$existe) {
            throw new InvalidArgumentException('Registro de inventario no encontrado.');
        }

        $stmt = $conexion->prepare('UPDATE inventario SET cantidad = ? WHERE id = ?');
        $stmt->bind_param('ii', $cantidad, $idInventario);
        $stmt->execute();
        $stmt->close();
        $conexion->commit();
        $transaccionIniciada = false;
        redirigirInventario('actualizado');
    }

    // No se elimina un registro que tenga ventas, porque se necesita para devolver stock.
    if ($accion === 'eliminar') {
        $idInventario = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$idInventario) {
            redirigirInventario('datos_invalidos');
        }

        $conexion->begin_transaction();
        $transaccionIniciada = true;
        $nombreStmt = $conexion->prepare('SELECT nombre_producto FROM inventario WHERE id = ? FOR UPDATE');
        $nombreStmt->bind_param('i', $idInventario);
        $nombreStmt->execute();
        $registro = $nombreStmt->get_result()->fetch_assoc();
        $nombreStmt->close();
        if (!$registro) {
            throw new InvalidArgumentException('Registro de inventario no encontrado.');
        }

        $ventaStmt = $conexion->prepare(
            'SELECT 1 FROM productos p
             INNER JOIN detallepedido d ON d.idproducto = p.id_producto
             WHERE p.nombre_producto = ? LIMIT 1'
        );
        $ventaStmt->bind_param('s', $registro['nombre_producto']);
        $ventaStmt->execute();
        $tieneVentas = $ventaStmt->get_result()->fetch_assoc();
        $ventaStmt->close();
        if ($tieneVentas) {
            $conexion->rollback();
            $transaccionIniciada = false;
            redirigirInventario('producto_facturado');
        }

        $stmt = $conexion->prepare('DELETE FROM inventario WHERE id = ?');
        $stmt->bind_param('i', $idInventario);
        $stmt->execute();
        $stmt->close();
        $conexion->commit();
        $transaccionIniciada = false;
        redirigirInventario('eliminado');
    }

    redirigirInventario('accion_invalida');
} catch (Throwable $error) {
    // Ante cualquier error, cancela todos los cambios iniciados en esta petición.
    if ($transaccionIniciada) {
        $conexion->rollback();
    }
    if ($error instanceof InvalidArgumentException) {
        redirigirInventario('datos_invalidos');
    }
    redirigirInventario('error');
}