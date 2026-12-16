<?php

namespace Database\Seeders;

use App\Address;
use Illuminate\Database\Seeder;

class AddressesTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
                    // 'zip_code' => "",
            // 'city_id' => 1,
            // 'state_id' => 1,

        Address::create(['id' =>  1,"cep" => "29302115","address" => "Rua Marcondes Borges Morais"          ,"number" => "823","district" => "Zumbi"                            ,"complement" => "casa verde de 2 andares"  ,"city_id" => 820   ,"state_id" => 8]);
        Address::create(['id' =>  2,"cep" => "69340970","address" => "Avenida Nossa Senhora de Fátima 3086" ,"number" => "738","district" => "Centro"                           ,"complement" => "na esquina"               ,"city_id" => 4397  ,"state_id" => 23]);
        Address::create(['id' =>  3,"cep" => "33145520","address" => "Rua João Camargo Costa Sobrinho"      ,"number" => "395","district" => "Conjunto Palmital (São Benedito)" ,"complement" => "casa com portao laranja"  ,"city_id" => 544   ,"state_id" => 5]);
        Address::create(['id' =>  4,"cep" => "41500233","address" => "Rua Frei Isidório"                    ,"number" => "945","district" => "São Cristóvão"                    ,"complement" => "ao lado do sushi do joao" ,"city_id" => 538   ,"state_id" => 5]);
        Address::create(['id' =>  5,"cep" => "68927161","address" => "Avenida 12"                           ,"number" => "160","district" => "Provedor I"                       ,"complement" => "casa bonita"              ,"city_id" => 549   ,"state_id" => 5]);
        Address::create(['id' =>  6,"cep" => "57055609","address" => "Rua do Arame"                         ,"number" => "519","district" => "Pinheiro"                         ,"complement" => "casa de 3 andares"        ,"city_id" => 69    ,"state_id" => 2]);
        Address::create(['id' =>  7,"cep" => "72341203","address" => "Quadra QR 205 Conjunto 3"             ,"number" => "136","district" => "Samambaia Norte (Samambaia)"      ,"complement" => "ao lado do magazine liuza","city_id" => 804   ,"state_id" => 7]);
        Address::create(['id' =>  8,"cep" => "69316627","address" => "Rua Francisco Cezário Filho"          ,"number" => "429","district" => "Senador Hélio Campos"             ,"complement" => "perto do redclub"         ,"city_id" => 2590  ,"state_id" => 15]);
        Address::create(['id' =>  9,"cep" => "60867010","address" => "Rua A"                                ,"number" => "122","district" => "Passaré"                          ,"complement" => "perto da eletrozema"      ,"city_id" => 678   ,"state_id" => 6]);
        Address::create(['id' => 10,"cep" => "93260708","address" => "Travessa C"                           ,"number" => "882","district" => "Novo Esteio"                      ,"complement" => "na esquina da iraceu"     ,"city_id" => 4007  ,"state_id" => 21]);
        Address::create(['id' => 11,"cep" => "93260708","address" => "Travessa C"                           ,"number" => "882","district" => "Novo Esteio"                      ,"complement" => "na esquina da iraceu"     ,"city_id" => 4007  ,"state_id" => 21]);
        Address::create(['id' => 12,"cep" => "72507224","address" => "casa preta"                           ,"number" => "666","district" => "teste"                            ,"complement" => "teste"                    ,"city_id" => 1  ,"state_id" => 1]);
        Address::create(['id' => 13,"cep" => "72507224","address" => "casa preta"                           ,"number" => "666","district" => "teste"                            ,"complement" => "teste"                    ,"city_id" => 1  ,"state_id" => 1]);
        Address::create(['id' => 14,"cep" => "72507224","address" => "casa preta"                           ,"number" => "666","district" => "teste"                            ,"complement" => "teste"                    ,"city_id" => 1  ,"state_id" => 1]);
        Address::create(['id' => 15,"cep" => "72507224","address" => "casa preta"                           ,"number" => "666","district" => "teste"                            ,"complement" => "teste"                    ,"city_id" => 1  ,"state_id" => 1]);
    }
}
