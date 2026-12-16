<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SendEmail extends Model
{

    const TABELA = 'send_email';
    const CAMPOS = ['id',"email","type","token","user_id",'updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        "email",
        "type",
        "token",
        "user_id"
    ];

}
