<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class History extends Model
{

    const TABELA = 'historys';
    const CAMPOS = ['id','mensagem','date','user_id','price_id','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'user'    => 'App\User',
        'price'    => 'App\Price',
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'mensagem',
        'data',
        'user_id',
        'price_id',
    ];

    public function user()
    {
        return $this->belongsTo('App\User');
    }

    public function prices()
    {
        return $this->hasMany('App\Price');
    }
}
