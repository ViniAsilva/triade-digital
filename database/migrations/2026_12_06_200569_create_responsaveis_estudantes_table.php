<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('responsaveis_estudantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('responsavel_id')->constrained('usuarios')->onDelete('cascade');
            $table->foreignId('estudante_id')->constrained('usuarios')->onDelete('cascade');
            
            // Tipo de parentesco: Pai, Mãe, Avó/Avô, Tutor legal ou Outro
            $table->enum('parentesco', ['PAI', 'MAE', 'AVO_A', 'TUTOR_LEGAL', 'OUTRO']);
            $table->string('parentesco_outro', 50)->nullable(); // Preenchido quando parentesco = OUTRO
            
            $table->timestamps();
            $table->unique(['responsavel_id', 'estudante_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('responsaveis_estudantes');
    }
};