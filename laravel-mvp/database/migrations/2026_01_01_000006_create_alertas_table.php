<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alertas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('incidente_id')->nullable()->constrained('incidentes')->nullOnDelete();
            $table->foreignId('comunidad_id')->nullable()->constrained('comunidades')->nullOnDelete();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('titulo', 180);
            $table->text('mensaje');
            $table->text('mensaje_quechua')->nullable();
            $table->string('nivel', 25)->default('preventiva')->index();
            $table->string('estado', 25)->default('activa')->index();
            $table->timestamp('emitida_en')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alertas');
    }
};
