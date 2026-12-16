<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\UserSurvey;
use App\User;
use App\Survey;

class CreateUsersSurveysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(UserSurvey::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->string('picture',255);
            
            $table->integer('user_id')->unsigned()->nullable();
            $table->foreign('user_id')->references('id')->on(User::TABELA)->onDelete('restrict');
            
            $table->integer('survey_id')->unsigned();
            $table->foreign('survey_id')->references('id')->on(Survey::TABELA)->onDelete('restrict');
            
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
        Schema::dropIfExists(UserSurvey::TABELA);
    }
}
