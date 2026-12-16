<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\PlanProduct;
use App\Plan;
use App\Product;

class CreatePlansProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(PlanProduct::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            
            $table->float('value',30,2);
            $table->string('format',255);
            $table->boolean('optional');
            
            $table->integer('plan_id')->unsigned()->nullable();
            $table->foreign('plan_id')->references('id')->on(Plan::TABELA)->onDelete('restrict');
                        
            $table->integer('product_id')->unsigned()->nullable();
            $table->foreign('product_id')->references('id')->on(Product::TABELA)->onDelete('restrict');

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
        Schema::dropIfExists(PlanProduct::TABELA);
    }
}
