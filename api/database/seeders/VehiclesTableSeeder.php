<?php

namespace Database\Seeders;

use App\Vehicle;
use Illuminate\Database\Seeder;

class VehiclesTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Vehicle::create(['id' => 1,"plate" => "MHJ5839","chassi" => "9BD255049A8876706",'status' => "ativo","year" => "2010","mode_use" => "pessoal","due_date" => 10,"engine_capacity" => "1.3","value_fipe" => 32591,"user_id" => 1,"regional_id" => 1,"automaker_id" => 3,"design_id" => 10,"plan_id" => 3]);
        Vehicle::create(['id' => 2,"plate" => "MHJ5822","chassi" => "dawdawdawda",'status' => "ativo","year" => "2010","mode_use" => "pessoal","due_date" => 10,"engine_capacity" => "1.3","value_fipe" => 32591,"user_id" => 1,"regional_id" => 1,"automaker_id" => 3,"design_id" => 10,"plan_id" => 1]);
    }
}
