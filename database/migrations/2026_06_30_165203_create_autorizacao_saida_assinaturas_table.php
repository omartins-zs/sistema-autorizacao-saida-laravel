<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('autorizacao_saida_assinaturas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('autorizacao_saida_id');
            $table->string('re', 20);
            $table->string('nome', 150)->nullable();
            $table->dateTime('data');
            $table->tinyInteger('status'); // 1 = Autorizou Saída, 2 = Liberou Saída, 3 = Confirmou Retorno
            $table->timestamps();

            // Chave estrangeira ligando à tabela de saídas
            $table->foreign('autorizacao_saida_id')
                  ->references('id_controle_saida')
                  ->on('autorizacao_saidas')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('autorizacao_saida_assinaturas');
    }
};
