<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RequestCollection extends Model
{

    const TABELA = 'requests_collections';
    const CAMPOS = ['id','status','value','user_id','account_id','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'status',
        'value',
        'user_id',
        'account_id',
    ];
}
