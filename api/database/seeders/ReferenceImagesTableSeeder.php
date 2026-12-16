<?php

namespace Database\Seeders;

use App\ReferenceImage;
use Illuminate\Database\Seeder;

class ReferenceImagesTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        ReferenceImage::create([
            'id' => 1, 
            'description' => "Foto da frente",
            'status' => "ativo",
            'image' => "https://www.dezeroacem.com.br/wordpress/wp-content/uploads/2013/12/Fiat-Uno-Mille-Grazie-Mile-Brasil-2013.jpg",
            'event_id' => 1,
        ]);
        ReferenceImage::create([
            'id' => 2, 
            'description' => "Foto da frente",
            'status' => "ativo",
            'image' => "https://www.dezeroacem.com.br/wordpress/wp-content/uploads/2013/12/Fiat-Uno-Mille-Grazie-Mile-Brasil-2013.jpg",
            'event_id' => 1,
        ]);
        ReferenceImage::create([
            'id' => 3, 
            'description' => "Foto da frente",
            'status' => "ativo",
            'image' => "https://www.dezeroacem.com.br/wordpress/wp-content/uploads/2013/12/Fiat-Uno-Mille-Grazie-Mile-Brasil-2013.jpg",
            'event_id' => 1,
        ]);
    }
}
