<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Account;
use App\Bank;
use App\User;

class CreateAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Account::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->string('status',255);
            $table->string('type',255);
            $table->float('agency',30);
            $table->float('code_agency',30);
            $table->float('account',30);
            $table->float('account_code',30);
            $table->string('wallet',2)->nullable();
            $table->float('sequential_shipment',30)->nullable();
            $table->float('card_ticket',30)->nullable();
            $table->float('opening_balance',30)->nullable();
            $table->float('balance',30)->nullable();
            $table->float('maximum_add',30)->nullable();
            $table->string('pix',255);
            $table->string('convention',255)->nullable();
            $table->string('beneficiary_code',255)->nullable();

            $table->integer('bank_id')->unsigned();
            $table->foreign('bank_id')->references('id')->on(Bank::TABELA)->onDelete('restrict');

            $table->integer('user_id')->nullable()->unsigned();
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
        Schema::dropIfExists(Account::TABELA);
    }
}
