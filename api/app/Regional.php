<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Regional extends Model
{

    const TABELA = 'regionals';
    const CAMPOS = ['id',"name","primary","cnpj","telephone","email","status","address_id",'updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'priceTables'    => 'App\PriceTable',
        'address'    => 'App\Address',
        'cities'    => 'App\City',
        'users'    => 'App\User',
        'plans'    => 'App\Plan',
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        "name",
        "primary",
        "cnpj",
        "telephone",
        "email",
        "status",
        "address_id"
    ];

    public function users(){
        return $this->belongsToMany('App\User','users_regionals');
    }

    public function priceTables(){
        return $this->belongsToMany('App\PriceTable','price_table_regional');
    }
        
    public function cities(){
        return $this->belongsToMany('App\City','regional_city');
    }

    public function address()
    {
        return $this->belongsTo('App\Address');
    }
            
    public function plans(){
        return $this->belongsToMany('App\Plan','plans_regionals');
    }
}
