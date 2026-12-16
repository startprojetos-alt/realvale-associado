<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Vehicle;
use App\Regional;
use App\Design;
use App\Plan;
use App\Automaker;
use App\User;

class CreateVehiclesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Vehicle::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->string('plate',7)->nullable();
            $table->string('status',100)->nullable();
            $table->string('chassi',17)->nullable();
            $table->string('year',4)->nullable();
            $table->string('mode_use',20)->nullable();
            $table->string('due_date',4)->default(10);
            $table->string('engine_capacity',4)->nullable();
            $table->float('value_fipe',30,2)->nullable();
            
            $table->integer('regional_id')->unsigned()->nullable();
            $table->foreign('regional_id')->references('id')->on(Regional::TABELA)->onDelete('restrict');

            $table->integer('design_id')->unsigned()->nullable();
            $table->foreign('design_id')->references('id')->on(Design::TABELA)->onDelete('restrict');

            $table->integer('automaker_id')->unsigned()->nullable();
            $table->foreign('automaker_id')->references('id')->on(Automaker::TABELA)->onDelete('restrict');

            $table->integer('plan_id')->unsigned()->nullable();
            $table->foreign('plan_id')->references('id')->on(Plan::TABELA)->onDelete('restrict');

            $table->integer('user_id')->unsigned()->nullable();
            $table->foreign('user_id')->references('id')->on(User::TABELA)->onDelete('restrict');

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
        Schema::dropIfExists(Vehicle::TABELA);
    }
}
