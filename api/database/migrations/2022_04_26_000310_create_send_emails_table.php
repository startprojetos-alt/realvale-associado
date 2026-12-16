<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\SendEmail;
use App\User;

class CreateSendEmailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(SendEmail::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            
            $table->string('email',255);
            $table->string('type',255);
            $table->string('token',255);
         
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
        Schema::dropIfExists(SendEmail::TABELA);
    }
}
