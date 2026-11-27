<?php
use PHPUnit\Framework\TestCase;

// PHPUnit se instala como dependencia de desarrollo con Composer y ejecuta estas pruebas desde vendor/bin/phpunit.
// Pruebas unitarias de reglas sencillas relacionadas con facturas y clientes.
class FacturaTest extends TestCase
{
    // Comprueba que el total incluya el IVA del 19 %.
    public function testCalculoTotalConIVA()
    {
        $subtotal = 100000;
        $iva = 0.19;
        // Se suma al subtotal el valor correspondiente al IVA.
        $total = $subtotal + ($subtotal * $iva);

        $this->assertEquals(119000, $total);
    }

    // Comprueba que se agregue una propina del 10 % al subtotal.
    public function testCalculoConPropina()
    {
        $subtotal = 100000;
        $propina = 0.10;
        // Se suma al subtotal el valor de la propina.
        $total = $subtotal + ($subtotal * $propina);

        $this->assertEquals(110000, $total);
    }

    // Verifica que el nombre del cliente no esté vacío.
    public function testClienteNoVacio()
    {
        $cliente = "Juan Pérez";
        $this->assertNotEmpty($cliente);
    }

    // Verifica que el número de factura use el prefijo esperado.
    public function testFormatoFactura()
    {
        $numeroFactura = "FAC-001";
        $this->assertStringStartsWith("FAC-", $numeroFactura);
    }
}
