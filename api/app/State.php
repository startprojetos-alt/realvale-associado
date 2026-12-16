<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{

    const TABELA = 'states';
    const CAMPOS = ['id',"name","UF",'updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'cities'    => 'App\City',
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'name',
        'UF'
    ];

    public function cities()
    {
        return $this->hasMany('App\City');
    }
}
