<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PriceTable extends Model
{

    const TABELA = 'price_tables';
    const CAMPOS = ['id','name','type','status','driver','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        "regionals" => "App\Regional",
        "designs" => "App\Design",
        "tables" => "App\Table",
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'name',
        'type',
        'status',
        'driver'
    ];

    public function regionals(){
        return $this->belongsToMany('App\Regional','price_table_regional');
    }

    public function designs(){
        return $this->belongsToMany('App\Design','price_table_designs');
    }

    public function tables(){
        return $this->hasMany('App\Table');
    }
}
