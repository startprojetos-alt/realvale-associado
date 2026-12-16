<?php

namespace Database\Seeders;

use App\Shipment;
use Illuminate\Database\Seeder;

class ShipmentsTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Shipment::create([
            'id' => 1, 
            "type" => "remessa_boleto",
            "title" => "remessa inicial",
            "start_issue_date" => date('1900-01-01'),
            "final_issue_date" => date('Y-m-d'),
            "start_due_date" => date('1900-01-01'),
            "final_due_date" => date("Y-m-d",strtotime('+1 month')),
            "our_initial_number" => "0",
            "our_final_number" => "999",
            "batch" => "1",
            "module" => "veiculo_beneficiario",
            "format_generation" => "boleto",
            "reference" => date('d/Y'),
            "sequential" => "1",
            "type_boleto" => "boleto",
            "vehicle_situation" => "ativo",
            "associated_situation" => "ativo",
            "account_id" => 1
        ]);
        
    }
}
