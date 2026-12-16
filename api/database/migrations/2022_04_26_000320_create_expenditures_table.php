<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Product;
use App\Expense;
use App\Ticket;
use App\User;
use App\Vehicle;

class CreateExpendituresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Expense::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->string('title',255);
            $table->float('value',30,2);
            
            $table->integer('ticket_id')->unsigned();
            $table->foreign('ticket_id')->references('id')->on(Ticket::TABELA)->onDelete('restrict');
            
            $table->integer('vehicle_id')->unsigned()->nullable();
            $table->foreign('vehicle_id')->references('id')->on(Vehicle::TABELA)->onDelete('restrict');
            
            $table->integer('product_id')->unsigned()->nullable();
            $table->foreign('product_id')->references('id')->on(Product::TABELA)->onDelete('restrict');
            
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
        Schema::dropIfExists(Expense::TABELA);
    }
}
