<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\AdditionalBudget;
use App\Provider;
use App\Vehicle;
use App\Address;
use App\User;
use App\Regional;

class CreateAdditionalBudgetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(AdditionalBudget::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->string('event',255);
            $table->string('status',255);
            $table->string('legalStatus',255);
            $table->string('telephone',255);
            $table->string('victim_causing',255);
            
            $table->string('part',255);
            $table->float('value',30,2);
            $table->float('participation',30,2);
            $table->datetime('date');
            $table->string('comments',255);

            $table->integer('provider_id')->unsigned()->nullable();
            $table->foreign('provider_id')->references('id')->on(Provider::TABELA)->onDelete('restrict');

            $table->integer('vehicle_id')->unsigned()->nullable();
            $table->foreign('vehicle_id')->references('id')->on(Vehicle::TABELA)->onDelete('restrict');
            
            $table->integer('address_id')->unsigned();
            $table->foreign('address_id')->references('id')->on(Address::TABELA)->onDelete('restrict');
            
            $table->integer('associate_id')->unsigned()->nullable();
            $table->foreign('associate_id')->references('id')->on(User::TABELA)->onDelete('restrict');
            
            $table->integer('regional_id')->unsigned()->nullable();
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
        Schema::dropIfExists(AdditionalBudget::TABELA);
    }
}
