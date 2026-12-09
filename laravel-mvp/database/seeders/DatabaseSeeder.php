<?php

namespace Database\Seeders;

use App\Models\Alerta;
use App\Models\Brigada;
use App\Models\Comunidad;
use App\Models\DeteccionFirms;
use App\Models\Incidente;
use App\Models\ReporteCiudadano;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@willai.pe'],
            [
                'name' => 'Administrador COEP Parinacochas',
                'password' => Hash::make('admin12345'),
                'rol' => 'administrador',
                'telefono' => '966100200',
            ]
        );

        User::updateOrCreate(
            ['email' => 'operador@willai.pe'],
            [
                'name' => 'Operador COEL Coracora',
                'password' => Hash::make('operador123'),
                'rol' => 'operador',
                'telefono' => '966100201',
            ]
        );

        User::updateOrCreate(
            ['email' => 'ciudadano@willai.pe'],
            [
                'name' => 'Comunero de Chumpi',
                'password' => Hash::make('ciudadano123'),
                'rol' => 'ciudadano',
                'telefono' => '966100202',
            ]
        );

        $comunidadesData = [
            ['nombre' => 'Coracora Centro', 'distrito' => 'Coracora', 'latitud' => -15.0189, 'longitud' => -73.7806, 'poblacion_estimada' => 11200, 'altitud_msnm' => 3188, 'idioma_predominante' => 'Español / Quechua', 'en_riesgo' => true],
            ['nombre' => 'Chumpi', 'distrito' => 'Chumpi', 'latitud' => -15.0994, 'longitud' => -73.7764, 'poblacion_estimada' => 2850, 'altitud_msnm' => 3201, 'idioma_predominante' => 'Quechua / Español', 'en_riesgo' => true],
            ['nombre' => 'Pullo', 'distrito' => 'Pullo', 'latitud' => -15.1972, 'longitud' => -73.8167, 'poblacion_estimada' => 3400, 'altitud_msnm' => 3030, 'idioma_predominante' => 'Quechua / Español', 'en_riesgo' => false],
            ['nombre' => 'Puyusca (Incuyo)', 'distrito' => 'Puyusca', 'latitud' => -15.2508, 'longitud' => -73.5750, 'poblacion_estimada' => 2100, 'altitud_msnm' => 3290, 'idioma_predominante' => 'Quechua', 'en_riesgo' => true],
            ['nombre' => 'Upahuacho', 'distrito' => 'Upahuacho', 'latitud' => -14.8722, 'longitud' => -73.6944, 'poblacion_estimada' => 1650, 'altitud_msnm' => 3319, 'idioma_predominante' => 'Quechua', 'en_riesgo' => false],
            ['nombre' => 'Paucaray', 'distrito' => 'Coracora', 'latitud' => -15.0410, 'longitud' => -73.7290, 'poblacion_estimada' => 640, 'altitud_msnm' => 3420, 'idioma_predominante' => 'Quechua', 'en_riesgo' => true],
        ];

        $comunidades = [];
        foreach ($comunidadesData as $data) {
            $comunidades[$data['nombre']] = Comunidad::updateOrCreate(
                ['nombre' => $data['nombre']],
                $data
            );
        }

        $brigadaCoracora = Brigada::updateOrCreate(
            ['codigo' => 'BRIG-COR-01'],
            [
                'nombre' => 'Brigada Forestal COEL Coracora',
                'distrito' => 'Coracora',
                'lider' => 'Cmdt. Rubén Quispe',
                'telefono' => '966210101',
                'integrantes' => 12,
                'estado' => 'desplegada',
                'latitud' => -15.0210,
                'longitud' => -73.7750,
            ]
        );

        $brigadaChumpi = Brigada::updateOrCreate(
            ['codigo' => 'BRIG-CHU-02'],
            [
                'nombre' => 'Brigada Comunal Chumpi - Ichu',
                'distrito' => 'Chumpi',
                'lider' => 'Marisol Huamaní',
                'telefono' => '966210102',
                'integrantes' => 8,
                'estado' => 'disponible',
                'latitud' => -15.0980,
                'longitud' => -73.7790,
            ]
        );

        Brigada::updateOrCreate(
            ['codigo' => 'BRIG-PUY-03'],
            [
                'nombre' => 'Brigada Bofedales Puyusca',
                'distrito' => 'Puyusca',
                'lider' => 'Jorge Ccahuana',
                'telefono' => '966210103',
                'integrantes' => 10,
                'estado' => 'en_ruta',
                'latitud' => -15.2450,
                'longitud' => -73.5810,
            ]
        );

        $inc1 = Incidente::updateOrCreate(
            ['codigo' => 'INC-2026-001'],
            [
                'titulo' => 'Foco activo en ladera oeste de Paucaray',
                'descripcion' => 'Quema de pajonal andino (ichu) propagándose cuesta arriba con ráfagas de viento oeste-suroeste. Riesgo sobre bofedal comunal.',
                'distrito' => 'Coracora',
                'comunidad_id' => $comunidades['Paucaray']->id,
                'brigada_id' => $brigadaCoracora->id,
                'usuario_id' => $admin->id,
                'latitud' => -15.0385,
                'longitud' => -73.7412,
                'severidad' => 'critico',
                'estado' => 'activo',
                'area_afectada_ha' => 18.40,
                'origen' => 'mixto',
                'detectado_en' => now()->subHours(3),
            ]
        );

        $inc2 = Incidente::updateOrCreate(
            ['codigo' => 'INC-2026-002'],
            [
                'titulo' => 'Anomalía térmica en quebrada Chumpi Norte',
                'descripcion' => 'Detección VIIRS 375m confirmada por vigía comunal. Línea de defensa cortafuegos en ejecución.',
                'distrito' => 'Chumpi',
                'comunidad_id' => $comunidades['Chumpi']->id,
                'brigada_id' => $brigadaChumpi->id,
                'usuario_id' => $admin->id,
                'latitud' => -15.0875,
                'longitud' => -73.7680,
                'severidad' => 'alto',
                'estado' => 'en_control',
                'area_afectada_ha' => 7.25,
                'origen' => 'satelital',
                'detectado_en' => now()->subHours(7),
            ]
        );

        Incidente::updateOrCreate(
            ['codigo' => 'INC-2026-003'],
            [
                'titulo' => 'Amago controlado cerca de laguna Parinacochas',
                'descripcion' => 'Fuego rastrero contenido por brigada local antes de alcanzar zona de pastoreo.',
                'distrito' => 'Puyusca',
                'comunidad_id' => $comunidades['Puyusca (Incuyo)']->id,
                'brigada_id' => null,
                'usuario_id' => $admin->id,
                'latitud' => -15.2380,
                'longitud' => -73.6020,
                'severidad' => 'moderado',
                'estado' => 'controlado',
                'area_afectada_ha' => 2.10,
                'origen' => 'ciudadano',
                'detectado_en' => now()->subDay(),
            ]
        );

        ReporteCiudadano::firstOrCreate(
            ['nombre_reportante' => 'Lucía Condori', 'distrito' => 'Coracora'],
            [
                'incidente_id' => $inc1->id,
                'telefono' => '966450111',
                'descripcion' => 'Columna de humo denso subiendo por la quebrada hacia Paucaray, viento fuerte.',
                'latitud' => -15.0392,
                'longitud' => -73.7430,
                'estado' => 'verificado',
            ]
        );

        ReporteCiudadano::firstOrCreate(
            ['nombre_reportante' => 'Mateo Salazar', 'distrito' => 'Upahuacho'],
            [
                'incidente_id' => null,
                'telefono' => '966450222',
                'descripcion' => 'Posible quema agrícola sin control en sector alto de Upahuacho.',
                'latitud' => -14.8810,
                'longitud' => -73.7015,
                'estado' => 'pendiente',
            ]
        );

        Alerta::firstOrCreate(
            ['titulo' => 'Alerta Roja: Avance de fuego en ladera de Paucaray'],
            [
                'incidente_id' => $inc1->id,
                'comunidad_id' => $comunidades['Paucaray']->id,
                'usuario_id' => $admin->id,
                'mensaje' => 'No subir a combatir el fuego en pendiente empinada. Evacuar ganado hacia zona segura y esperar a la brigada COEL.',
                'mensaje_quechua' => 'Qata wichayman amapuni asuykuychu. Uywakunata qispichiy, brigada chayamunankama.',
                'nivel' => 'critica',
                'estado' => 'activa',
                'emitida_en' => now()->subHours(2),
            ]
        );

        Alerta::firstOrCreate(
            ['titulo' => 'Alerta Preventiva FWI Alto en Coracora y Chumpi'],
            [
                'incidente_id' => $inc2->id,
                'comunidad_id' => $comunidades['Chumpi']->id,
                'usuario_id' => $admin->id,
                'mensaje' => 'Humedad relativa inferior al 28% y ráfagas de viento mayores a 22 km/h. Prohibida toda quema de pastos.',
                'mensaje_quechua' => 'Wayra sinchi kachkan, amapuni ichuta kanaykuychu.',
                'nivel' => 'preventiva',
                'estado' => 'activa',
                'emitida_en' => now()->subHours(5),
            ]
        );

        if (DeteccionFirms::count() === 0) {
            DeteccionFirms::insert([
                [
                    'satelite' => 'VIIRS_SNPP',
                    'latitud' => -15.0385,
                    'longitud' => -73.7412,
                    'frp' => 34.80,
                    'brillo' => 342.50,
                    'confianza' => 'high',
                    'fecha_adquisicion' => now()->subHours(3),
                    'fuente' => 'nasa_firms',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'satelite' => 'VIIRS_NOAA20',
                    'latitud' => -15.0401,
                    'longitud' => -73.7395,
                    'frp' => 27.10,
                    'brillo' => 331.20,
                    'confianza' => 'nominal',
                    'fecha_adquisicion' => now()->subHours(2),
                    'fuente' => 'nasa_firms',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'satelite' => 'MODIS_AQUA',
                    'latitud' => -15.0875,
                    'longitud' => -73.7680,
                    'frp' => 19.40,
                    'brillo' => 318.90,
                    'confianza' => 'nominal',
                    'fecha_adquisicion' => now()->subHours(6),
                    'fuente' => 'nasa_firms',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
