<?php

namespace Database\Seeders;

use App\Permission;
use Illuminate\Database\Seeder;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Permission::create(['id' => 1, "name" => "Administrador",'type' => "administrador"]);
        Permission::create(['id' => 2, "name" => "Associado"    ,'type' => "associado"]);
        Permission::create(['id' => 3, "name" => "Consultor"    ,'type' => "consultor"]);
        Permission::create(['id' => 4, "name" => "Funcionário"  ,'type' => "funcionario"]);
        Permission::create(['id' => 5, "name" => "Gerente"      ,'type' => "gerente"]);
    }
}
