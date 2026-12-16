<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PlanProduct extends Model
{

    const TABELA = 'plans_products';
    const CAMPOS = ['id',"value","format","optional","plan_id","product_id",'updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'plan'    => 'App\Plan',
        'product'    => 'App\Product',
        'vehicles' => 'App\Vehicle'
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        "value",
        "format",
        "optional",
        "plan_id",
        "product_id"
    ];
    
    public function plan(){
        return $this->belongsTo('App\Plan');
    }

    public function product(){
        return $this->belongsTo('App\Product');
    }
    
    public function vehicles(){
        return $this->belongsToMany('App\Vehicle','vehicle_plan_product');
    }

}
