<?php

namespace Database\Seeders;

use App\PlanProduct;
use Illuminate\Database\Seeder;
use DB;

class PlansProductsTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        PlanProduct::create(['id' => 1, "value" =>  70,"format" => "porcentagem","optional" => false,"plan_id" => 1,"product_id" => 1]);
        PlanProduct::create(['id' => 2, "value" =>  30,"format" => "porcentagem","optional" => false,"plan_id" => 1,"product_id" => 2]);
        PlanProduct::create(['id' => 3, "value" =>  20,"format" => "fixo"       ,"optional" => true ,"plan_id" => 1,"product_id" => 3]);
        PlanProduct::create(['id' => 4, "value" =>  20,"format" => "fixo"       ,"optional" => true ,"plan_id" => 1,"product_id" => 4]);
        
        PlanProduct::create(['id' => 5, "value" =>  70,"format" => "porcentagem","optional" => false,"plan_id" => 3,"product_id" => 1]);
        PlanProduct::create(['id' => 6, "value" =>  30,"format" => "porcentagem","optional" => false,"plan_id" => 3,"product_id" => 2]);
        PlanProduct::create(['id' => 7, "value" => 100,"format" => "fixo"       ,"optional" => false,"plan_id" => 3,"product_id" => 3]);
        PlanProduct::create(['id' => 8, "value" =>  20,"format" => "fixo"       ,"optional" => true ,"plan_id" => 3,"product_id" => 4]);

        PlanProduct::create(['id' => 9, "value" => 70,"format" => "procentagem","optional" => false,"plan_id" => 5,"product_id" => 1]);
        PlanProduct::create(['id' => 10, "value" => 30,"format" => "procentagem","optional" => false,"plan_id" => 5,"product_id" => 2]);
        PlanProduct::create(['id' => 11, "value" => 50,"format" => "fixo"       ,"optional" => false,"plan_id" => 5,"product_id" => 3]);
        PlanProduct::create(['id' => 12, "value" => 50,"format" => "fixo"       ,"optional" => false,"plan_id" => 5,"product_id" => 4]);
                
        DB::table("vehicle_plan_product")->insert(['vehicle_id' => 1, 'plan_product_id' => 1]);
        DB::table("vehicle_plan_product")->insert(['vehicle_id' => 1, 'plan_product_id' => 2]);
        DB::table("vehicle_plan_product")->insert(['vehicle_id' => 1, 'plan_product_id' => 3]);
        
        DB::table("vehicle_plan_product")->insert(['vehicle_id' => 2, 'plan_product_id' => 1]);
        DB::table("vehicle_plan_product")->insert(['vehicle_id' => 2, 'plan_product_id' => 2]);
    }
}
