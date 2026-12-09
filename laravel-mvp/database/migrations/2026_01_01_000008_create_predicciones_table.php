<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('predicciones', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('incidente_id')->nullable()->constrained('incidentes')->nullOnDelete();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('latitud', 10, 7);
            $table->decimal('longitud', 10, 7);
            $table->decimal('probabilidad_ocurrencia', 5, 4)->default(0);
            $table->string('nivel_riesgo', 25)->default('moderado')->index();
            $table->decimal('fwi', 6, 2)->default(0);
            $table->decimal('ffmc', 6, 2)->default(85);
            $table->decimal('isi', 6, 2)->default(0);
            $table->decimal('temperatura_c', 5, 2)->default(18);
            $table->decimal('humedad_pct', 5, 2)->default(40);
            $table->decimal('viento_kmh', 5, 2)->default(15);
            $table->decimal('dir_viento_grados', 5, 1)->default(270);
            $table->decimal('area_estimada_ha', 8, 2)->default(0);
            $table->json('geojson_propagacion')->nullable();
            $table->string('fuente_motor', 30)->default('python_ml');
            $table->json('metadatos')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('predicciones');
    }
};
