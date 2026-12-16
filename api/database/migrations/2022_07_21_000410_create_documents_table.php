<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Document;

class CreateDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Document::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            
            $table->string('name',255);
            $table->string('description',255);
            $table->string('type',255);
            $table->string('status',255);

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
        Schema::dropIfExists(Document::TABELA);
    }
}
