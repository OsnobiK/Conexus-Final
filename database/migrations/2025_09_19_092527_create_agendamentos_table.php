<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Esta tabela não precisa de um 'id' próprio, ela só conecta as outras duas.
        Schema::create('agendamentos', function (Blueprint $table) {
            
            // Coluna para o ID do usuário, com a chave estrangeira
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');

            // Coluna para o ID da sala, com a chave estrangeira
            $table->foreignId('sala_id')->constrained('salas')->onDelete('cascade');

            // Define que a combinação de usuario_id e sala_id deve ser única.
            // Isso impede que um mesmo usuário agende a mesma sala mais de uma vez.
            $table->primary(['usuario_id', 'sala_id']);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agendamentos');
    }
};