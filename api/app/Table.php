<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Table extends Model
{

    const TABELA = 'tables';
    const CAMPOS = ['id','quota','start_range','end_range','type_monthly','value_monthly','franchise_type','franchise_value','minimum_monthly','use_tracker','tracker_value','price_table_id','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'priceTable' => 'App\PriceTable'
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        // 'cota',
        // 'intervalo_inicial',
        // 'intervalo_final',
        // 'tipo_mensalidade',
        // 'valor_mensalidade',
        // 'tipo_franquia',
        // 'valor_franquia',
        // 'usa_rastreador', 
        // 'valor_rastreador',
        'quota',
        'start_range',
        'end_range',
        'type_monthly',
        'value_monthly',
        'franchise_type',
        'franchise_value',
        'minimum_monthly',
        'use_tracker',
        'tracker_value',
        'price_table_id'
    ];

    public function priceTable(){
        return $this->belongsTo('App\PriceTable');
    }
}
