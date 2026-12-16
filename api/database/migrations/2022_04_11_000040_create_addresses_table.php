<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Address;
use App\City;
use App\State;

class CreateAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Address::TABELA, function (Blueprint $table) {
            $table->increments('id');
            
            $table->string('cep',255)->nullable();
            $table->string('district',255)->nullable();
            $table->string('address',255)->nullable();
            $table->string('complement',255)->nullable();
            $table->string('number',5)->nullable();

            $table->integer('city_id')->unsigned()->nullable();
            $table->foreign('city_id')->references('id')->on(City::TABELA)->onDelete('restrict');
            
            $table->integer('state_id')->unsigned()->nullable();
            $table->foreign('state_id')->references('id')->on(State::TABELA)->onDelete('restrict');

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
        Schema::dropIfExists(Address::TABELA);
    }
}
