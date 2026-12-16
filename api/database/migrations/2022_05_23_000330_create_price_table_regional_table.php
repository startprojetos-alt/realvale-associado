<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Regional;
use App\PriceTable;

class CreatePriceTableRegionalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create("price_table_regional", function (Blueprint $table) {
            $table->increments('id')->unsigned();
            
            $table->integer('regional_id')->unsigned();
            $table->foreign('regional_id')->references('id')->on(Regional::TABELA)->onDelete('restrict');
            
            $table->integer('price_table_id')->unsigned();
            $table->foreign('price_table_id')->references('id')->on(PriceTable::TABELA)->onDelete('restrict');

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
        Schema::dropIfExists("price_table_regional");
    }
}
