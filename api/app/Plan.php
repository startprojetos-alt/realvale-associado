<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{

    const TABELA = 'plans';
    const CAMPOS = ['id',"name","status","type","additional_value",'updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        "planProducts" => "App\PlanProduct",
        "regionals" => "App\Regional"
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        "name",
        "status",
        "type",
        "additional_value"
    ];
    
    public function planProducts(){
        return $this->hasMany('App\PlanProduct');
    }
        
    public function regionals(){
        return $this->belongsToMany('App\Regional','plans_regionals');
    }

}
