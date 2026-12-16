<?php

namespace Database\Seeders;

use App\Table;
use Illuminate\Database\Seeder;

class TablesTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * 
     * @return void
     */
    public function run()
    {
        Table::create(['id' => 1, 'quota' => 1,'start_range' => 0       ,'end_range' =>    30000,'type_monthly' => "valor"      ,'value_monthly' =>   70,'franchise_type' =>       "valor",'franchise_value' => 1100,'use_tracker' => false,'tracker_value' =>   0,'price_table_id' => 1]);
        Table::create(['id' => 2, 'quota' => 1,'start_range' => 30000.01,'end_range' =>    34000,'type_monthly' => "valor"      ,'value_monthly' =>   70,'franchise_type' => "porcentagem",'franchise_value' =>    4,'use_tracker' => false,'tracker_value' =>   0,'price_table_id' => 1]);
        Table::create(['id' => 3, 'quota' => 1,'start_range' => 34000.01,'end_range' => 79999.99,'type_monthly' => "porcentagem",'value_monthly' => 0.21,'franchise_type' => "porcentagem",'franchise_value' =>    4,'use_tracker' => false,'tracker_value' =>   0,'price_table_id' => 1]);
        Table::create(['id' => 4, 'quota' => 0,'start_range' => 80000   ,'end_range' =>   100000,'type_monthly' => "porcentagem",'value_monthly' => 0.21,'franchise_type' => "porcentagem",'franchise_value' =>    4,'use_tracker' =>  true,'tracker_value' => 100,'price_table_id' => 1]);
    }
}
