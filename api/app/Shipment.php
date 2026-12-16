<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{

    const TABELA = 'shipment';
    const CAMPOS = ['id',"type","title","start_issue_date","final_issue_date","start_due_date","final_due_date","our_initial_number","our_final_number","batch","module","format_generation","reference","sequential","type_boleto","vehicle_situation","associated_situation","account_id",'updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'account'    => 'App\Account',
        'shipmentConections'    => 'App\ShipmentConect',
    ];

    protected $table = self::TABELA;

    protected $fillable = [

        "type",                 //'tipo',
        "title",                //'titulo',
        "start_issue_date",     //'data_emissao_inicial',
        "final_issue_date",     //'data_emissao_final',
        "start_due_date",       //'data_vencimento_inicial',
        "final_due_date",       //'data_vencimento_final',
        "our_initial_number",   //'nosso_numero_inicial',
        "our_final_number",     //'nosso_numero_final',
        "batch",                //'lote',
        "module",               //'modulo',
        "format_generation",    //'formato_geracao',
        "reference",            //'referencia',
        "sequential",           //'sequencial',
        "type_boleto",          //'tipo_boleto',
        "vehicle_situation",    //'situacao_veiculo',
        "associated_situation", //'situacao_associado',
        "account_id"               //'conta_id',

    ];

    public function account()
    {
        return $this->belongsTo('App\Account');
    }

    public function shipmentConections()
    {
        return $this->hasMany('App\ShipmentConect');
    }
}
