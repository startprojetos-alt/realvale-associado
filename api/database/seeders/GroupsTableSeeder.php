<?php

namespace Database\Seeders;

use App\Group;
use App\DocumentGroup;
use Illuminate\Database\Seeder;

class GroupsTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Group::create(['id' => 1,"name" => "Cabeçalho Veiculos"]);
        Group::create(['id' => 2,"name" => "Dados do associado"]);
        Group::create(['id' => 3,"name" => "Dados do Veiculo"]);
        Group::create(['id' => 4,"name" => "Informações do produto"]);
        Group::create(['id' => 5,"name" => "Informações legais"]);
        Group::create(['id' => 6,"name" => "Assinaturas"]);
        
        DocumentGroup::create(['id' => 1,'group_id' => 1, 'document_id' => 1,'order' => 1]);
        DocumentGroup::create(['id' => 2,'group_id' => 2, 'document_id' => 1,'order' => 2]);
        DocumentGroup::create(['id' => 3,'group_id' => 3, 'document_id' => 1,'order' => 3]);
        DocumentGroup::create(['id' => 4,'group_id' => 4, 'document_id' => 1,'order' => 4]);
        DocumentGroup::create(['id' => 5,'group_id' => 5, 'document_id' => 1,'order' => 5]);
        DocumentGroup::create(['id' => 6,'group_id' => 6, 'document_id' => 1,'order' => 6]);
    }
}