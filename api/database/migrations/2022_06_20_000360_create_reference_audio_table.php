<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\ReferenceAudio;
use App\Event;

class CreateReferenceAudioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(ReferenceAudio::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            
            $table->string('description',255);
            $table->string('time',255);
            $table->string('status',255);
                        
            $table->integer('event_id')->nullable()->unsigned();
            $table->foreign('event_id')->references('id')->on(Event::TABELA)->onDelete('restrict');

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
        Schema::dropIfExists(ReferenceAudio::TABELA);
    }
}
