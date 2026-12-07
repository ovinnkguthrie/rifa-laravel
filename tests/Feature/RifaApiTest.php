<?php

namespace Tests\Feature;

use Tests\TestCase;

class RifaApiTest extends TestCase
{
    private function resetData(): void
    {
        copy(base_path('tests/Fixtures/participantes.json'), storage_path('app/data/participantes.json'));
        copy(base_path('tests/Fixtures/premios.json'), storage_path('app/data/premios.json'));
    }

    protected function setUp(): void
    {
        parent::setUp();
        if (!is_dir(storage_path('app/data'))) {
            mkdir(storage_path('app/data'), 0755, true);
        }
        $this->resetData();
    }

    public function test_requiere_sesion(): void
    {
        $this->getJson('/api/participantes')
            ->assertStatus(401)
            ->assertJson(['mensaje' => 'Debe iniciar sesion']);
    }

    public function test_login_y_logout(): void
    {
        $this->postJson('/api/login', ['usuario' => 'userupla', 'password' => 'upla123'])
            ->assertStatus(200)
            ->assertJson(['mensaje' => 'Inicio de sesion correcto']);

        $this->getJson('/api/participantes')->assertStatus(200);

        $this->getJson('/api/logout')->assertJson(['mensaje' => 'Sesion cerrada correctamente']);

        $this->getJson('/api/participantes')->assertStatus(401);
    }

    public function test_login_incorrecto(): void
    {
        $this->postJson('/api/login', ['usuario' => 'x', 'password' => 'y'])
            ->assertStatus(401)
            ->assertJson(['mensaje' => 'Usuario o contraseña incorrectos']);
    }

    public function test_metodo_no_permitido(): void
    {
        $this->getJson('/api/login')->assertStatus(405);
        $this->postJson('/api/logout')->assertStatus(200);
    }

    public function test_crud_participantes(): void
    {
        $this->postJson('/api/login', ['usuario' => 'userupla', 'password' => 'upla123']); fwrite(STDERR, "
");

        $this->postJson('/api/registrar', [
            'nombre' => ' Ana ',
            'apellido' => 'Perez',
            'numero_rifa' => '77',
        ])->assertStatus(201)->assertJson([
            'mensaje' => 'Participante registrado correctamente',
            'participante' => [
                'id' => 6,
                'nombre' => 'Ana',
                'apellido' => 'Perez',
                'numero_rifa' => 77,
            ],
        ]);

        $this->postJson('/api/registrar', ['nombre' => '', 'apellido' => 'Perez', 'numero_rifa' => 5])
            ->assertStatus(400);

        $this->postJson('/api/actualizar', [
            'id' => 2,
            'nombre' => 'Santiago',
            'apellido' => 'Ulpin',
            'numero_rifa' => 99,
        ])->assertStatus(200)->assertJson(['mensaje' => 'Participante actualizado correctamente']);

        $this->postJson('/api/actualizar', ['id' => 999, 'nombre' => 'a', 'apellido' => 'b', 'numero_rifa' => 1])
            ->assertStatus(404);

        $this->getJson('/api/eliminar?id=abc')->assertStatus(400);
        $this->getJson('/api/eliminar?id=1')->assertStatus(200);
        $this->getJson('/api/eliminar?id=1')->assertStatus(404);
    }

    public function test_premios(): void
    {
        $this->postJson('/api/login', ['usuario' => 'userupla', 'password' => 'upla123']); fwrite(STDERR, "
");

        $this->getJson('/api/premios')
            ->assertStatus(200)
            ->assertJsonFragment(['nombre' => 'Primer premio']);
    }

    public function test_flujo_web(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Resuelve la operacion');

        $this->withSession(['captcha' => 5])
            ->post('/', [
                'usuario' => 'userupla',
                'password' => 'upla123',
                'respuesta_captcha' => 5,
            ])->assertRedirect('/panel');

        $this->withSession(['autenticado' => true, 'usuario' => 'userupla', 'cantidad' => 0])
            ->post('/rifa', ['accion' => 'agregar'])
            ->assertRedirect('/rifa');

        $this->withSession(['autenticado' => true, 'usuario' => 'userupla', 'cantidad' => 1])
            ->get('/rifa')->assertSee('Total: 2000');

        $this->withSession(['autenticado' => true, 'usuario' => 'userupla'])
            ->get('/buscar?nombre=Diego&apellido=Ulpin&ciudad=La%20Calera&categoria=Grupo%20B&buscar=1')
            ->assertSee('Participante encontrado');

        $this->withSession(['autenticado' => true, 'usuario' => 'userupla'])
            ->get('/buscar?nombre=X&apellido=Y&ciudad=Z&categoria=W&buscar=1')
            ->assertSee('Participante no encontrado');

        $this->flushSession();
        $this->get('/panel')->assertRedirect('/');
    }
}
