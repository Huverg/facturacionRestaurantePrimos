<?php
include("../conexion.php"); // Conexión a la base de datos

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = $_POST['accion'];

    /* =========================
       CREAR FACTURA
       ========================= */
    if ($accion == "crear") {
        $cliente_nombre = mysqli_real_escape_string($conexion, $_POST['cliente_nombre']);
        $idmesero       = $_POST['idmesero'];
        $fecha          = $_POST['fecha'];

        // Verificar cliente
        $sqlCliente = "SELECT idcliente FROM cliente WHERE nombre = '$cliente_nombre'";
        $resCliente = $conexion->query($sqlCliente);

        if ($resCliente->num_rows > 0) {
            $idcliente = $resCliente->fetch_assoc()['idcliente'];
        } else {
            $conexion->query("INSERT INTO cliente (nombre) VALUES ('$cliente_nombre')");
            $idcliente = $conexion->insert_id;
        }

        // Insertar cabecera
        $conexion->query("INSERT INTO factura (idcliente, idmesero, fecha) 
                          VALUES ('$idcliente','$idmesero','$fecha')");
        $idfactura = $conexion->insert_id;

        // Insertar detalles
        if (isset($_POST['producto'])) {
            foreach ($_POST['producto'] as $i => $idproducto) {
                $cantidad = $_POST['cantidad'][$i];
                $precio   = $_POST['precio_unitario'][$i];
                if ($cantidad > 0 && $precio > 0) {
                    $conexion->query("INSERT INTO detallepedido (idfactura, idproducto, cantidad, precio) 
                                      VALUES ('$idfactura','$idproducto','$cantidad','$precio')");
                }
            }
        }

        header("Location: imprimirFactura.php?idfactura=$idfactura");
        exit;
    }

    /* =========================
       ELIMINAR FACTURA
       ========================= */
    if ($accion == "eliminar") {
        $idfactura = $_POST['idfactura'];
        $conexion->query("DELETE FROM detallepedido WHERE idfactura=$idfactura");
        $conexion->query("DELETE FROM factura WHERE idfactura=$idfactura");
        header("Location: listarFacturas.php");
        exit;
    }

    /* =========================
       EDITAR FACTURA
       ========================= */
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
                if ($cantidad > 0 && $precio > 0) {
                    $conexion->query("INSERT INTO detallepedido (idfactura, idproducto, cantidad, precio) 
                                      VALUES ('$idfactura','$idproducto','$cantidad','$precio')");
                }
            }
        }

        header("Location: imprimirFactura.php?idfactura=$idfactura");
        exit;
    }
}
?>
