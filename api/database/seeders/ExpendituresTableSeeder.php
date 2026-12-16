<?php

namespace Database\Seeders;

use App\Expense;
use Illuminate\Database\Seeder;

class ExpendituresTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Expense::create(['id' => 1, 'ticket_id' => 5,'vehicle_id' => 1,'title' => "teste",'value' => 62.5]);
        Expense::create(['id' => 2, 'ticket_id' => 5,'vehicle_id' => 1,'title' => "teste",'value' => 62.5]);
        Expense::create(['id' => 3, 'ticket_id' => 5,'vehicle_id' => 1,'title' => "teste",'value' => 62.5]);
        Expense::create(['id' => 4, 'ticket_id' => 5,'vehicle_id' => 1,'title' => "teste",'value' => 62.5]);
        Expense::create(['id' => 5, 'ticket_id' => 4,'vehicle_id' => 1,'user_id' => 1,'value' => 150,'title' => 'Acordo financeiro']);
        Expense::create(['id' => 6, 'ticket_id' => 4,'vehicle_id' => 1,'user_id' => 1,'value' => 190,'title' => 'Tarifa bancaria']);
    }
}
