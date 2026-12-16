<?php

namespace Database\Seeders;

use App\Ticket;
use Illuminate\Database\Seeder;

class TicketsTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Ticket::create([
            'id' => 1, 
            'status' => "aberto",
            'referent' => "boleto referente " . date("d/m/Y"),
            'document_number' => "15624862",
            'our_number' => "431254564",
            'digitable_line' => "121315432153153",
            'due_date' => date("Y-m-d",strtotime('+1 month')),
            'processing_date' => date("Y-m-d"),
            'payment_date' => date("Y-m-d",),
            'issuance_date' => date("Y-m-d"),
            'reference' => date("m/Y"),
            'value' => 250,
            'discount' => 10,
            'fees' => 20,
            'module' => "veiculos",
            'type' => "acordo-financeiro",
            'instructions' => "pagar em qualquer banco",
            'vehicle_id' => 1,
            'account_id' => 4,
            'associate_id' => 1
        ]);
        Ticket::create([
            'id' => 2, 
            'status' => "aberto",
            'referent' => "boleto referente " . date("d/m/Y",strtotime('-4 month')),
            'document_number' => "15624862",
            'our_number' => "431254564",
            'digitable_line' => "121315432153153",
            'due_date' => date("Y-m-d",strtotime('-5 month')),
            'processing_date' => date("Y-m-d",strtotime('-4 month')),
            'payment_date' => date("Y-m-d",strtotime('-4 month')),
            'issuance_date' => date("Y-m-d",strtotime('-4 month')),
            'reference' => date("m/Y",strtotime('-4 month')),
            'value' => 250,
            'discount' => 10,
            'fees' => 20,
            'module' => "veiculos",
            'type' => "acordo-financeiro",
            'instructions' => "pagar em qualquer banco",
            'referent' => "pagar em qualquer banco",
            'vehicle_id' => 1,
            'account_id' => 4,
            'associate_id' => 1
        ]);
        Ticket::create([
            'id' => 3, 
            'status' => "aberto",
            'referent' => "boleto referente " . date("d/m/Y",strtotime('-3 month')),
            'document_number' => "15624862",
            'our_number' => "431254564",
            'digitable_line' => "121315432153153",
            'due_date' => date("Y-m-d",strtotime('-4 month')),
            'processing_date' => date("Y-m-d"),
            'payment_date' => date("Y-m-d",strtotime('-3 month')),
            'issuance_date' => date("Y-m-d",strtotime('-3 month')),
            'reference' => date("m/Y",strtotime('-3 month')),
            'value' => 250,
            'discount' => 10,
            'fees' => 20,
            'module' => "veiculos",
            'type' => "acordo-financeiro",
            'instructions' => "pagar em qualquer banco",
            'vehicle_id' => 1,
            'account_id' => 4,
            'associate_id' => 1
        ]);
        Ticket::create([
            'id' => 4, 
            'status' => "aberto",
            'referent' => "boleto referente " . date("d/m/Y",strtotime('-2 month')),
            'document_number' => "00000000011862",
            'our_number' => "09978798000118621",
            'digitable_line' => "08591.01008 40997.879800 00118.621010 1 91100000034000",
            'code_bar' => "08591911000000340001010040997879800011862101",
            'due_date' => date('2022-09-16'),
            'processing_date' => date('2022-09-15'),
            'issuance_date' => date('2022-09-15'),
            'reference' => "09/2022",
            'value' => 340,
            'discount' => 0,
            'fees' => 0,
            'module' => "veiculos",
            'type' => "acordo-financeiro",
            'instructions' => "pagar em qualquer banco",
            'vehicle_id' => 1,
            'account_id' => 4,
            'associate_id' => 1
        ]);
        Ticket::create([
            'id' => 5, 
            'status' => "aberto",
            'referent' => "boleto referente " . date("d/m/Y",strtotime('-1 month')),
            'document_number' => "15624862",
            'our_number' => "431254564",
            'digitable_line' => "121315432153153",
            'due_date' => date("Y-m-d"),
            'processing_date' => date("Y-m-d",strtotime('-1 month')),
            'payment_date' => date("Y-m-d",strtotime('-1 month')),
            'issuance_date' => date("Y-m-d",strtotime('-1 month')),
            'reference' => date("m/Y",strtotime('-1 month')),
            'value' => 250,
            'discount' => 10,
            'fees' => 20,
            'module' => "veiculos",
            'type' => "acordo-financeiro",
            'instructions' => "pagar em qualquer banco",
            'vehicle_id' => 1,
            'account_id' => 4,
            'associate_id' => 1
        ]);
    }
}
