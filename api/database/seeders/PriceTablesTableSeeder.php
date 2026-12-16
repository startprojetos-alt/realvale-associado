<?php

namespace Database\Seeders;

use App\PriceTable;
use Illuminate\Database\Seeder;
use DB;

class PriceTablesTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        PriceTable::create(['id' => 1, 'name' => "AUTO 0,21",'type' => "carro",'status' => "ativo",'driver' => false]);
        PriceTable::create(['id' => 2, 'name' => "AUTO 0,25",'type' => "carro",'status' => "ativo",'driver' => false]);
        PriceTable::create(['id' => 3, 'name' => "AUTO 0,30",'type' => "carro",'status' => "ativo",'driver' => false]);
        PriceTable::create(['id' => 4, 'name' => "AUTO 0,38",'type' => "carro",'status' => "ativo",'driver' => false]);

        DB::table("price_table_regional")->insert(["regional_id" => 1,"price_table_id" => 1]);
        DB::table("price_table_regional")->insert(["regional_id" => 1,"price_table_id" => 2]);
        DB::table("price_table_regional")->insert(["regional_id" => 1,"price_table_id" => 3]);
        DB::table("price_table_regional")->insert(["regional_id" => 1,"price_table_id" => 4]);
        DB::table("price_table_regional")->insert(["regional_id" => 2,"price_table_id" => 1]);
        DB::table("price_table_regional")->insert(["regional_id" => 3,"price_table_id" => 1]);
        
        DB::table("price_table_designs")->insert(["price_table_id" => 1,"design_id" => 1]);
        DB::table("price_table_designs")->insert(["price_table_id" => 1,"design_id" => 10]);
        DB::table("price_table_designs")->insert(["price_table_id" => 1,"design_id" => 2897]);
        
    }
}
 