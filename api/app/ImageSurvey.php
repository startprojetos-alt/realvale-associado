<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ImageSurvey extends Model
{

    const TABELA = 'image_surveys';
    const CAMPOS = ['id',"base64",'survey_id','price_id','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'survey' => 'App\Survey',
        'price' => 'App\Price'
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        "base64",
        'survey_id',
        'price_id'
    ];

    public function survey(){
        return $this->belongsTo('App\Survey');
    }

    public function price(){
        return $this->belongsTo('App\Price');
    }

}
