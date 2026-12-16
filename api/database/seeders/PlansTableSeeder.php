<?php

namespace Database\Seeders;

use App\Plan;
use Illuminate\Database\Seeder;
use DB;

class PlansTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Plan::create(['id' => 1, 'name' => 'Bronze',"status" => 'ativo', 'type' => 'carro', 'additional_value' => 0]);
        Plan::create(['id' => 2, 'name' => 'Bronze',"status" => 'ativo', 'type' => 'moto', 'additional_value' => 0]);
        Plan::create(['id' => 3, 'name' => 'Prata',"status" => 'ativo', 'type' => 'carro', 'additional_value' => 20]);
        Plan::create(['id' => 4, 'name' => 'Prata',"status" => 'ativo', 'type' => 'moto', 'additional_value' => 0]);
        Plan::create(['id' => 5, 'name' => 'Ouro',"status" => 'ativo', 'type' => 'carro', 'additional_value' => 40]);
        Plan::create(['id' => 6, 'name' => 'Ouro',"status" => 'ativo', 'type' => 'moto', 'additional_value' => 0]);

        DB::table("plans_regionals")->insert(["regional_id" => 1,"plan_id" => 1]);
        DB::table("plans_regionals")->insert(["regional_id" => 2,"plan_id" => 1]);
        DB::table("plans_regionals")->insert(["regional_id" => 3,"plan_id" => 1]);

        DB::table("plans_regionals")->insert(["regional_id" => 1,"plan_id" => 2]);
        DB::table("plans_regionals")->insert(["regional_id" => 2,"plan_id" => 2]);
        DB::table("plans_regionals")->insert(["regional_id" => 3,"plan_id" => 2]);

        DB::table("plans_regionals")->insert(["regional_id" => 1,"plan_id" => 3]);
        DB::table("plans_regionals")->insert(["regional_id" => 2,"plan_id" => 3]);
        DB::table("plans_regionals")->insert(["regional_id" => 3,"plan_id" => 3]);

        DB::table("plans_regionals")->insert(["regional_id" => 1,"plan_id" => 4]);
        DB::table("plans_regionals")->insert(["regional_id" => 2,"plan_id" => 4]);
        DB::table("plans_regionals")->insert(["regional_id" => 3,"plan_id" => 4]);

        DB::table("plans_regionals")->insert(["regional_id" => 1,"plan_id" => 5]);
        DB::table("plans_regionals")->insert(["regional_id" => 2,"plan_id" => 5]);
        DB::table("plans_regionals")->insert(["regional_id" => 3,"plan_id" => 5]);

        DB::table("plans_regionals")->insert(["regional_id" => 1,"plan_id" => 6]);
        DB::table("plans_regionals")->insert(["regional_id" => 2,"plan_id" => 6]);
        DB::table("plans_regionals")->insert(["regional_id" => 3,"plan_id" => 6]);
    }
}
