<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

    const TABELA = 'products';
    const CAMPOS = ['id','image','name','description','status','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'image',
        'name',
        'description',
        'status',
    ];

}
