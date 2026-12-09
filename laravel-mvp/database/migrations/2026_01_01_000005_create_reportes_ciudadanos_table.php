<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reportes_ciudadanos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('incidente_id')->nullable()->constrained('incidentes')->nullOnDelete();
            $table->string('nombre_reportante', 120);
            $table->string('telefono', 30)->nullable();
            $table->string('distrito', 100)->index();
            $table->text('descripcion');
            $table->decimal('latitud', 10, 7);
            $table->decimal('longitud', 10, 7);
            $table->string('evidencia_path', 255)->nullable();
            $table->string('estado', 25)->default('pendiente')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reportes_ciudadanos');
    }
};
