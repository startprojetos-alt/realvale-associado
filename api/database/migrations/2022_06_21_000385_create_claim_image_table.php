<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\ClaimImage;
use App\ReferenceImage;
use App\Claim;

class CreateClaimImageTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(ClaimImage::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            
            $table->integer('reference_image_id')->unsigned();
            $table->foreign('reference_image_id')->references('id')->on(ReferenceImage::TABELA)->onDelete('restrict');
            
            $table->integer('claim_id')->unsigned();
            $table->foreign('claim_id')->references('id')->on(Claim::TABELA)->onDelete('restrict');

            $table->timestamps();
        });

        \DB::statement("ALTER TABLE " . ClaimImage::TABELA . " ADD `blob` LONGBLOB after reference_image_id");

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists(ClaimImage::TABELA);
    }
}
