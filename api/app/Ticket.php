<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{

    const TABELA = 'tickets';
    const CAMPOS = ['id','status','document_number','our_number','digitable_line','due_date','processing_date','payment_date','issuance_date','reference','value','discount','fees','module','type','instructions','consider_closing',"referent",'associate_id','vehicle_id','account_id','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'associate' => 'App\User',
        'vehicle'   => 'App\Vehicle',
        'expenses'   => 'App\Expense',
        'account'   => 'App\Account'
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'status', //'status',
        'document_number', //'numero_documento',
        'our_number', //'nosso_numero',
        'digitable_line', //'linha_digitavel',
        'due_date', //'vencimento',
        'processing_date', //'data_processamento',
        'payment_date', //'data_pagamento',
        'issuance_date', //'data_emissao',
        'reference', //'referencia',
        'value', //'valor',
        'discount', //'desconto',
        'fees', //'juros',
        'module', //'modulo',
        'type', //'tipo',
        'instructions', //'instrucoes',
        'consider_closing', //'instrucoes',
        'referent', //'instrucoes',
        'associate_id', //'associado_id',
        'vehicle_id', //'associado_id',
        'account_id', //'associado_id',
    ];

    public function associate(){
        return $this->belongsTo('App\User');
    }

    public function account(){
        return $this->belongsTo('App\Account');
    }

    public function vehicle(){
        return $this->belongsTo('App\Vehicle');
    }

    public function expenses(){
        return $this->hasMany('App\Expense');
    }
}
