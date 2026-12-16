<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Event;
use App\Product;

class CreateEventsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Event::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->string('status',255);
            $table->string('name',255);
            $table->string('description',255);
                                    
            $table->integer('product_id')->unsigned()->nullable();
            $table->foreign('product_id')->references('id')->on(Product::TABELA)->onDelete('restrict');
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
        Schema::dropIfExists(Event::TABELA);
    }
}
