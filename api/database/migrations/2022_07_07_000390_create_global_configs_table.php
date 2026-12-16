<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\GlobalConfigs;
use App\Account;

class CreateGlobalConfigsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(GlobalConfigs::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            
            $table->string('token',255);
            $table->string('cnpj',255);
            $table->string('titulo_empresa',255);
            $table->float('membership_value',30,2);

            $table->integer('account_id')->nullable()->unsigned();
            $table->foreign('account_id')->references('id')->on(Account::TABELA)->onDelete('restrict');

            $table->timestamps();
        });

        \DB::statement("ALTER TABLE " . GlobalConfigs::TABELA . " ADD `base64` LONGBLOB after account_id");
        \DB::statement("ALTER TABLE " . GlobalConfigs::TABELA . " ADD `assinatura` LONGBLOB after account_id");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists(GlobalConfigs::TABELA);
    }
}
