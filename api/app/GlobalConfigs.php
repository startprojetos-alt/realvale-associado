<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GlobalConfigs extends Model
{

    const TABELA = 'global_configs';
    const CAMPOS = ['id',"token",'cnpj','titulo_empresa','base64','assinatura','membership_value','account_id','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'account'    => 'App\Account',
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        "token",
        "cnpj",
        "titulo_empresa",
        "base64",
        "assinatura",
        "membership_value",
        "account_id",
    ];

    public function account()
    {
        return $this->belongsTo('App\Account');
    }
}
