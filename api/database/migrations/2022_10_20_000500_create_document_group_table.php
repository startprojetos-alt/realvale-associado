<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Document;
use App\Group;
use App\DocumentGroup;

class CreateDocumentGroupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(DocumentGroup::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->float('order',4);

            $table->integer('group_id')->unsigned();
            $table->foreign('group_id')->references('id')->on(Group::TABELA)->onDelete('restrict');
            
            $table->integer('document_id')->unsigned();
            $table->foreign('document_id')->references('id')->on(Document::TABELA)->onDelete('restrict');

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
        Schema::dropIfExists(DocumentGroup::TABELA);
    }
}
