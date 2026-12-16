<?php

namespace Database\Seeders;

use App\Event;
use Illuminate\Database\Seeder;

class EventsTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Event::create(['id' => 1,'status' => "ativo",'name' => "Colisão",'description' => "para caso de batidas"]);
        Event::create(['id' => 2,'status' => "ativo",'name' => "Guincho",'description' => "guincho para ocasioes especificas", 'product_id' => 2]);
    }
}
