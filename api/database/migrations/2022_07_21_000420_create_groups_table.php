<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Group;
use App\Document;

class CreateGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Group::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            
            $table->string('name',255);
                        
            // $table->integer('document_id')->unsigned();
            // $table->foreign('document_id')->references('id')->on(Document::TABELA)->onDelete('restrict');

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
        Schema::dropIfExists(Group::TABELA);
    }
}
