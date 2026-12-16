<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Design;
use App\Automaker;

class CreateDesignsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Design::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();

            $table->string('name',255);
            $table->string('status',30);
            $table->string('fipe',30);
            $table->string('type',30);
            $table->string('fuel',50);
            $table->string('period',50);

            $table->integer('automaker_id')->unsigned();
            $table->foreign('automaker_id')->references('id')->on(Automaker::TABELA)->onDelete('restrict');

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
        Schema::dropIfExists(Design::TABELA);
    }
}
