<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\ClaimAudio;
use App\ReferenceAudio;
use App\Claim;

class CreateClaimAudioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(ClaimAudio::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            
            $table->integer('reference_audio_id')->unsigned();
            $table->foreign('reference_audio_id')->references('id')->on(ReferenceAudio::TABELA)->onDelete('restrict');
            
            $table->integer('claim_id')->unsigned();
            $table->foreign('claim_id')->references('id')->on(Claim::TABELA)->onDelete('restrict');

            $table->timestamps();
        });

        \DB::statement("ALTER TABLE " . ClaimAudio::TABELA . " ADD `blob` LONGBLOB after reference_audio_id");

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists(ClaimAudio::TABELA);
    }
}
