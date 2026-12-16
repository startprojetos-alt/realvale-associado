<?php

namespace Database\Seeders;

use App\Document;
use Illuminate\Database\Seeder;

class DocumentsTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Document::create(['id' => 1,"name" => 'Termo de adesão de usuario','description' => "Termo de adesão de usuario",'status' => 'ativo','type' => 'adesao']);
    }
}
