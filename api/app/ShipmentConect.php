<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ShipmentConect extends Model
{

    const TABELA = 'shipment_conect';
    const CAMPOS = ['id',"type","shipment_id",'updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        "type",                 //'tipo',
        "shipment_id"               //'conta_id',
    ];
}
