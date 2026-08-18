<?php
// index.php - Menú principal del sistema Restaurante Primos
// Este archivo NO hace consultas a la base de datos.
// Su único propósito es mostrar las opciones principales del sistema
// y redirigir al usuario a los módulos correspondientes (Clientes, Productos, etc.)
?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <title>Sistema Restaurante Primos</title>
    <!-- Enlace a Bootstrap para estilos  -->
    <link rel="stylesheet" href="css/bootstrap-5.1.3-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-5.1.3-dist/style.css">
   
</head>
<body>
    <div class="container mt-4">
        <!-- Título principal -->
        <h1>Sistema Restaurante Primos</h1>
        <p> Selecciona una opción del menú:</p>

        <!-- Menú principal -->
        <ul class="list-unstyled">
            <!-- Cada enlace lleva al módulo correspondiente -->
            <li><a href="facturas/listarFacturas.php">Facturación</a></li>
            <li><a href="clientes/listarClientes.php">Clientes</a></li>
            <li><a href="productos/listarProductos.php">Productos</a></li>
            <li><a href="detalles/listarDetalles.php">Detalle Productos</a></li>
            <li><a href="meseros/listarMeseros.php">Meseros</a></li>
        </ul>
    </div>


    <script src="css/bootstrap-5.1.3-dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
