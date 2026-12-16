<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{

    const TABELA = 'banks';
    const CAMPOS = ['id',"name","number",'updated_at','created_at'];

    protected $table = self::TABELA;

    const LISTA_RELACIONAMENTOS_MODEL = [
        'account'    => 'App\Account',
    ];

    protected $fillable = [
        'name',
        'number'
    ];

    public function account()
    {
        return $this->hasMany('App\Account');
    }
}
