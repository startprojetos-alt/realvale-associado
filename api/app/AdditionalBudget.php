<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AdditionalBudget extends Model
{

    const TABELA = 'additional_budgets';
    const CAMPOS = ['id','part','value','date','comments','event','status','legalStatus','telephone','victim_causing','participation','provider_id','vehicle_id','address_id','associate_id','regional_id','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'provider' => 'App\Provider',
        'vehicle' => 'App\Vehicle',
        'address' => 'App\Address',
        'associate' => 'App\User',
        'regional' => 'App\Regional',
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'part', // peca
        'value', // valor
        'date', // data
        'comments', // observacoes
        'event',
        'status',
        'legalStatus',
        'telephone',
        'victim_causing',
        'participation',
        'provider_id', // fornecedor_id
        'vehicle_id', // veiculo_id
        'address_id',
        'associate_id',
        'regional_id',
    ];

    public function provider()
    {
        return $this->belongsTo('App\Provider');
    }
    
    public function vehicle()
    {
        return $this->belongsTo('App\Vehicle');
    }
    
    public function address()
    {
        return $this->belongsTo('App\Address');
    }
    
    public function associate()
    {
        return $this->belongsTo('App\User','associate_id');
    }
    
    public function regional()
    {
        return $this->belongsTo('App\Regional');
    }
}
