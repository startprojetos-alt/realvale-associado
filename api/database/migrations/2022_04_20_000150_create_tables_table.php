<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Table;
use App\PriceTable;

class CreateTablesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Table::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->float('quota',30,2);
            $table->float('start_range',30,2);
            $table->float('end_range',30,2);
            $table->string('type_monthly',255);
            $table->float('value_monthly',30,2);
            $table->string('franchise_type',255);
            $table->float('franchise_value',30,2);
            $table->float('minimum_monthly',30,2);
            $table->boolean('use_tracker');
            $table->float('tracker_value',30,2);
            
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
        Schema::dropIfExists(Table::TABELA);
    }
}
