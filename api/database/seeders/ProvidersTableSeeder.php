<?php

namespace Database\Seeders;

use App\Provider;
use Illuminate\Database\Seeder;

class ProvidersTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Provider::create([
            'id' => 1, 
            'fantasy_name' => "MARCELO ALTHOFF",
            'social_reason' => "1 TABELIONATO DE NOTAS E PROTESTOS",
            'status' => "ativo",
            'document' => "83545400000100",
            'segment' => "prestacao_servico",
            // 'faithfulness' => true,
            'goal' => "ambos",
            'municipal_registration' => "",
            'state_registration' => "",
            'telephone' => "4733211200",
            'email' => "teste@teste.com",
            'address_id' => 11,
            'account_id' => 2,
        ]);
    }
}
