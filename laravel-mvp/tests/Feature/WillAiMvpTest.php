<?php

namespace Tests\Feature;

use App\Models\Incidente;
use App\Models\ReporteCiudadano;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WillAiMvpTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_dashboard_publico_y_formulario_reporte_cargan(): void
    {
        Http::fake([
            '*open-meteo*' => Http::response([
                'current' => [
                    'temperature_2m' => 18.5,
                    'relative_humidity_2m' => 30,
                    'precipitation' => 0,
                    'wind_speed_10m' => 17.2,
                    'wind_direction_10m' => 250,
                ],
            ], 200),
            '*127.0.0.1:8001/health' => Http::response(['status' => 'ok', 'model_loaded' => true], 200),
        ]);

        $this->get('/')->assertOk()->assertSee('Alerta temprana y predicción inteligente');
        $this->get('/mapa')->assertOk()->assertSee('Centro de Mando');
        $this->get('/login')->assertOk();
        $this->get('/reportes/nuevo')->assertOk();
    }

    public function test_login_y_crud_de_incidentes(): void
    {
        $admin = User::where('email', 'admin@willai.pe')->firstOrFail();

        $this->post('/login', [
            'email' => 'admin@willai.pe',
            'password' => 'admin12345',
        ])->assertRedirect('/mapa');

        $this->actingAs($admin)
            ->post('/incidentes', [
                'titulo' => 'Foco de prueba en Coracora',
                'descripcion' => 'Prueba automatizada',
                'distrito' => 'Coracora',
                'latitud' => -15.025,
                'longitud' => -73.771,
                'severidad' => 'alto',
                'estado' => 'activo',
                'area_afectada_ha' => 4.5,
                'origen' => 'satelital',
            ])
            ->assertRedirect();

        $incidente = Incidente::where('titulo', 'Foco de prueba en Coracora')->firstOrFail();
        $this->actingAs($admin)->get("/incidentes/{$incidente->id}")->assertOk();
        $this->actingAs($admin)->get("/incidentes/{$incidente->id}/edit")->assertOk();

        $this->actingAs($admin)
            ->put("/incidentes/{$incidente->id}", [
                'titulo' => 'Foco actualizado en Coracora',
                'descripcion' => 'Controlado por brigada',
                'distrito' => 'Coracora',
                'latitud' => -15.025,
                'longitud' => -73.771,
                'severidad' => 'moderado',
                'estado' => 'controlado',
                'area_afectada_ha' => 5.0,
                'origen' => 'mixto',
            ])
            ->assertRedirect("/incidentes/{$incidente->id}");

        $this->assertDatabaseHas('incidentes', ['id' => $incidente->id, 'estado' => 'controlado']);

        $this->actingAs($admin)
            ->delete("/incidentes/{$incidente->id}")
            ->assertRedirect('/incidentes');

        $this->assertDatabaseMissing('incidentes', ['id' => $incidente->id]);
    }

    public function test_reporte_ciudadano_y_conversion_a_incidente(): void
    {
        $admin = User::where('email', 'admin@willai.pe')->firstOrFail();

        $this->post('/reportes', [
            'nombre_reportante' => 'Carlos Quispe',
            'telefono' => '966999888',
            'distrito' => 'Chumpi',
            'descripcion' => 'Humo intenso en quebrada',
            'latitud' => -15.095,
            'longitud' => -73.775,
        ])->assertRedirect('/reportes');

        $reporte = ReporteCiudadano::where('nombre_reportante', 'Carlos Quispe')->firstOrFail();

        $this->actingAs($admin)
            ->patch("/reportes/{$reporte->id}/estado", [
                'estado' => 'verificado',
                'crear_incidente' => 1,
            ])
            ->assertRedirect();

        $reporte->refresh();
        $this->assertSame('verificado', $reporte->estado);
        $this->assertNotNull($reporte->incidente_id);
    }

    public function test_prediccion_con_microservicio_python_y_fallback_php(): void
    {
        $admin = User::where('email', 'admin@willai.pe')->firstOrFail();

        Http::fake([
            '*127.0.0.1:8001/predict/ocurrencia' => Http::response([
                'probabilidad_ocurrencia' => 0.78,
                'nivel_riesgo' => 'critico',
                'fwi' => 28.4,
                'ffmc' => 91.2,
                'isi' => 10.5,
                'fuente_motor' => 'python_ml',
            ], 200),
            '*127.0.0.1:8001/predict/simulacion' => Http::response([
                'area_estimada_ha' => 42.5,
                'geojson' => ['type' => 'FeatureCollection', 'features' => []],
                'metadatos' => ['dem_usado' => true],
            ], 200),
        ]);

        $this->actingAs($admin)
            ->post('/predicciones', [
                'latitud' => -15.0385,
                'longitud' => -73.7412,
                'temperatura_c' => 21.0,
                'humedad_pct' => 26.0,
                'viento_kmh' => 22.0,
                'dir_viento_grados' => 250,
            ])
            ->assertRedirect('/predicciones');

        $this->assertDatabaseHas('predicciones', [
            'fuente_motor' => 'python_ml',
            'nivel_riesgo' => 'critico',
        ]);
    }

    public function test_comando_artisan_firms_sync(): void
    {
        $this->artisan('firms:sync')->assertExitCode(0);
    }
}
