<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ReferenceImage extends Model
{

    const TABELA = 'reference_images';
    const CAMPOS = ['id','description','status','image','event_id','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'event' => 'App\Event'
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'description',
        'status',
        'image',
        'event_id',
    ];
        
    public function event()
    {
        return $this->belongsTo('App\Event');
    }
}
