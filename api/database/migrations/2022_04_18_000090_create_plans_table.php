<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Plan;

class CreatePlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Plan::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->string('name',255);
            $table->string('type',50);
            $table->string('status',50);
            $table->float('additional_value',30,2);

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
        Schema::dropIfExists(Plan::TABELA);
    }
}
