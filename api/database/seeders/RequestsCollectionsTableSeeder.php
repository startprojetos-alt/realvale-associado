<?php

namespace Database\Seeders;

use App\RequestCollection;
use Illuminate\Database\Seeder;

class RequestsCollectionsTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        RequestCollection::create(['id' => 1, 'status' => "aberto" ,'value' => 300,'user_id' => 1,'account_id' => 1]);
    }
}
