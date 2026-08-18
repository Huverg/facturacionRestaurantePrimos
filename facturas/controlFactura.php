<?php
include("../conexion.php"); // Conexión a la BD

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = $_POST['accion'];

    // CREAR FACTURA
    if ($accion == "crear") {
        // 1. Recibir datos del formulario
        $cliente_nombre = $_POST['cliente_nombre']; // nombre escrito o elegido
        $idmesero       = $_POST['idmesero'];
        $fecha          = $_POST['fecha'];

        // 2. Verificar si el cliente ya existe en la BD
        $sqlCliente = "SELECT idcliente FROM cliente WHERE nombre = '$cliente_nombre'";
        $resCliente = $conexion->query($sqlCliente);

        if ($resCliente->num_rows > 0) {
            // Cliente existente
            $idcliente = $resCliente->fetch_assoc()['idcliente'];
        } else {
            // Cliente nuevo → insertar
            $conexion->query("INSERT INTO cliente (nombre) VALUES ('$cliente_nombre')");
            $idcliente = $conexion->insert_id;
        }

        // 3. Insertar factura
        $sqlFactura = "INSERT INTO factura (idcliente, idmesero, fecha) 
                       VALUES ('$idcliente','$idmesero','$fecha')";
        $conexion->query($sqlFactura);
        $idfactura = $conexion->insert_id; // ID de la nueva factura

        // 4. Insertar detalles de productos
        if (isset($_POST['producto'])) {
            foreach ($_POST['producto'] as $i => $idproducto) {
                $cantidad = $_POST['cantidad'][$i];
                $precio   = $_POST['precio_unitario'][$i];

                $sqlDetalle = "INSERT INTO detallepedido (idfactura, idproducto, cantidad, precio) 
                               VALUES ('$idfactura','$idproducto','$cantidad','$precio')";
                $conexion->query($sqlDetalle);
            }
        }

        // 5. Redirigir directamente a imprimirFactura.php
        header("Location: imprimirFactura.php?idfactura=$idfactura");
        exit;
    }

    // ELIMINAR FACTURA
    if ($accion == "eliminar") {
        $idfactura = $_POST['idfactura'];

        // Primero eliminar detalles
        $conexion->query("DELETE FROM detallepedido WHERE idfactura=$idfactura");
        // Luego eliminar la factura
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
    

    header("Location: imprimirFactura.php?idfactura=$idfactura");
    exit;
}

        $sql = "UPDATE factura 
                SET idcliente='$idcliente', idmesero='$idmesero', fecha='$fecha' 
                WHERE idfactura=$idfactura";
        $conexion->query($sql);

        header("Location: listarFacturas.php");
        exit;
    }
}

?>
