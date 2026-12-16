<?php

namespace Database\Seeders;

use App\Product;
use Illuminate\Database\Seeder;

class ProductsTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Product::create(['id' => 1,'image' => "https://pemavel.com.br/wp-content/uploads/2018/12/trocar-de-carro-avalia%C3%A7%C3%A3o.jpg",'name' => "Seguro"            ,'description' => "Seu carro será protegido contra furto e roubo ao emitir o BO."   ,'status' => "ativo"]);
        Product::create(['id' => 2,'image' => "https://pemavel.com.br/wp-content/uploads/2018/12/trocar-de-carro-avalia%C3%A7%C3%A3o.jpg",'name' => "Guincho"           ,'description' => "Guincho 24 horas ao qualquer lugar"                              ,'status' => "ativo"]);
        Product::create(['id' => 3,'image' => "https://pemavel.com.br/wp-content/uploads/2018/12/trocar-de-carro-avalia%C3%A7%C3%A3o.jpg",'name' => "Veiculo reserva"   ,'description' => "Veiculo reserva para caso de batida"                             ,'status' => "ativo"]);
        Product::create(['id' => 4,'image' => "https://pemavel.com.br/wp-content/uploads/2018/12/trocar-de-carro-avalia%C3%A7%C3%A3o.jpg",'name' => "Assistencia 24h"   ,'description' => "Assistencia 24h da realvale"                                     ,'status' => "ativo"]);
    }
}
