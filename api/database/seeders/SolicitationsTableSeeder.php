<?php

namespace Database\Seeders;

use App\Solicitation;
use Illuminate\Database\Seeder;

class SolicitationsTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Solicitation::create(['status' => "liberado"  , 'value' => 20, 'user_id' => 1, 'account_id' => 1]);
        Solicitation::create(['status' => "solicitado", 'value' => 40, 'user_id' => 1, 'account_id' => 1]);
    }
}
