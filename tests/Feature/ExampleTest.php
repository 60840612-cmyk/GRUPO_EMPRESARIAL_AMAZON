<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_inicio_redirige_al_invitado_al_ingreso(): void
    {
        $respuesta = $this->get('/');

        $respuesta->assertRedirect(route('ingresar'));
    }
}
