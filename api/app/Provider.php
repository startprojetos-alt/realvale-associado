<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Provider extends Model
{

    const TABELA = 'providers';
    const CAMPOS = ['id','fantasy_name','social_reason','status','document','segment','goal','municipal_registration','state_registration','telephone','email','address_id','account_id','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'address' => 'App\Address',
        'account' => 'App\Account'
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'fantasy_name', //'nome_fantasia'
        'social_reason', //'razao_social'
        'status', //'status'
        'document', //'documento'
        'segment', //'segmento'
        'goal', //'fidelidade'
        'municipal_registration', //'inscricao_municipal'
        'state_registration', //'inscricao_estadual'
        'telephone', //'telefone'
        'email', //'email'
        'address_id', //'endereco_id'
        'account_id', //'conta_id'
    ];

    public function address(){
        return $this->belongsTo('App\Address');
    }

    public function account(){
        return $this->belongsTo('App\Account');
    }
}
