<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Regional;
use App\PriceTable;
use App\Address;

class CreateRegionalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Regional::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();

            $table->string('name',255);
            $table->string('cnpj',14);
            $table->string('telephone',16);
            $table->string('email',255);
            $table->string('status',20);
            $table->boolean('primary')->default(false);

            $table->integer('address_id')->unsigned()->nullable();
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
        Schema::dropIfExists(Regional::TABELA);
    }
}
