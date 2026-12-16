<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserSurvey extends Model
{

    const TABELA = 'users_surveys';
    const CAMPOS = ['id','user_id','survey_id','picture','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'user_id',
        'survey_id',
        'picture',
    ];

}
