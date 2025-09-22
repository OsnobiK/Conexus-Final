<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicos', function (Blueprint $table) {
            $table->id();

            // A Chave Estrangeira que cria a relação um-para-um
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            
            // Campos obrigatórios APENAS para médicos
            $table->string('crm', 20)->unique();
            $table->string('especialidade', 120);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicos');
    }
};