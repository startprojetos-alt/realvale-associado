<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\City;
use App\State;

class CreateCitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(City::TABELA, function (Blueprint $table) {

            $table->increments('id');
            $table->string('name',255);
            $table->string('ibge',255);

            $table->integer('state_id')->unsigned();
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
        Schema::dropIfExists(City::TABELA);
    }
}
