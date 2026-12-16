<?php

namespace Database\Seeders;

use App\Survey;
use Illuminate\Database\Seeder;

class SurveysTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Survey::create(['id' => 1,"name" => "Selfie do associado com documento CNH" ,"image" => "https://ik.imagekit.io/goup/mtrans/wp-content/uploads/2021/05/CNH-Provisoria-em-2021.jpg"  ,"active" => true,"description" => "Tire uma foto do DNH. Certifique-se que todo documento seja exibido","type" => "carro"]);
        Survey::create(['id' => 2,"name" => "Documento CNH do addociado"            ,"image" => "https://gringo.com.vc/wp-content/uploads/2021/05/geral-CNH-867x1024.png"                   ,"active" => true,"description" => "Tire uma foto da CNH. Certifique-se que todo Documento seja exibido","type" => "carro"]);
        Survey::create(['id' => 3,"name" => "Documento do veículo - Frente"         ,"image" => "https://images.noticiasautomotivas.com.br/img/f/1-1140x641-1024x576.jpg"                   ,"active" => true,"description" => "Tire uma foto da parte frontal do Documento do veículo. Certifique-se que todo Documento seja exibido","type" => "carro"]);
        Survey::create(['id' => 4,"name" => "Comprovante de endereço"               ,"image" => "https://revistacenarium.com.br/wp-content/uploads/2021/10/conta-de-luz.jpeg"               ,"active" => true,"description" => "Tire uma foto do Comprovante de endereço. Certifique-se que todo Comprovante de endereço seja exibido","type" => "carro"]);
        
        Survey::create(['id' => 5,"name" => "Selfie do associado com documento CNH" ,"image" => "https://ik.imagekit.io/goup/mtrans/wp-content/uploads/2021/05/CNH-Provisoria-em-2021.jpg"  ,"active" => true,"description" => "Tire uma foto do DNH. Certifique-se que todo documento seja exibido","type" => "moto"]);
        Survey::create(['id' => 6,"name" => "Documento CNH do addociado"            ,"image" => "https://gringo.com.vc/wp-content/uploads/2021/05/geral-CNH-867x1024.png"                   ,"active" => true,"description" => "Tire uma foto da CNH. Certifique-se que todo Documento seja exibido","type" => "moto"]);
        Survey::create(['id' => 7,"name" => "Documento do veículo - Frente"         ,"image" => "https://images.noticiasautomotivas.com.br/img/f/1-1140x641-1024x576.jpg"                   ,"active" => true,"description" => "Tire uma foto da parte frontal do Documento do veículo. Certifique-se que todo Documento seja exibido","type" => "moto"]);
        Survey::create(['id' => 8,"name" => "Comprovante de endereço"               ,"image" => "https://revistacenarium.com.br/wp-content/uploads/2021/10/conta-de-luz.jpeg"               ,"active" => true,"description" => "Tire uma foto do Comprovante de endereço. Certifique-se que todo Comprovante de endereço seja exibido","type" => "moto"]);
        
        Survey::create(['id' => 9,"name" => "Selfie do associado com documento CNH" ,"image" => "https://ik.imagekit.io/goup/mtrans/wp-content/uploads/2021/05/CNH-Provisoria-em-2021.jpg"  ,"active" => true,"description" => "Tire uma foto do DNH. Certifique-se que todo documento seja exibido","type" => "caminhao"]);
        Survey::create(['id' => 10,"name" => "Documento CNH do addociado"            ,"image" => "https://gringo.com.vc/wp-content/uploads/2021/05/geral-CNH-867x1024.png"                   ,"active" => true,"description" => "Tire uma foto da CNH. Certifique-se que todo Documento seja exibido","type" => "caminhao"]);
        Survey::create(['id' => 11,"name" => "Documento do veículo - Frente"         ,"image" => "https://images.noticiasautomotivas.com.br/img/f/1-1140x641-1024x576.jpg"                   ,"active" => true,"description" => "Tire uma foto da parte frontal do Documento do veículo. Certifique-se que todo Documento seja exibido","type" => "caminhao"]);
        Survey::create(['id' => 12,"name" => "Comprovante de endereço"               ,"image" => "https://revistacenarium.com.br/wp-content/uploads/2021/10/conta-de-luz.jpeg"               ,"active" => true,"description" => "Tire uma foto do Comprovante de endereço. Certifique-se que todo Comprovante de endereço seja exibido","type" => "caminhao"]);
    }
}
