<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Cooperative;
use App\Address;

class CreateCooperativesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Cooperative::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->string('name',255);
            $table->string('cnpj',14);
            $table->string('telephone',30);
            $table->string('email',255);
            $table->string('status',50);
            $table->boolean('primary')->default(false);

            $table->integer('address_id')->unsigned();
            $table->foreign('address_id')->references('id')->on(Address::TABELA)->onDelete('restrict');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists(Cooperative::TABELA);
    }
}
