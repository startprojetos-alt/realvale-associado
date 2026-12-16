<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{

    const TABELA = 'events';
    const CAMPOS = ['id',"status",'name','description','product_id','updated_at','created_at'];

    protected $table = self::TABELA;

    const LISTA_RELACIONAMENTOS_MODEL = [
        'product'    => 'App\Product',
    ];

    protected $fillable = [
        'status',
        'name',
        'description',
    ];
        
    public function product()
    {
        return $this->belongsTo('App\Product');
    }
}
