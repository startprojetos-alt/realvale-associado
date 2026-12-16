<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Automaker extends Model
{

    const TABELA = 'automakers';
    const CAMPOS = ['id',"name","status","standard","type",'updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'designs' => 'App\Design'
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        "name",
        "status",
        "type",
        "standard"
    ];
    
        
    public function designs()
    {
        return $this->hasMany('App\Design');
    }
}
