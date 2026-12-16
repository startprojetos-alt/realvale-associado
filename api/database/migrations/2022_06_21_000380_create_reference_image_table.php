<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\ReferenceImage;
use App\Event;

class CreateReferenceImageTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(ReferenceImage::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            
            $table->string('description',255);
            $table->string('status',255);
            // $table->string('image',255);
            
            $table->integer('event_id')->nullable()->unsigned();
            $table->foreign('event_id')->references('id')->on(Event::TABELA)->onDelete('restrict');

            $table->timestamps();
        });
        \DB::statement("ALTER TABLE " . ReferenceImage::TABELA . " ADD `image` LONGBLOB after event_id");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists(ReferenceImage::TABELA);
    }
}
