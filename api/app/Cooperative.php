<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cooperative extends Model
{

    const TABELA = 'cooperatives';
    const CAMPOS = ['id','name','cnpj','primary','telephone','email','status','address_id','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'address'   => 'App\Address',
        'cities'    => 'App\City',
        'users'     => 'App\User',
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'name',
        'cnpj',
        'primary',
        'telephone',
        'email',
        'status',
        'address_id',
    ];

    public function address(){
        return $this->belongsTo('App\Address');
    }
            
    public function cities(){
        return $this->belongsToMany('App\City','cooperative_city');
    }
    
    public function users(){
        return $this->belongsToMany('App\Cooperative','users_cooperatives');
    }
}
