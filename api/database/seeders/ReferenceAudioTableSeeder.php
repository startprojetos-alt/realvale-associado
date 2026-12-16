<?php

namespace Database\Seeders;

use App\ReferenceAudio;
use Illuminate\Database\Seeder;

class ReferenceAudioTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        ReferenceAudio::create(['id' => 1, 'description' => "Qual a causa do sinistro ?"        ,'time' => 76000,'status' => "ativo",'event_id' => 1]);
        ReferenceAudio::create(['id' => 2, 'description' => "Tiveram feridos ?"                 ,'time' => 76000,'status' => "ativo",'event_id' => 1]);
        ReferenceAudio::create(['id' => 3, 'description' => "Quais avarias tiveram no veiculo ?",'time' => 76000,'status' => "ativo",'event_id' => 1]);
    }
}
