<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\ShipmentConect;
use App\Shipment;

class CreateShipmentsConectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(ShipmentConect::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->string('type',255);

            $table->integer('shipment_id')->unsigned();
            $table->foreign('shipment_id')->references('id')->on(Shipment::TABELA)->onDelete('restrict');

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
        Schema::dropIfExists(ShipmentConect::TABELA);
    }
}
