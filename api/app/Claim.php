<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Claim extends Model
{

    const TABELA = 'claims';//ocorrencia
    const CAMPOS = ['id','code','person','status','date','participation','total','legal_status','victim_cause','telephone','latitude','longitude','comments','provider_id','address_id','vehicle_id','event_id','regional_id','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'claimAudios' => 'App\ClaimAudio',
        'provider' => 'App\Provider',
        'vehicle' => 'App\Vehicle',
        'regional' => 'App\Regional',
        'address' => 'App\Address',
        'claimImages' => 'App\ClaimImage',
        'event' => 'App\Event',
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'code',
        'person', //'pessoa'
        'status', //'status'
        'date', //'data'
        'participation', //'participacao'
        'total', //'total'
        'legal_status', //'status_juridico'
        'victim_cause', //'vitima_causador'
        'telephone', //'telefone'
        'latitude',
        'longitude',
        'provider_id', //'fornecedor'
        'address_id', //'endereco_id'
        'vehicle_id', //'regional_id'
        'regional_id', //'regional_id'
        'event_id', //'event_id'
    ];
            
    public function claimAudios()
    {
        return $this->hasMany('App\ClaimAudio');
    }

    public function claimImages()
    {
        return $this->hasMany('App\ClaimImage');
    }

    public function event()
    {
        return $this->belongsTo('App\Event');
    }

    public function provider()
    {
        return $this->belongsTo('App\Provider');
    }

    public function vehicle()
    {
        return $this->belongsTo('App\Vehicle');
    }

    public function regional()
    {
        return $this->belongsTo('App\Regional');
    }

    public function address()
    {
        return $this->belongsTo('App\Address');
    }

}
