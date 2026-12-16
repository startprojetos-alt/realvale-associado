<?php

namespace Database\Seeders;

use App\SendEmail;
use Illuminate\Database\Seeder;

class SendEmailsTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        SendEmail::create(['id' => 1,"email" => "teste@teste.com","type" => "boleto","token" => "5daw1d3a51dw2aw1d32w1da23d1s21d5w","user_id" => 1]);
    }
}
