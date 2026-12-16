<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Survey;

class CreateSurveysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Survey::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            
            $table->boolean('active');
            $table->string('name',255);
            // $table->string('image',255);
            $table->string('description',255);
            $table->string('type',255);

            $table->timestamps();
        });
        \DB::statement("ALTER TABLE " . Survey::TABELA . " ADD `image` LONGBLOB after name");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists(Survey::TABELA);
    }
}
