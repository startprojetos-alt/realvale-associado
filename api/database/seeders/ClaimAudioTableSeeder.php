<?php

namespace Database\Seeders;

use App\ClaimAudio;
use Illuminate\Database\Seeder;

class ClaimAudioTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        ClaimAudio::create(['id' => 1, 'reference_audio_id' => 1,'claim_id' => 1,'blob' => 62.5]);
    }
}
