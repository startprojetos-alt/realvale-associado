<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    const TABELA = 'cities';
    const CAMPOS = ['id',"name","ibge","state_id",'updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        "state"    => 'App\State',
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'name',
        'ibge',
        'state_id'
    ];

    public $regrasRelacionamentoDelete = [];

    public function state()
    {
        return $this->belongsTo('App\State');
    }
}
