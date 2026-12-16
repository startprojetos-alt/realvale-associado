<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ReferenceAudio extends Model
{

    const TABELA = 'references_audios';
    const CAMPOS = ['id','description','time','status','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'description',
        'time',
        'status'
    ];
}
