<?php

namespace Database\Seeders;

use App\Price;
use Illuminate\Database\Seeder;

class PricesTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Price::create(['status' => "recebido",'order' => "iniciado",'expiry_day' => 10,'vehicle_id' => 1,'responsible_id' => 1,'user_id' => 1]);
        Price::create(['status' => "recebido",'order' => "iniciado",'expiry_day' => 10,'vehicle_id' => 2,'responsible_id' => 1,'user_id' => 2]);
        Price::create(['status' => "recebido",'order' => "iniciado",'expiry_day' => 10,'vehicle_id' => 1,'user_id' => 1]);
        Price::create(['status' => "recebido",'order' => "iniciado",'expiry_day' => 10,'vehicle_id' => 1,'user_id' => 1]);
        Price::create(['status' => "recebido",'order' => "iniciado",'expiry_day' => 10,'vehicle_id' => 1,'user_id' => 1]);
        
        Price::create(['status' => "visto",'order' => "iniciado",'expiry_day' => 10,'vehicle_id' => 1,'responsible_id' => 1,'user_id' => 1]);
        Price::create(['status' => "visto",'order' => "iniciado",'expiry_day' => 10,'vehicle_id' => 1,'responsible_id' => 1,'user_id' => 1]);
        Price::create(['status' => "visto",'order' => "iniciado",'expiry_day' => 10,'vehicle_id' => 1,'user_id' => 1]);
        Price::create(['status' => "visto",'order' => "iniciado",'expiry_day' => 10,'vehicle_id' => 1,'user_id' => 1]);
        Price::create(['status' => "visto",'order' => "iniciado",'expiry_day' => 10,'vehicle_id' => 1,'user_id' => 1]);
        
        Price::create(['status' => "finalizado",'order' => "iniciado",'expiry_day' => 10,'vehicle_id' => 1,'responsible_id' => 1,'user_id' => 1]);
        Price::create(['status' => "finalizado",'order' => "iniciado",'expiry_day' => 10,'vehicle_id' => 1,'responsible_id' => 1,'user_id' => 1]);
        Price::create(['status' => "finalizado",'order' => "iniciado",'expiry_day' => 10,'vehicle_id' => 1,'user_id' => 1]);
        Price::create(['status' => "finalizado",'order' => "iniciado",'expiry_day' => 10,'vehicle_id' => 1,'user_id' => 1]);
        Price::create(['status' => "finalizado",'order' => "iniciado",'expiry_day' => 10,'vehicle_id' => 1,'user_id' => 1]);
    }
}
