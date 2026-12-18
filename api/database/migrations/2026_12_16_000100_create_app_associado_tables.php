<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabelas do App do Associado. Cadastro, veículos e boletos vêm do SGA;
 * aqui ficam só a conta de acesso ao app e o que o SGA não guarda.
 */
class CreateAppAssociadoTables extends Migration
{
    public function up()
    {
        Schema::create('app_associados', function (Blueprint $table) {
            $table->increments('id');
            $table->string('documento', 14)->unique(); // CPF ou CNPJ, só dígitos
            $table->string('nome')->nullable();
            $table->string('sga_codigo_associado')->nullable();
            $table->string('password')->nullable(); // bcrypt; null = ainda usa a senha inicial RV+documento
            $table->boolean('must_change_password')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();
        });

        Schema::create('app_tokens', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('associado_id');
            $table->string('token_hash', 64)->unique();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->foreign('associado_id')->references('id')->on('app_associados')->onDelete('cascade');
        });

        Schema::create('app_eventos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('protocolo', 20)->unique();
            $table->unsignedInteger('associado_id');
            $table->string('placa', 10);
            $table->string('tipo', 50);
            $table->text('descricao')->nullable();
            $table->dateTime('data_ocorrencia')->nullable();
            $table->string('local')->nullable();
            $table->string('latitude', 30)->nullable();
            $table->string('longitude', 30)->nullable();
            $table->json('terceiro')->nullable();
            $table->unsignedTinyInteger('etapa')->default(0); // ver AppEvento::ETAPAS
            $table->string('oficina_nome')->nullable();
            $table->string('oficina_endereco')->nullable();
            $table->string('oficina_telefone', 30)->nullable();
            $table->date('previsao_entrega')->nullable();
            $table->decimal('participacao', 12, 2)->nullable();
            $table->string('sga_codigo_evento')->nullable();
            $table->unsignedTinyInteger('avaliacao')->nullable();
            $table->timestamps();
            $table->foreign('associado_id')->references('id')->on('app_associados')->onDelete('cascade');
        });

        Schema::create('app_evento_historicos', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('evento_id');
            $table->unsignedTinyInteger('etapa')->nullable();
            $table->string('descricao');
            $table->timestamps();
            $table->foreign('evento_id')->references('id')->on('app_eventos')->onDelete('cascade');
        });

        Schema::create('app_evento_mensagens', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('evento_id');
            $table->string('autor', 20); // associado | analista
            $table->unsignedInteger('user_id')->nullable(); // analista (users) quando autor = analista
            $table->text('texto');
            $table->timestamps();
            $table->foreign('evento_id')->references('id')->on('app_eventos')->onDelete('cascade');
        });

        Schema::create('app_evento_arquivos', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('evento_id');
            $table->string('tipo', 20); // foto | audio | bo | reparo
            $table->string('rotulo')->nullable(); // ex.: Frente, Traseira
            $table->string('path');
            $table->timestamps();
            $table->foreign('evento_id')->references('id')->on('app_eventos')->onDelete('cascade');
        });

        Schema::create('app_assistencias', function (Blueprint $table) {
            $table->increments('id');
            $table->string('protocolo', 20)->unique();
            $table->unsignedInteger('associado_id');
            $table->string('placa', 10);
            $table->string('servico', 50);
            $table->string('endereco')->nullable();
            $table->string('latitude', 30)->nullable();
            $table->string('longitude', 30)->nullable();
            $table->string('referencia')->nullable();
            $table->string('destino')->nullable();
            $table->string('status', 20)->default('recebido'); // recebido | a_caminho | no_local | concluido | cancelado
            $table->string('prestador_nome')->nullable();
            $table->string('prestador_telefone', 30)->nullable();
            $table->string('prestador_placa', 10)->nullable();
            $table->unsignedSmallInteger('eta_minutos')->nullable();
            $table->unsignedTinyInteger('avaliacao')->nullable();
            $table->string('sga_codigo_atendimento')->nullable();
            $table->timestamps();
            $table->foreign('associado_id')->references('id')->on('app_associados')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('app_assistencias');
        Schema::dropIfExists('app_evento_arquivos');
        Schema::dropIfExists('app_evento_mensagens');
        Schema::dropIfExists('app_evento_historicos');
        Schema::dropIfExists('app_eventos');
        Schema::dropIfExists('app_tokens');
        Schema::dropIfExists('app_associados');
    }
}
