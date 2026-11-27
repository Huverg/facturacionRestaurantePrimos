<?php
// index.php - Menú principal del sistema Restaurante Primos

// Este archivo funciona como página de inicio: desde aquí se entra a cada módulo.
?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <title>Sistema Restaurante Primos</title>
    <!-- Bootstrap local aporta los estilos visuales del menú. -->
    <link rel="stylesheet" href="css/bootstrap-5.1.3-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-5.1.3-dist/style.css">
   
</head>
<body>
    <div class="container mt-4">
        <!-- Título principal -->
        <h1>Sistema Restaurante Primos</h1>
        <p> Selecciona una opción del menú:</p>

        <!-- Cada enlace abre el listado principal del módulo correspondiente. -->
        <ul class="list-unstyled">
            <li><a href="facturas/listarFacturas.php">Facturación</a></li>
            <li><a href="clientes/listarClientes.php">Clientes</a></li>
            <li><a href="productos/listarProductos.php">Productos</a></li>
            <li><a href="inventario/listarInventario.php">Inventario</a></li>
            <li><a href="detalles/listarDetalles.php">Detalle Productos</a></li>
            <li><a href="meseros/listarMeseros.php">Meseros</a></li>
        </ul>
    </div>
    <!-- Carga el JavaScript de Bootstrap para componentes interactivos. -->
    <script src="css/bootstrap-5.1.3-dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
