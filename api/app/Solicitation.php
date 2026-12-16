<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Solicitation extends Model
{

    const TABELA = 'solicitations';
    const CAMPOS = ['id','status','value','user_id','account_id','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'user'    => 'App\User',
        'account'    => 'App\Account',
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'status',
        'value',
        'user_id',
        'account_id',
    ];

    public function user()
    {
        return $this->belongsTo('App\User');
    }

    public function account()
    {
        return $this->belongsTo('App\Account');
    }
}
