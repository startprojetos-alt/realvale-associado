<?php

namespace Database\Seeders;

use App\Regional;
use DB;
use Illuminate\Database\Seeder;

class RegionalTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Regional::create(['id' => 1, "name" => "Santa Catarina"     ,"cnpj" => "35681861000167","telephone" => "42994328129","email" => "edson.otavio.nogueira@i9tec.com.br","status" => "ativo",'address_id' => 12,"primary" => true]);
        Regional::create(['id' => 2, "name" => "Parana"             ,"cnpj" => "01398406000137","telephone" => "17988568451","email" => "oliviavanessadamata@tglaw.com.br"  ,"status" => "ativo",'address_id' => 13]);
        Regional::create(['id' => 3, "name" => "Rio Grande do sul"  ,"cnpj" => "33101120000134","telephone" => "88995405121","email" => "yago_martin_barros@ltecno.com.br"  ,"status" => "ativo",'address_id' => 14]);
        
        DB::table("regional_city")->insert(["regional_id" => 1,"city_id" => 820]);
        DB::table("regional_city")->insert(["regional_id" => 2,"city_id" => 4397]);
        DB::table("regional_city")->insert(["regional_id" => 3,"city_id" => 544]);
    }
}
