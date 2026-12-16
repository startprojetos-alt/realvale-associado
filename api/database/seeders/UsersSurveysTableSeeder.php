<?php

namespace Database\Seeders;

use App\UserSurvey;
use Illuminate\Database\Seeder;

class UsersSurveysTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        UserSurvey::create(['id' => 1, "picture" => "https://cdn.abcdoabc.com.br/Jeep-Renegade-Trailhawk-1_9c81dea4.jpg","user_id" => 1,"survey_id" => 1]);
    }
}
