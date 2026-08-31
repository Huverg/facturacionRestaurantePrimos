<?php
use PHPUnit\Framework\TestCase;

class ClienteNoVacio extends TestCase
{
    public function testClienteNoVacio()
    {
        $cliente = "Juan Pérez";
        $this->assertNotEmpty($cliente);
    }
}
