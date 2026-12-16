<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Shipment;
use App\Bank;
use App\Account;

class CreateShipmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Shipment::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->string('type',255);
            $table->string('title',255);
            $table->datetime('start_issue_date');
            $table->datetime('final_issue_date');
            $table->datetime('start_due_date')->nullable();
            $table->datetime('final_due_date')->nullable();
            $table->string('our_initial_number',255);
            $table->string('our_final_number',255);
            $table->string('batch',255);
            $table->string('module',255);
            $table->string('format_generation',255);
            $table->string('reference',255)->nullable();
            $table->string('sequential',255);
            $table->string('type_boleto',255);
            $table->string('vehicle_situation',255);
            $table->string('associated_situation',255);

            $table->integer('account_id')->unsigned()->nullable();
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
        Schema::dropIfExists(Shipment::TABELA);
    }
}
