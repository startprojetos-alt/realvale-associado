<?php

namespace Database\Seeders;

use App\User;
use Illuminate\Database\Seeder;
use DB;

class UsersTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => "Rodrigo", 
            'document' => "44802354002", 
            'birth_date' => date('1900-01-01'), 
            'telephone' => "83988736311",
            // 'email' => "rodrigo@realvale.com.br", 
            'email' => "teste@teste.com", 
            'status' => "ativo", 
            'accession' => date('2000-01-01'), 
            'payment_form' => "boleto", 
            'day_time' => "10", 
            'password' => md5("123456"), 
            'per_page' => 10, 
            'image' => 'https://cdn.folhape.com.br/img/pc/1100/1/dn_arquivo/2021/03/silvio-santos.jpg',
            'address_id' => 1, 
            // 'cooperative_id' => 1
        ]);

        User::create([
            'name' => "Algusto limeira", 
            'document' => "44802354002", 
            'birth_date' => date('1900-01-01'), 
            'telephone' => "83988736311",
            'email' => "algusto@limerira.com", 
            'status' => "ativo", 
            'accession' => date('2000-01-01'), 
            'payment_form' => "boleto", 
            'day_time' => "10", 
            'password' => md5("123456"), 
            'per_page' => 10, 
            'image' => 'https://live.staticflickr.com/7150/6643807645_c4acfb808c_b.jpg',
            'address_id' => 2, 
            'cooperative_id' => 1
        ]);









        User::create([
            'name' => "Associado", 
            'document' => "44802354002", 
            'birth_date' => date('1900-01-01'), 
            'telephone' => "83988736311",
            'email' => "algusto@limerira.com", 
            'status' => "ativo", 
            'accession' => date('2000-01-01'), 
            'payment_form' => "boleto", 
            'day_time' => "10", 
            'password' => md5("123456"), 
            'per_page' => 10, 
            'image' => 'https://live.staticflickr.com/7150/6643807645_c4acfb808c_b.jpg',
            'address_id' => 3, 
            'cooperative_id' => 1
        ]);

        User::create([
            'name' => "Gerente", 
            'document' => "44802354002", 
            'birth_date' => date('1900-01-01'), 
            'telephone' => "83988736311",
            'email' => "gerente@teste.com", 
            'status' => "ativo", 
            'accession' => date('2000-01-01'), 
            'payment_form' => "boleto", 
            'day_time' => "10", 
            'password' => md5("123456"), 
            'per_page' => 10, 
            'image' => 'https://live.staticflickr.com/7150/6643807645_c4acfb808c_b.jpg',
            'address_id' => 4, 
            'cooperative_id' => 1,
            'value_payment_accession' => 150,
            'format_payment_residual' => 'porcentagem',
            'value_payment_residual' => 20,
            'regional_id' => 1,
        ]);

        User::create([
            'name' => "Funcionario", 
            'document' => "44802354002", 
            'birth_date' => date('1900-01-01'), 
            'telephone' => "83988736311",
            'email' => "algusto@limerira.com", 
            'status' => "ativo", 
            'accession' => date('2000-01-01'), 
            'payment_form' => "boleto", 
            'day_time' => "10", 
            'password' => md5("123456"), 
            'per_page' => 10, 
            'image' => 'https://live.staticflickr.com/7150/6643807645_c4acfb808c_b.jpg',
            'address_id' => 5, 
            'cooperative_id' => 1
        ]);

        User::create([
            'name' => "Consultor", 
            'document' => "44802354002", 
            'birth_date' => date('1900-01-01'), 
            'telephone' => "83988736311",
            'email' => "consultor@teste.com", 
            'status' => "ativo", 
            'accession' => date('2000-01-01'), 
            'payment_form' => "boleto", 
            'day_time' => "10", 
            'password' => md5("123456"), 
            'per_page' => 10, 
            'image' => 'https://live.staticflickr.com/7150/6643807645_c4acfb808c_b.jpg',
            'address_id' => 6, 
            'cooperative_id' => 1,
            'value_payment_accession' => 150,
            'format_payment_residual' => 'porcentagem',
            'value_payment_residual' => 20,
            'value_payment_accession_manager' => 0,
            'format_payment_residual_manager' => 'porcentagem',
            'value_payment_residual_manager' => 10,
            'manager_id' => 4,
            'regional_id' => 1,
        ]);

        DB::table("users_permissions")->insert(['permission_id' => 1, 'user_id' => 1]);
        DB::table("users_permissions")->insert(['permission_id' => 2, 'user_id' => 1]);
        DB::table("users_regionals")->insert(['user_id' => 1, 'regional_id' => 1]);
        DB::table("users_regionals")->insert(['user_id' => 1, 'regional_id' => 2]);
        DB::table("users_regionals")->insert(['user_id' => 1, 'regional_id' => 3]);
        
        DB::table("users_permissions")->insert(['permission_id' => 3, 'user_id' => 2]);
        DB::table("users_regionals")->insert(['user_id' => 2, 'regional_id' => 1]);
        DB::table("users_regionals")->insert(['user_id' => 2, 'regional_id' => 2]);
        DB::table("users_regionals")->insert(['user_id' => 2, 'regional_id' => 3]);

        DB::table("users_permissions")->insert(['permission_id' => 2, 'user_id' => 3]);

        DB::table("users_permissions")->insert(['permission_id' => 5, 'user_id' => 4]);

        DB::table("users_permissions")->insert(['permission_id' => 4, 'user_id' => 5]);

        DB::table("users_permissions")->insert(['permission_id' => 3, 'user_id' => 6]);
    }
}
