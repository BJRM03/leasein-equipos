<?php

namespace Tests\Feature;

use Tests\TestCase;

class PaginaPrincipalTest extends TestCase
{
    public function test_sirve_la_aplicacion_de_vue(): void
    {
        $this->withoutVite();

        $this->get('/')
            ->assertOk()
            ->assertSee('<div id="app"></div>', escape: false)
            ->assertSee('<html lang="es">', escape: false);
    }
}
