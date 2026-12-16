<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{

    const TABELA = 'accounts';
    const CAMPOS = ['id','status','agency','code_agency','account','account_code','wallet','sequential_shipment','card_ticket','opening_balance','balance','maximum_add','pix','type','convention','beneficiary_code','user_id','bank_id','updated_at','created_at'];

    protected $table = self::TABELA;

    const LISTA_RELACIONAMENTOS_MODEL = [
        'bank'    => 'App\Bank',
        'user'    => 'App\User',
    ];

    protected $fillable = [
        'status',
        'agency',
        'type',
        'code_agency',
        'account',
        'account_code',
        'wallet',
        'sequential_shipment',
        'card_ticket',
        'opening_balance',
        'balance',
        'maximum_add',
        'pix',
        'convention',
        'beneficiary_code',
        'user_id',
        'bank_id'
    ];

    public function bank()
    {
        return $this->belongsTo('App\Bank');
    }

    public function user()
    {
        return $this->belongsTo('App\User');
    }
}
