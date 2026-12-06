<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuario_perfis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->enum('perfil', ['RESPONSAVEL', 'ESTUDANTE', 'PROFESSOR']);
            $table->unique(['usuario_id', 'perfil']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuario_perfis');
    }
};