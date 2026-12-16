<?php

namespace Database\Seeders;

use App\Balance;
use Illuminate\Database\Seeder;

class BalancesTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Balance::create(['status' => "liberando"  ,'value' => 150,'user_id' => 1,'price_id' => 1]);
        Balance::create(['status' => "liberando"  ,'value' => 150,'user_id' => 1,'price_id' => 2]);
        Balance::create(['status' => "liberando"  ,'value' => 100,'user_id' => 1,'price_id' => 6]);
        Balance::create(['status' => "disponivel" ,'value' => 30 ,'user_id' => 1,'price_id' => 11]);
        Balance::create(['status' => "disponivel" ,'value' => 30 ,'user_id' => 1,'price_id' => 12]);
        Balance::create(['status' => "aguardando" ,'value' => 30 ,'user_id' => 1,'price_id' => 14]);
        Balance::create(['status' => "aguardando" ,'value' => 30 ,'user_id' => 1,'price_id' => 15]);
    }
}
