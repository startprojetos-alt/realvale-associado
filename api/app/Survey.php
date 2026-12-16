<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{

    const TABELA = 'survey';
    const CAMPOS = ['id',"name","image","active","description","type",'updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        "name",
        "image",
        "active",
        "description",
        "type"
    ];
}
