<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\City;
use App\Regional;

class CreateRegionalCityTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create("regional_city", function (Blueprint $table) {
            $table->increments('id')->unsigned();
            
            $table->integer('regional_id')->unsigned();
            $table->foreign('regional_id')->references('id')->on(Regional::TABELA)->onDelete('restrict');
            
            $table->integer('city_id')->unsigned();
            $table->foreign('city_id')->references('id')->on(City::TABELA)->onDelete('restrict');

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
        Schema::dropIfExists("regional_city");
    }
}
