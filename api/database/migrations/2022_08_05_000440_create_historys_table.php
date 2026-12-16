<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\History;
use App\User;
use App\Price;

class CreateHistorysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(History::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->string('mensagem',255);
            $table->datetime('date');
            
            $table->integer('user_id')->unsigned()->nullable();
            $table->foreign('user_id')->references('id')->on(User::TABELA)->onDelete('restrict');
            
            $table->integer('price_id')->unsigned();
            $table->foreign('price_id')->references('id')->on(Price::TABELA)->onDelete('restrict');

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
        Schema::dropIfExists(History::TABELA);
    }
}
