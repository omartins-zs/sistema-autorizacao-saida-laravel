<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('autorizacao_saidas', function (Blueprint $table) {
            $table->id('id_controle_saida'); // ID correspondente ao CI
            $table->string('re', 20);
            $table->string('nome', 150);
            $table->foreignId('departamento_id')->nullable()->constrained('departamentos')->nullOnDelete();
            $table->string('departamento_codigo', 20)->nullable(); // mantendo para facilidade de busca
            $table->string('re_autorizador', 20)->nullable();
            $table->string('nome_autorizador', 150)->nullable();
            $table->tinyInteger('tipo_saida'); // 0 = Particular, 1 = A Serviço
            $table->tinyInteger('saida_retorno'); // 0 = Sem Retorno, 1 = Com Retorno
            $table->string('obs', 255)->nullable();
            $table->dateTime('hora_saida')->nullable();
            $table->dateTime('hora_retorno')->nullable();
            $table->tinyInteger('status')->default(0); // 0 = Em Saída/Pendente, 1 = Retornou, 2 = Sem Retorno
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // Usuário do sistema que registrou
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('autorizacao_saidas');
    }
};
