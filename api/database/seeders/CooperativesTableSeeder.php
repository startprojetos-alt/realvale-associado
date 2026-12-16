<?php

namespace Database\Seeders;

use App\Cooperative;
use DB;
use Illuminate\Database\Seeder;

class CooperativesTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Cooperative::create(['id' => 1, 'name' => "Salvador"  ,'cnpj' => 41114555000141,'telephone' => 83987008185,'email' => "teste@teste.com"   ,'status' => "ativo",'address_id' => 8,"primary" => true]);
        Cooperative::create(['id' => 2, 'name' => "Santana"   ,'cnpj' => 76362851000146,'telephone' => 61993265221,'email' => "teste2@teste.com"  ,'status' => "ativo",'address_id' => 9]);
        Cooperative::create(['id' => 3, 'name' => "Maceió"    ,'cnpj' => 84940548000101,'telephone' => 85991840521,'email' => "teste3@teste.com"  ,'status' => "ativo",'address_id' => 10]);
        
        DB::table("cooperative_city")->insert(['cooperative_id' => 1, 'city_id' => 1]);
        DB::table("cooperative_city")->insert(['cooperative_id' => 1, 'city_id' => 2]);
        DB::table("cooperative_city")->insert(['cooperative_id' => 1, 'city_id' => 3]);
        DB::table("cooperative_city")->insert(['cooperative_id' => 1, 'city_id' => 4]);
        DB::table("cooperative_city")->insert(['cooperative_id' => 1, 'city_id' => 5]);
        
        DB::table("cooperative_city")->insert(['cooperative_id' => 2, 'city_id' => 1]);
        DB::table("cooperative_city")->insert(['cooperative_id' => 2, 'city_id' => 2]);
        DB::table("cooperative_city")->insert(['cooperative_id' => 2, 'city_id' => 3]);
        
        DB::table("cooperative_city")->insert(['cooperative_id' => 3, 'city_id' => 1]);
        DB::table("cooperative_city")->insert(['cooperative_id' => 3, 'city_id' => 2]);
    }
}


