<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\User;
use App\Address;
use App\Vehicle;
use App\Regional;
use App\Cooperative;
use App\Permission;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(User::TABELA, function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->string('name',255)->nullable();
            $table->string('document',255)->nullable();
            $table->datetime('birth_date')->nullable();
            $table->string('telephone',255)->nullable();
            $table->string('email',255)->nullable();
            $table->string('status',255);
            $table->datetime('accession');
            $table->string('payment_form',255)->nullable();
            $table->string('day_time',255)->nullable();
            $table->string('password',255)->nullable();
            $table->integer('per_page')->default(10);

            $table->integer('value_payment_accession')->nullable();
            $table->string('format_payment_residual')->nullable();
            $table->integer('value_payment_residual')->nullable();

            $table->integer('value_payment_accession_manager')->nullable();
            $table->string('format_payment_residual_manager')->nullable();
            $table->integer('value_payment_residual_manager')->nullable();

            $table->integer('manager_id')->nullable()->unsigned();
            $table->foreign('manager_id')->references('id')->on(User::TABELA)->onDelete('restrict');

            $table->integer('address_id')->unsigned();
            $table->foreign('address_id')->references('id')->on(Address::TABELA)->onDelete('restrict');
            
            $table->integer('cooperative_id')->nullable()->unsigned();
            $table->foreign('cooperative_id')->references('id')->on(Cooperative::TABELA)->onDelete('restrict');
            
            $table->integer('regional_id')->nullable()->unsigned();
            $table->foreign('regional_id')->references('id')->on(Regional::TABELA)->onDelete('restrict');

            $table->timestamps();
        });
        \DB::statement("ALTER TABLE " . User::TABELA . " ADD `signature` LONGBLOB after address_id");
        \DB::statement("ALTER TABLE " . User::TABELA . " ADD `image` LONGBLOB after address_id");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists(User::TABELA);
    }
}
