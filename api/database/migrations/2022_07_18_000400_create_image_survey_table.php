<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\ImageSurvey;
use App\Survey;
use App\Price;

class CreateImageSurveyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(ImageSurvey::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();

            $table->integer('survey_id')->unsigned();
            $table->foreign('survey_id')->references('id')->on(Survey::TABELA)->onDelete('restrict');
            
            $table->integer('price_id')->unsigned();
            $table->foreign('price_id')->references('id')->on(Price::TABELA)->onDelete('restrict');

            $table->timestamps();
        });

        \DB::statement("ALTER TABLE " . ImageSurvey::TABELA . " ADD `base64` LONGBLOB after survey_id");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists(ImageSurvey::TABELA);
    }
}
