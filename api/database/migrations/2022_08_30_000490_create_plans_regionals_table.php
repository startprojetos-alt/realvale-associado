<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\PlanProduct;
use App\Plan;
use App\Product;
use App\Regional;

class CreatePlansRegionalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create("plans_regionals", function (Blueprint $table) {
            $table->increments('id')->unsigned();
            
            $table->integer('plan_id')->unsigned();
            $table->foreign('plan_id')->references('id')->on(Plan::TABELA)->onDelete('restrict');
                        
            $table->integer('regional_id')->unsigned();
            $table->foreign('regional_id')->references('id')->on(Regional::TABELA)->onDelete('restrict');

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
        Schema::dropIfExists("plans_regionals");
    }
}
