<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Balance;
use App\User;
use App\Price;
use App\Ticket;

class CreateBalancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Balance::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->string('status',255);
            $table->float('value',30,2);
            
            $table->integer('user_id')->unsigned()->nullable();
            $table->foreign('user_id')->references('id')->on(User::TABELA)->onDelete('restrict');
            
            $table->integer('price_id')->unsigned()->nullable();
            $table->foreign('price_id')->references('id')->on(Price::TABELA)->onDelete('restrict');
            
            $table->integer('ticket_id')->unsigned()->nullable();
            $table->foreign('ticket_id')->references('id')->on(Ticket::TABELA)->onDelete('restrict');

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
        Schema::dropIfExists(Balance::TABELA);
    }
}
