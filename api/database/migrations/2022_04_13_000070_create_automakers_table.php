<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Automaker;

class CreateAutomakersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Automaker::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            
            $table->string('name',255);
            $table->string('status',20);
            $table->string('type',40);
            $table->boolean('standard');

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
        Schema::dropIfExists(Automaker::TABELA);
    }
}
