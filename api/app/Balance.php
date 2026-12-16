<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Balance extends Model
{

    const TABELA = 'balances';
    const CAMPOS = ['id','status','value','user_id','price_id','ticket_id','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'user'    => 'App\User',
        'price'    => 'App\Price',
        'ticket'    => 'App\Ticket',
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'status',
        'value',
        'user_id',
        'price_id',
        'ticket_id',
    ];

    public function user()
    {
        return $this->belongsTo('App\User');
    }

    public function price()
    {
        return $this->belongsTo('App\Price');
    }
    
    public function ticket()
    {
        return $this->belongsTo('App\Ticket');
    }
}
