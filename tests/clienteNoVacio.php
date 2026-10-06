<?php
use PHPUnit\Framework\TestCase;

// Prueba sencilla de ejemplo para verificar que un nombre de cliente tenga contenido.
class ClienteNoVacio extends TestCase
{
    public function testClienteNoVacio()
    {
        $cliente = "Juan Pérez";
        $this->assertNotEmpty($cliente);
    }
}
