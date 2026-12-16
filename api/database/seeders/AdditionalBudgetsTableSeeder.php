<?php

namespace Database\Seeders;

use App\AdditionalBudget;
use Illuminate\Database\Seeder;

class AdditionalBudgetsTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        AdditionalBudget::create(['id' => 1, 'part' => "para brisa",'value' => 250,'date' => date("Y-m-d"),'comments' => "quebra na hora de trocar peças do motor",'provider_id' => 1,'vehicle_id' => 1,'address_id' => 15,'associate_id' => 1,'regional_id' => 1]);
    }
}
