<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{

    const TABELA = 'addresses';
    const CAMPOS = ['id',"cep","address","number","district","complement","state_id","city_id",'updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'state'    => 'App\State',
        'city'    => 'App\City',
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        "cep",
        "address",
        "number",
        "district",
        "complement"
    ];

    public function state()
    {
        return $this->belongsTo('App\State');
    }
    
    public function city()
    {
        return $this->belongsTo('App\City');
    }
}
