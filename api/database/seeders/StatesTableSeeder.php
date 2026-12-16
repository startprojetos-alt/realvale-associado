<?php

namespace Database\Seeders;

use App\State;
use Illuminate\Database\Seeder;

class StatesTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        State::create(['id' => 1, 'name' => 'Acre', 'UF' => 'AC']);
        State::create(['id' => 2, 'name' => 'Alagoas', 'UF' => 'AL']);
        State::create(['id' => 3, 'name' => 'Amapá', 'UF' => 'AP']);
        State::create(['id' => 4, 'name' => 'Amazonas', 'UF' => 'AM']);
        State::create(['id' => 5, 'name' => 'Bahia', 'UF' => 'BA']);
        State::create(['id' => 6, 'name' => 'Ceará', 'UF' => 'CE']);
        State::create(['id' => 7, 'name' => 'Distrito Federal', 'UF' => 'DF']);
        State::create(['id' => 8, 'name' => 'Espírito Santo', 'UF' => 'ES']);
        State::create(['id' => 9, 'name' => 'Goiás', 'UF' => 'GO']);
        State::create(['id' => 10, 'name' => 'Maranhão', 'UF' => 'MA']);
        State::create(['id' => 11, 'name' => 'Mato Grosso', 'UF' => 'MT']);
        State::create(['id' => 12, 'name' => 'Mato Grosso do Sul', 'UF' => 'MS']);
        State::create(['id' => 13, 'name' => 'Minas Gerais', 'UF' => 'MG']);
        State::create(['id' => 14, 'name' => 'Pará', 'UF' => 'PA']);
        State::create(['id' => 15, 'name' => 'Paraíba', 'UF' => 'PB']);
        State::create(['id' => 16, 'name' => 'Paraná', 'UF' => 'PR']);
        State::create(['id' => 17, 'name' => 'Pernambuco', 'UF' => 'PE']);
        State::create(['id' => 18, 'name' => 'Piauí', 'UF' => 'PI']);
        State::create(['id' => 19, 'name' => 'Rio de Janeiro', 'UF' => 'RJ']);
        State::create(['id' => 20, 'name' => 'Rio Grande do Norte', 'UF' => 'RN']);
        State::create(['id' => 21, 'name' => 'Rio Grande do Sul', 'UF' => 'RS']);
        State::create(['id' => 22, 'name' => 'Rondônia', 'UF' => 'RO']);
        State::create(['id' => 23, 'name' => 'Roraima', 'UF' => 'RR']);
        State::create(['id' => 24, 'name' => 'Santa Catarina', 'UF' => 'SC']);
        State::create(['id' => 25, 'name' => 'São Paulo', 'UF' => 'SP']);
        State::create(['id' => 26, 'name' => 'Sergipe', 'UF' => 'SE']);
        State::create(['id' => 27, 'name' => 'Tocantins', 'UF' => 'TO']);
    }
}
