<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incidentes', function (Blueprint $table): void {
            $table->id();
            $table->string('codigo', 40)->unique();
            $table->string('titulo', 180);
            $table->text('descripcion')->nullable();
            $table->string('distrito', 100)->index();
            $table->foreignId('comunidad_id')->nullable()->constrained('comunidades')->nullOnDelete();
            $table->foreignId('brigada_id')->nullable()->constrained('brigadas')->nullOnDelete();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('latitud', 10, 7);
            $table->decimal('longitud', 10, 7);
            $table->string('severidad', 20)->default('moderado')->index();
            $table->string('estado', 25)->default('activo')->index();
            $table->decimal('area_afectada_ha', 8, 2)->default(0);
            $table->string('origen', 25)->default('satelital');
            $table->timestamp('detectado_en')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incidentes');
    }
};
