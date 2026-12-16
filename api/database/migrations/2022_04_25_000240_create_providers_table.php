<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Provider;
use App\Address;
use App\Account;

class CreateProvidersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Provider::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->string('fantasy_name',255);
            $table->string('social_reason',255);
            $table->string('status',255);
            $table->string('document',255);
            $table->string('segment',255);
            $table->string('goal',255);
            $table->string('municipal_registration',255);
            $table->string('state_registration',255);
            $table->string('telephone',255);
            $table->string('email',255);

            $table->integer('address_id')->unsigned();
            $table->foreign('address_id')->references('id')->on(Address::TABELA)->onDelete('restrict');

            $table->integer('account_id')->unsigned();
            $table->foreign('account_id')->references('id')->on(Account::TABELA)->onDelete('restrict');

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
        Schema::dropIfExists(Provider::TABELA);
    }
}
