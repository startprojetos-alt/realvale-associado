<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\City;
use App\Cooperative;

class CreateCooperativeCityTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create("cooperative_city", function (Blueprint $table) {
            $table->increments('id')->unsigned();
            
            $table->integer('cooperative_id')->unsigned();
            $table->foreign('cooperative_id')->references('id')->on(Cooperative::TABELA)->onDelete('restrict');
            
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
        Schema::dropIfExists("cooperative_city");
    }
}
