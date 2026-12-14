<?php

namespace Tests\Feature;

use App\Models\Actividad;
use App\Models\Categoria;
use App\Models\Organizacion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas automáticas de autenticación, autorización y reglas de negocio.
 * Ejecutar con:  php artisan test
 */
class SeguridadTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(string $rol): User
    {
        $u = User::factory()->create();
        $u->rol = $rol;
        $u->save();

        return $u;
    }

    private function actividadDe(User $ong, int $cupos = 2): Actividad
    {
        $org = new Organizacion(['nombre' => 'ONG prueba', 'descripcion' => str_repeat('Descripción de prueba. ', 3), 'distrito' => 'Huancayo']);
        $org->user_id = $ong->id;
        $org->verificada = true;
        $org->save();

        $categoria = Categoria::create(['nombre' => 'Cat '.uniqid(), 'icono' => 'heart']);

        return $org->actividades()->create([
            'categoria_id' => $categoria->id, 'titulo' => 'Actividad de prueba',
            'descripcion' => str_repeat('Texto de la actividad. ', 3), 'lugar' => 'Plaza',
            'distrito' => 'Huancayo', 'fecha' => now()->addDays(3)->toDateString(),
            'hora_inicio' => '09:00', 'hora_fin' => '12:00', 'cupos' => $cupos, 'estado' => 'publicada',
        ]);
    }

    public function test_paginas_publicas_cargan(): void
    {
        $this->get('/')->assertOk();
        $this->get('/actividades')->assertOk();
        $this->get('/login')->assertOk();
    }

    public function test_invitado_es_redirigido_al_login(): void
    {
        $this->get('/ong')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_registro_no_permite_elegir_rol_admin(): void
    {
        $this->post('/registro', [
            'name' => 'Intruso', 'email' => 'intruso@correo.pe', 'distrito' => 'Huancayo',
            'rol' => 'admin', 'password' => 'Clave2026', 'password_confirmation' => 'Clave2026',
            'acepta_terminos' => '1',
        ])->assertSessionHasErrors('rol');

        $this->assertDatabaseMissing('users', ['email' => 'intruso@correo.pe']);
    }

    public function test_voluntario_no_puede_entrar_al_panel_admin(): void
    {
        $this->actingAs($this->usuario('voluntario'))->get('/admin')->assertForbidden();
    }

    public function test_ong_no_puede_editar_actividad_de_otra_ong(): void
    {
        $actividad = $this->actividadDe($this->usuario('ong'));
        $otraOng = $this->usuario('ong');

        $this->actingAs($otraOng)->get("/ong/actividades/{$actividad->id}/edit")->assertForbidden();
    }

    public function test_voluntario_puede_postular_una_sola_vez(): void
    {
        $actividad = $this->actividadDe($this->usuario('ong'));
        $voluntario = $this->usuario('voluntario');

        $this->actingAs($voluntario)->post("/voluntario/actividades/{$actividad->id}/postular")->assertRedirect();
        $this->actingAs($voluntario)->post("/voluntario/actividades/{$actividad->id}/postular")->assertSessionHasErrors('postulacion');

        $this->assertSame(1, $actividad->postulaciones()->count());
    }

    public function test_login_bloquea_despues_de_cinco_intentos(): void
    {
        $usuario = $this->usuario('voluntario');

        foreach (range(1, 5) as $i) {
            $this->post('/login', ['email' => $usuario->email, 'password' => 'incorrecta']);
        }

        $this->post('/login', ['email' => $usuario->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_respuestas_incluyen_cabeceras_de_seguridad(): void
    {
        $this->get('/')->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }
}
