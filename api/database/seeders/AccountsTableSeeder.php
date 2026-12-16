<?php

namespace Database\Seeders;

use App\Account;
use Illuminate\Database\Seeder;

class AccountsTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Account::create([
        'id' => 1,
        'type' => "corrente",
        'status' => "ativo",
        'agency' => "1547",
        'code_agency' => "7",
        'account' => "1547",
        'account_code' => "7",
        'wallet' => "54",
        'sequential_shipment' => 1,
        'card_ticket' => 1,
        'opening_balance' => 1,
        'balance' => 10,
        'maximum_add' => null,
        'pix' => "rodrigo@realvale.com.br",
        'bank_id' => 1,
        'user_id' => 1,
        ]);
        Account::create([
        'id' => 2,
        'type' => "poupanca",
        'status' => "ativo",
        'agency' => "1547",
        'code_agency' => "7",
        'account' => "1547",
        'account_code' => "7",
        'wallet' => "54",
        'sequential_shipment' => 1,
        'card_ticket' => 1,
        'opening_balance' => 1,
        'balance' => 10,
        'maximum_add' => null,
        'pix' => "wallacyalvarenga@gmail.com",
        'bank_id' => 1,
        'user_id' => 1
        ]);
        Account::create([
        'id' => 3,
        'type' => "poupanca",
        'status' => "ativo",
        'agency' => "1547",
        'code_agency' => "7",
        'account' => "1547",
        'account_code' => "7",
        'wallet' => "54",
        'sequential_shipment' => 1,
        'card_ticket' => 1,
        'opening_balance' => 1,
        'balance' => 10,
        'maximum_add' => null,
        'pix' => "wallacyalvarenga@gmail.com",
        'bank_id' => 1,
        'user_id' => 2
        ]);
        Account::create([
        'id' => 4,
        'convention' => '101004',
        'beneficiary_code' => '0997879-8',
        'type' => "corrente",
        'status' => "ativo",
        'agency' => "0101",
        'code_agency' => "5",
        'account' => "1547",
        'account_code' => "7",
        'wallet' => "01",
        'sequential_shipment' => 1,
        'card_ticket' => 1,
        'opening_balance' => 1,
        'balance' => 10,
        'maximum_add' => null,
        'pix' => "wallacyalvarenga@gmail.com",
        'bank_id' => 4,
        ]);
        Account::create([
        'id' => 5,
        'type' => "poupanca",
        'status' => "ativo",
        'agency' => "1547",
        'code_agency' => "7",
        'account' => "1547",
        'account_code' => "7",
        'wallet' => "54",
        'sequential_shipment' => 1,
        'card_ticket' => 1,
        'opening_balance' => 1,
        'balance' => 10,
        'maximum_add' => null,
        'pix' => "wallacyalvarenga@gmail.com",
        'bank_id' => 1,
        'user_id' => 4
        ]);
        Account::create([
        'id' => 6,
        'type' => "poupanca",
        'status' => "ativo",
        'agency' => "1547",
        'code_agency' => "7",
        'account' => "1547",
        'account_code' => "7",
        'wallet' => "54",
        'sequential_shipment' => 1,
        'card_ticket' => 1,
        'opening_balance' => 1,
        'balance' => 10,
        'maximum_add' => null,
        'pix' => "wallacyalvarenga@gmail.com",
        'bank_id' => 1,
        'user_id' => 6
        ]);
    }
}
