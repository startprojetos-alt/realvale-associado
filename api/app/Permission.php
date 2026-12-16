<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{

    const TABELA = 'permissions';
    const CAMPOS = ['id',"name","type",'updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        "name",
        "type",
    ];

}
