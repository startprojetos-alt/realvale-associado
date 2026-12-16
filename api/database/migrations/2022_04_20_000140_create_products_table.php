<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Product;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(Product::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            // $table->string('image',255);
            $table->string('name',255);
            $table->string('description',255)->nullable();
            $table->string('status',255);

            $table->timestamps();
        });

        \DB::statement("ALTER TABLE " . Product::TABELA . " ADD `image` LONGBLOB after name");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists(Product::TABELA);
    }
}
