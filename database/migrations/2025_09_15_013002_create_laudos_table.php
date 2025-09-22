<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
                Schema::create('laudos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            
            // Dados do paciente
            $table->string('nome', 120);
            $table->date('data_nascimento');
            $table->string('rg', 20); // AUMENTADO de 10 para 20
            $table->string('cpf', 20); // AUMENTADO de 11 para 20

            // Dados do médico
            $table->string('medico', 120);
            $table->string('crm', 20); // AUMENTADO por segurança
            $table->string('especialidade', 120);
            $table->string('contato_medico', 20); // AUMENTADO de 15 para 20

            // Informações do laudo
            $table->text('detalhes');
            $table->string('diagnostico', 120);
            $table->string('arquivo_pdf')->nullable();
            $table->string('condicao')->default('pendente');

            $table->timestamps();
        });

    }

    public function down()
    {
        Schema::dropIfExists('laudos');
    }
};