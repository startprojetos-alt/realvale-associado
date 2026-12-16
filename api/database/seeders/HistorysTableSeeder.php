<?php

namespace Database\Seeders;

use App\History;
use Illuminate\Database\Seeder;

class HistorysTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        History::create(['mensagem' => "iniciou uma cotação"                                ,'date' => date("Y-m-d")                    ,'user_id' => 1,'price_id' => 1]);
        History::create(['mensagem' => "mudou o status de recebido para visto"              ,'date' => date("Y-m-d",strtotime('-1 day')),'user_id' => 1,'price_id' => 1]);
        History::create(['mensagem' => "Enviou as fotos de vistoria"                        ,'date' => date("Y-m-d",strtotime('-2 day')),'user_id' => 1,'price_id' => 1]);
        History::create(['mensagem' => "Mudou a ordem de iniciado para Aguardando Pagamento",'date' => date("Y-m-d",strtotime('-3 day')),'user_id' => 1,'price_id' => 1]);
        History::create(['mensagem' => "Alterações feitas"                                  ,'date' => date("Y-m-d",strtotime('-4 day')),'user_id' => 1,'price_id' => 1]);

        History::create(['mensagem' => "iniciou uma cotação"                                ,'date' => date("Y-m-d")                    ,'price_id' => 3]);
        History::create(['mensagem' => "mudou o status de recebido para visto"              ,'date' => date("Y-m-d",strtotime('-1 day')),'price_id' => 3]);
        History::create(['mensagem' => "Enviou as fotos de vistoria"                        ,'date' => date("Y-m-d",strtotime('-2 day')),'price_id' => 3]);
        History::create(['mensagem' => "Mudou a ordem de iniciado para Aguardando Pagamento",'date' => date("Y-m-d",strtotime('-3 day')),'price_id' => 3]);
        History::create(['mensagem' => "Alterações feitas"                                  ,'date' => date("Y-m-d",strtotime('-4 day')),'price_id' => 3]);
    }
}
