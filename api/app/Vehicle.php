<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{

    const TABELA = 'vehicles';
    const CAMPOS = ['id',"plate","chassi","year","mode_use","due_date","value_fipe","status","engine_capacity"/*,'valor'*/,"regional_id","design_id","automaker_id","user_id","plan_id",'updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'regional'    => 'App\Regional',
        'design'    => 'App\Design',
        'automaker'    => 'App\Automaker',
        'plan'    => 'App\Plan',
        'user'    => 'App\User',
        'planProducts'    => 'App\PlanProduct',
        'tickets'    => 'App\Ticket',
        'prices'    => 'App\Price',
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        "plate",
        "chassi",
        "year",
        "mode_use",
        "due_date",
        "value_fipe",
        "status",
        "engine_capacity",
        // 'valor',
        "regional_id",
        "automaker_id",
        "design_id",
        "plan_id",
        "user_id"
    ];

    public function prices()
    {
        return $this->hasMany('App\Price');
    }
    
    public function regional()
    {
        return $this->belongsTo('App\Regional');
    }

    public function design()
    {
        return $this->belongsTo('App\Design');
    }

    public function automaker()
    {
        return $this->belongsTo('App\Automaker');
    }

    public function plan()
    {
        return $this->belongsTo('App\Plan');
    }

    public function planProducts()
    {
        return $this->belongsToMany('App\PlanProduct','vehicle_plan_product');
    }

    public function user()
    {
        return $this->belongsTo('App\User');
    }
    
    public function tickets(){
        return $this->hasMany('App\Ticket');
    }
}
