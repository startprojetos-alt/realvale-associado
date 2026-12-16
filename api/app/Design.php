<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Design extends Model
{

    const TABELA = 'designs';
    const CAMPOS = ['id',"name","status","period","fipe",'type',"automaker_id","fuel",'updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'automaker'    => 'App\Automaker',
        'vehicles'    => 'App\Vehicle',
        'priceTables'    => 'App\PriceTable',
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        "name",
        "status",
        "period",
        "fipe",
        "fuel",
        "type",
        "automaker_id"
    ];

    public function automaker()
    {
        return $this->belongsTo('App\Automaker');
    }
        
    public function vehicles(){
        return $this->hasMany('App\Vehicle');
    }
    
    public function priceTables(){
        return $this->belongsToMany('App\PriceTable','price_table_designs');
    }
}
