<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Claim;
use App\Provider;
use App\Address;
use App\Vehicle;
use App\Event;
use App\Regional;

class CreateClaimsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Claim::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->string('person',255);
            // $table->string('event',255);
            $table->float('code',30);
            $table->string('status',255)->default('iniciado');
            $table->string('latitude',255);
            $table->string('longitude',255);
            $table->datetime('date');
            $table->float('participation',30,2)->nullable();
            $table->float('total',30,2)->nullable();
            $table->string('legal_status',255)->nullable();
            $table->boolean('victim_cause',255);
            $table->string('telephone',255);
            $table->string('comments',255);

            $table->integer('regional_id')->unsigned()->nullable();
            $table->foreign('regional_id')->references('id')->on(Regional::TABELA)->onDelete('restrict');

            $table->integer('event_id')->unsigned()->nullable();
            $table->foreign('event_id')->references('id')->on(Event::TABELA)->onDelete('restrict');

            $table->integer('provider_id')->unsigned()->nullable();
            $table->foreign('provider_id')->references('id')->on(Provider::TABELA)->onDelete('restrict');
            
            $table->integer('address_id')->unsigned();
            $table->foreign('address_id')->references('id')->on(Address::TABELA)->onDelete('restrict');
            
            $table->integer('vehicle_id')->unsigned()->nullable();
            $table->foreign('vehicle_id')->references('id')->on(Vehicle::TABELA)->onDelete('restrict');
            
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
        Schema::dropIfExists(Claim::TABELA);
    }
}
