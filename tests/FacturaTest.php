<?php
use PHPUnit\Framework\TestCase;

class FacturaTest extends TestCase
{
    public function testCalculoTotalConIVA()
    {
        $subtotal = 100000;
        $iva = 0.19;
        $total = $subtotal + ($subtotal * $iva);

        $this->assertEquals(119000, $total);
    }

    public function testCalculoConPropina()
    {
        $subtotal = 100000;
        $propina = 0.10;
        $total = $subtotal + ($subtotal * $propina);

        $this->assertEquals(110000, $total);
    }

    public function testClienteNoVacio()
    {
        $cliente = "Juan Pérez";
        $this->assertNotEmpty($cliente);
    }

    public function testFormatoFactura()
    {
        $numeroFactura = "FAC-001";
        $this->assertStringStartsWith("FAC-", $numeroFactura);
    }
}
