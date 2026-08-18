<?php
// controlDetalle.php - Controlador para CRUD de detallepedido
include("../conexion.php");

// INSERT o UPDATE (cuando llegan datos por POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idfactura = $_POST['idfactura'];
    $idproducto = $_POST['idproducto'];
    $cantidad = $_POST['cantidad'];

    // Obtener el precio unitario desde la tabla productos
    $stmtProd = $conexion->prepare("SELECT precio FROM productos WHERE id_producto = ?");
    $stmtProd->bind_param("i", $idproducto);
    $stmtProd->execute();
    $stmtProd->bind_result($precio_unitario);
    $stmtProd->fetch();
    $stmtProd->close();

    // Calcular precio total
    $precio_total = $cantidad * $precio_unitario;

    if (!empty($_POST['iddetalle'])) {
        // UPDATE
        $iddetalle = $_POST['iddetalle'];
        $stmt = $conexion->prepare("UPDATE detallepedido 
                                    SET idfactura = ?, idproducto = ?, cantidad = ?, precio = ? 
                                    WHERE iddetalle = ?");
        $stmt->bind_param("iiidi", $idfactura, $idproducto, $cantidad, $precio_total, $iddetalle);
    } else {
        // INSERT
        $stmt = $conexion->prepare("INSERT INTO detallepedido (idfactura, idproducto, cantidad, precio) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiid", $idfactura, $idproducto, $cantidad, $precio_total);
    }

    if ($stmt->execute()) {
        header("Location: listarDetalles.php");
        exit();
    } else {
        echo "Error en operación: " . $conexion->error;
    }
    $stmt->close();
}

// DELETE (cuando llega por GET)
if (isset($_GET['eliminar'])) {
    $iddetalle = intval($_GET['eliminar']);
    $stmt = $conexion->prepare("DELETE FROM detallepedido WHERE iddetalle = ?");
    $stmt->bind_param("i", $iddetalle);
    if ($stmt->execute()) {
        header("Location: listarDetalles.php");
        exit();
    } else {
        echo "Error al eliminar: " . $conexion->error;
    }
    $stmt->close();
}

$conexion->close();
?>
