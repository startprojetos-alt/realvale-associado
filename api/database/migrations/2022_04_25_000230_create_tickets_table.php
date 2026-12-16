<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Ticket;
use App\Vehicle;
use App\User;
use App\Account;

class CreateTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Ticket::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            
            $table->string('status',255);
            $table->string('document_number',255)->nullable();
            $table->string('our_number',9)->nullable();
            $table->string('digitable_line',255)->nullable();
            $table->string('code_bar',255)->nullable();
            $table->datetime('due_date');
            $table->datetime('processing_date');
            $table->datetime('payment_date')->nullable();
            $table->datetime('issuance_date')->nullable();
            $table->string('reference',255);
            $table->float('value',30,2)->nullable();
            $table->float('discount',30,2);
            $table->float('fees',30,2);
            $table->string('module',255);
            $table->string('type',255);
            $table->string('instructions',255)->nullable();
            $table->string('referent',255)->nullable();
            $table->boolean('consider_closing')->default(false);

            $table->integer('account_id')->unsigned()->nullable();
            $table->foreign('account_id')->references('id')->on(Account::TABELA)->onDelete('restrict');

            $table->integer('associate_id')->unsigned()->nullable();
            $table->foreign('associate_id')->references('id')->on(User::TABELA)->onDelete('restrict');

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
        Schema::dropIfExists(Ticket::TABELA);
    }
}
