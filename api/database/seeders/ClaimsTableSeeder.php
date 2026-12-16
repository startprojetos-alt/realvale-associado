<?php

namespace Database\Seeders;

use App\Claim;
use Illuminate\Database\Seeder;

class ClaimsTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Claim::create([
            'id' => 1, 
            'code' => 1,
            'person' => "Claudio madeirada",
            'status' => "ativo",
            'date' => date("Y-m-d"),
            'participation' => 900,
            'total' => 1700,
            'legal_status' => "nao pagou o CP",
            'victim_cause' => "causador",
            'telephone' => "988559855",
            'latitude' => '-26.9981',
            'longitude' => '-48.6187',
            'provider_id' => 1,
            'vehicle_id' => 1,
            'address_id' => 12,
            'event_id' => 1,
        ]);
    }
}
