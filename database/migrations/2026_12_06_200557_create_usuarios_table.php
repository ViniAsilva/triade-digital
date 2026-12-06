<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('nome_completo', 150);
            $table->string('cpf', 14)->nullable()->unique();        // Usado na Tela 02 (Login)
            $table->string('matricula', 30)->nullable()->unique();  // Usado por estudantes
            $table->string('telefone_sms', 20)->nullable();         // Para código SMS (Tela 02)
            $table->string('senha')->nullable();                    // Fica nulo até o Primeiro Acesso
            $table->boolean('primeiro_acesso_concluido')->default(false);
            $table->enum('idioma', ['PT', 'ES'])->default('PT');    // Seletor PT / ES no topo
            $table->string('codigo_sms', 6)->nullable();
            $table->timestamp('codigo_sms_expira_em')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};