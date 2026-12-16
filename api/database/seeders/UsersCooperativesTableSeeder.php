<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class UsersCooperativesTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        DB::table("users_cooperatives")->insert(['user_id' => 1, 'cooperative_id' => 1]);
        DB::table("users_cooperatives")->insert(['user_id' => 1, 'cooperative_id' => 2]);
        DB::table("users_cooperatives")->insert(['user_id' => 1, 'cooperative_id' => 3]);
    }
}
