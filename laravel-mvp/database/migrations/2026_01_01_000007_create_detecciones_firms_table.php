<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detecciones_firms', function (Blueprint $table): void {
            $table->id();
            $table->string('satelite', 40)->default('VIIRS_SNPP');
            $table->decimal('latitud', 10, 7);
            $table->decimal('longitud', 10, 7);
            $table->decimal('frp', 8, 2)->default(0);
            $table->decimal('brillo', 8, 2)->default(0);
            $table->string('confianza', 20)->default('nominal');
            $table->timestamp('fecha_adquisicion')->index();
            $table->string('fuente', 30)->default('nasa_firms');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detecciones_firms');
    }
};
