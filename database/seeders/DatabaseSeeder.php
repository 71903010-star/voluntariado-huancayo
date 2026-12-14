<?php

namespace Database\Seeders;

use App\Models\Actividad;
use App\Models\Categoria;
use App\Models\Organizacion;
use App\Models\Postulacion;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Datos de DEMOSTRACIÓN para probar la aplicación.
 * Las organizaciones y personas son ficticias.
 *
 * Usuarios creados (contraseña de todos: Clave2026):
 *   admin@redvoluntaria.pe     -> administrador
 *   comedor@redvoluntaria.pe   -> ONG "Comedor Popular Virgen de Cocharcas"
 *   verde@redvoluntaria.pe     -> ONG "Colectivo Huancayo Verde"
 *   albergue@redvoluntaria.pe  -> ONG (pendiente de verificación)
 *   ana@correo.pe              -> voluntaria
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $clave = 'Clave2026';

        // ---------- Categorías ----------
        $categorias = collect([
            ['Alimentación', 'basket', 'Comedores populares, ollas comunes y bancos de alimentos.'],
            ['Educación', 'book', 'Reforzamiento escolar, lectura y alfabetización digital.'],
            ['Medio ambiente', 'tree', 'Reforestación, limpieza de ríos y reciclaje.'],
            ['Adulto mayor', 'person-hearts', 'Acompañamiento y actividades para adultos mayores.'],
            ['Salud', 'heart-pulse', 'Campañas de salud y prevención.'],
            ['Animales', 'emoji-smile', 'Albergues y campañas de adopción.'],
        ])->mapWithKeys(fn ($c) => [$c[0] => Categoria::create(['nombre' => $c[0], 'icono' => $c[1], 'descripcion' => $c[2]])]);

        // ---------- Usuarios ----------
        $crear = function (string $nombre, string $correo, string $rol, string $distrito) use ($clave) {
            $u = new User(['name' => $nombre, 'email' => $correo, 'password' => $clave, 'distrito' => $distrito, 'telefono' => '9'.random_int(10000000, 99999999)]);
            $u->rol = $rol;
            $u->email_verified_at = now();
            $u->save();

            return $u;
        };

        $crear('Administrador', 'admin@redvoluntaria.pe', 'admin', 'Huancayo');
        $ongComedor = $crear('Rosa Quispe', 'comedor@redvoluntaria.pe', 'ong', 'Chilca');
        $ongVerde = $crear('Luis Huamán', 'verde@redvoluntaria.pe', 'ong', 'El Tambo');
        $ongAlbergue = $crear('Carmen Rojas', 'albergue@redvoluntaria.pe', 'ong', 'Pilcomayo');

        $voluntarios = collect([
            ['Ana Torres', 'ana@correo.pe', 'El Tambo'],
            ['Jorge Mendoza', 'jorge@correo.pe', 'Huancayo'],
            ['Lucía Poma', 'lucia@correo.pe', 'Chilca'],
            ['Diego Ccanto', 'diego@correo.pe', 'El Tambo'],
            ['María Ñaupari', 'maria@correo.pe', 'Huancán'],
            ['Kevin Rivera', 'kevin@correo.pe', 'Huancayo'],
        ])->map(fn ($v) => $crear($v[0], $v[1], 'voluntario', $v[2]));

        // ---------- Organizaciones ----------
        $orgComedor = $this->organizacion($ongComedor, [
            'nombre' => 'Comedor Popular Virgen de Cocharcas',
            'descripcion' => 'Comedor popular que prepara almuerzos diarios para familias de bajos recursos y adultos mayores del distrito de Chilca.',
            'direccion' => 'Jr. Ejemplo 123', 'distrito' => 'Chilca',
        ], true);

        $orgVerde = $this->organizacion($ongVerde, [
            'nombre' => 'Colectivo Huancayo Verde',
            'descripcion' => 'Grupo de jóvenes que organiza campañas de reforestación, limpieza del río Shullcas y educación ambiental en colegios.',
            'direccion' => 'Av. Ejemplo 456', 'distrito' => 'El Tambo',
        ], true);

        $this->organizacion($ongAlbergue, [
            'nombre' => 'Albergue Patitas del Valle',
            'descripcion' => 'Albergue que rescata perros y gatos abandonados y promueve la adopción responsable en el valle del Mantaro.',
            'distrito' => 'Pilcomayo',
        ], false);

        // ---------- Actividades ----------
        $reparto = $orgComedor->actividades()->create([
            'categoria_id' => $categorias['Alimentación']->id,
            'titulo' => 'Apoyo en preparación y reparto de almuerzos',
            'descripcion' => "Ayuda a pelar verduras, servir y repartir los almuerzos del día.\nIdeal para estudiantes con tiempo los sábados.",
            'requisitos' => 'Mayor de 16 años. Llevar mandil y gorro.',
            'lugar' => 'Local del comedor', 'distrito' => 'Chilca',
            'fecha' => now()->addDays(5)->toDateString(), 'hora_inicio' => '09:00', 'hora_fin' => '13:00',
            'cupos' => 6, 'estado' => 'publicada',
        ]);

        $orgComedor->actividades()->create([
            'categoria_id' => $categorias['Educación']->id,
            'titulo' => 'Reforzamiento escolar para hijos de las madres del comedor',
            'descripcion' => 'Apoyo en tareas de matemática y comunicación a niños de primaria mientras sus madres cocinan.',
            'lugar' => 'Local del comedor', 'distrito' => 'Chilca',
            'fecha' => now()->addDays(9)->toDateString(), 'hora_inicio' => '15:00', 'hora_fin' => '17:30',
            'cupos' => 4, 'estado' => 'publicada',
        ]);

        $orgVerde->actividades()->create([
            'categoria_id' => $categorias['Medio ambiente']->id,
            'titulo' => 'Reforestación en la ribera del río Shullcas',
            'descripcion' => 'Plantaremos quinuales y colles en la ribera del río. Se brindarán herramientas y refrigerio.',
            'requisitos' => 'Ropa cómoda, gorro, bloqueador y botella de agua.',
            'lugar' => 'Puente Centenario (punto de encuentro)', 'distrito' => 'El Tambo',
            'fecha' => now()->addDays(12)->toDateString(), 'hora_inicio' => '07:30', 'hora_fin' => '12:30',
            'cupos' => 20, 'estado' => 'publicada',
        ]);

        // Actividad pasada con asistencia registrada (para mostrar horas y constancia).
        $limpieza = $orgVerde->actividades()->create([
            'categoria_id' => $categorias['Medio ambiente']->id,
            'titulo' => 'Limpieza del parque y recojo de residuos reciclables',
            'descripcion' => 'Recojo y clasificación de residuos sólidos en el parque, con charla de reciclaje para vecinos.',
            'lugar' => 'Parque principal', 'distrito' => 'El Tambo',
            'fecha' => now()->subDays(7)->toDateString(), 'hora_inicio' => '08:00', 'hora_fin' => '11:00',
            'cupos' => 10, 'estado' => 'finalizada',
        ]);

        // ---------- Postulaciones ----------
        foreach ($voluntarios->take(4) as $i => $voluntario) {
            $p = new Postulacion(['motivacion' => 'Quiero aportar a mi comunidad.']);
            $p->user_id = $voluntario->id;
            $p->estado = 'asistio';
            $p->horas = 3;
            $limpieza->postulaciones()->save($p);
        }

        foreach ($voluntarios->slice(0, 3) as $i => $voluntario) {
            $p = new Postulacion(['motivacion' => 'Tengo los sábados libres y me gusta cocinar.']);
            $p->user_id = $voluntario->id;
            $p->estado = $i === 0 ? 'aceptada' : 'pendiente';
            $reparto->postulaciones()->save($p);
        }
    }

    private function organizacion(User $responsable, array $datos, bool $verificada): Organizacion
    {
        $org = new Organizacion($datos);
        $org->user_id = $responsable->id;
        $org->verificada = $verificada;
        $org->save();

        return $org;
    }
}
