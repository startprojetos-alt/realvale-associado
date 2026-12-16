<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Line;
use App\Group;
use App\Document;

class CreateLinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Line::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            
            $table->float('order',4);
            $table->string('type',255)->nullable();
            $table->string('color',255)->nullable();
            $table->string('direction',255)->nullable();
            $table->string('text',1000)->nullable();
            $table->string('title',255)->nullable();
            $table->binary('url')->nullable();

            $table->float('font',10)->nullable();
            $table->float('size',10)->nullable();

            $table->boolean('borderTop')->default(false);
            $table->boolean('borderRight')->default(false);
            $table->boolean('borderBottom')->default(false);
            $table->boolean('borderLeft')->default(false);
            
            $table->integer('group_id')->unsigned()->nullable();
            $table->foreign('group_id')->references('id')->on(Group::TABELA)->onDelete('restrict');
                                    
            $table->integer('document_id')->unsigned()->nullable();
            $table->foreign('document_id')->references('id')->on(Document::TABELA)->onDelete('restrict');

            $table->timestamps();
        });
        // \DB::statement("ALTER TABLE "" ADD `url` LONGBLOB after group_id");
        // DB::statement("ALTER TABLE " . Line::TABELA . " ADD `url` LONGBLOB");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists(Line::TABELA);
    }
}
