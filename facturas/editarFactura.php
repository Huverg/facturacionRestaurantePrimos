<?php
include("../conexion.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = $_POST['accion'];

    // CREAR FACTURA
    if ($accion == "crear") {
        $idcliente = $_POST['idcliente'];
        $idmesero  = $_POST['idmesero'];
        $fecha     = $_POST['fecha'];

        // Insertar cabecera
        $conexion->query("INSERT INTO factura (idcliente, idmesero, fecha) 
                          VALUES ('$idcliente','$idmesero','$fecha')");
        $idfactura = $conexion->insert_id;

        // Insertar detalles
        if (isset($_POST['producto'])) {
            foreach ($_POST['producto'] as $i => $idproducto) {
                $cantidad = $_POST['cantidad'][$i];
                $precio   = $_POST['precio_unitario'][$i];
                $conexion->query("INSERT INTO detallepedido (idfactura, idproducto, cantidad, precio) 
                                  VALUES ('$idfactura','$idproducto','$cantidad','$precio')");
            }
        }

        header("Location: imprimirFactura.php?idfactura=$idfactura");
        exit;
    }

    // ELIMINAR FACTURA
    if ($accion == "eliminar") {
        $idfactura = $_POST['idfactura'];

        // Borrar detalles primero
        $conexion->query("DELETE FROM detallepedido WHERE idfactura=$idfactura");
        // Borrar cabecera
        $conexion->query("DELETE FROM factura WHERE idfactura=$idfactura");

        header("Location: listarFacturas.php");
        exit;
    }

    // EDITAR FACTURA
    if ($accion == "editar") {
        $idfactura = $_POST['idfactura'];
        $idcliente = $_POST['idcliente'];
        $idmesero  = $_POST['idmesero'];
        $fecha     = $_POST['fecha'];

        // Actualizar cabecera
        $conexion->query("UPDATE factura 
                          SET idcliente='$idcliente', idmesero='$idmesero', fecha='$fecha' 
                          WHERE idfactura=$idfactura");

        // Borrar detalles anteriores
        $conexion->query("DELETE FROM detallepedido WHERE idfactura=$idfactura");

        // Insertar nuevos detalles
        if (isset($_POST['producto'])) {
            foreach ($_POST['producto'] as $i => $idproducto) {
                $cantidad = $_POST['cantidad'][$i];
                $precio   = $_POST['precio_unitario'][$i];
                $conexion->query("INSERT INTO detallepedido (idfactura, idproducto, cantidad, precio) 
                                  VALUES ('$idfactura','$idproducto','$cantidad','$precio')");
            }
        }

        header("Location: imprimirFactura.php?idfactura=$idfactura");
        exit;
    }
}
?>
