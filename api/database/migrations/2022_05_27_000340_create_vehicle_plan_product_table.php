<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Vehicle;
use App\PlanProduct;

class CreateVehiclePlanProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create("vehicle_plan_product", function (Blueprint $table) {
            $table->increments('id')->unsigned();
            
            $table->integer('vehicle_id')->unsigned();
            $table->foreign('vehicle_id')->references('id')->on(Vehicle::TABELA)->onDelete('restrict');
            
            $table->integer('plan_product_id')->unsigned();
            $table->foreign('plan_product_id')->references('id')->on(PlanProduct::TABELA)->onDelete('restrict');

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
        Schema::dropIfExists("vehicle_plan_product");
    }
}
