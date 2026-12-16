<?php

namespace Database\Seeders;

use App\Bank;
use Illuminate\Database\Seeder;

class BanksTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
      Bank::create(["id" =>  1,"name" => 'Banco do Brasil'                      ,"number" => '0019']);
      Bank::create(["id" =>  2,"name" => 'Caixa Econômica Federal'              ,"number" => '1040']);
      Bank::create(["id" =>  3,"name" => 'Banco Sicredi'                        ,"number" => '7480']);
      Bank::create(["id" =>  4,"name" => 'Ailos'                                ,"number" => '0850']);
      Bank::create(["id" =>  5,"name" => 'HSBC'                                 ,"number" => '3999']);
      Bank::create(["id" =>  6,"name" => 'Banco Real'                           ,"number" => '3565']);
      Bank::create(["id" =>  7,"name" => 'ABN'                                  ,"number" => '0755']);
      Bank::create(["id" =>  8,"name" => 'Banco Bradesco'                       ,"number" => '2372']);
      Bank::create(["id" =>  9,"name" => 'Banco Itau'                           ,"number" => '3417']);
      Bank::create(["id" => 10,"name" => 'BESC'                                 ,"number" => '0272']);
      Bank::create(["id" => 11,"name" => 'BBV'                                  ,"number" => '6416']);
      Bank::create(["id" => 12,"name" => 'Unibanco'                             ,"number" => '4090']);
      Bank::create(["id" => 13,"name" => 'Sudameris'                            ,"number" => '3476']);
      Bank::create(["id" => 14,"name" => 'Banco Banrisul'                       ,"number" => '0418']);
      Bank::create(["id" => 15,"name" => 'Banco Santander'                      ,"number" => '0337']);
      Bank::create(["id" => 16,"name" => 'Mercantil'                            ,"number" => '3891']);
      Bank::create(["id" => 17,"name" => 'Banco Sicoob'                         ,"number" => '7560']);
      Bank::create(["id" => 18,"name" => 'BRB'                                  ,"number" => '0701']);
      Bank::create(["id" => 19,"name" => 'Banco Unicred'                        ,"number" => '1368']);
      Bank::create(["id" => 20,"name" => 'Banco do Brasil S/A Agência LONDRINA' ,"number" => '2755']);
      Bank::create(["id" => 21,"name" => 'Banco Inter'                          ,"number" => '0779' ]);
    }
}
