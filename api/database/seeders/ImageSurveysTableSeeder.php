<?php

namespace Database\Seeders;

use App\ImageSurvey;
use Illuminate\Database\Seeder;

class ImageSurveysTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        ImageSurvey::create(["base64" => 'https://media.istockphoto.com/photos/car-front-view-picture-id911192016?k=20&m=911192016&s=170667a&w=0&h=6XnDUgE4Vto0pSQRVbMB44-ItpkvoOck-Ah33sq0qg4=','survey_id' => 1,'price_id' => 1]);
    }
}
