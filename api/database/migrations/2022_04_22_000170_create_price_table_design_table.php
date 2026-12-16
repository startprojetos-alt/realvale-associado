<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\PriceTable;
use App\Design;

class CreatePriceTableDesignTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create("price_table_designs", function (Blueprint $table) {
            $table->increments('id')->unsigned();

            $table->integer('price_table_id')->unsigned();
            $table->foreign('price_table_id')->references('id')->on(PriceTable::TABELA)->onDelete('restrict');

            $table->integer('design_id')->unsigned();
            $table->foreign('design_id')->references('id')->on(Design::TABELA)->onDelete('restrict');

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
        Schema::dropIfExists("price_table_designs");
    }
}
