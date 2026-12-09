<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comunidades', function (Blueprint $table): void {
            $table->id();
            $table->string('nombre', 120);
            $table->string('distrito', 100)->index();
            $table->decimal('latitud', 10, 7);
            $table->decimal('longitud', 10, 7);
            $table->unsignedInteger('poblacion_estimada')->default(0);
            $table->unsignedSmallInteger('altitud_msnm')->default(3200);
            $table->string('idioma_predominante', 60)->default('Quechua / Español');
            $table->boolean('en_riesgo')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comunidades');
    }
};
