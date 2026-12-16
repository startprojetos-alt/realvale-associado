<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Price extends Model
{

    const TABELA = 'prices';
    const CAMPOS = ['id','status','order','expiry_day','responsible_id','user_id','vehicle_id','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'user'    => 'App\User',
        'responsible'    => 'App\User',
        'imageSurveys'    => 'App\ImageSurvey',
        'vehicle'       => 'App\Vehicle',
        'historys'       => 'App\History',
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'status',
        'order',
        'expiry_day',
        'responsible_id',
        'vehicle_id',
        'user_id',
        'updated_at',
    ];


    public function vehicle()
    {
        return $this->belongsTo('App\Vehicle','vehicle_id');
    }

    public function user()
    {
        return $this->belongsTo('App\User','user_id');
    }
    
    public function responsible()
    {
        return $this->belongsTo('App\User','responsible_id');
    }
    
    public function imageSurveys()
    {
        return $this->hasMany('App\ImageSurvey');
    }
    
    public function historys()
    {
        return $this->hasMany('App\History');
    }
}
