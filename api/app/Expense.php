<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{

    const TABELA = 'expenses';
    const CAMPOS = ['id','ticket_id','vehicle_id','user_id','product_id','value','title','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'ticket' => 'App\Ticket',
        'vehicle' => 'App\Vehicle',
        'product' => 'App\Product',
        'recipient' => 'App\User'
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'ticket_id',
        'vehicle_id',
        'user_id',
        'value',
        'title',
    ];

    public function ticket(){
        return $this->belongsTo('App\Ticket');
    }

    public function vehicle(){
        return $this->belongsTo('App\Vehicle');
    }

    public function product(){
        return $this->belongsTo('App\Product');
    }

    public function recipient(){
        return $this->belongsTo('App\User','user_id');
    }
}
