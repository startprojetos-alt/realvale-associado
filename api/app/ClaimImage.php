<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ClaimImage extends Model
{

    const TABELA = 'clains_images';
    const CAMPOS = ['id','reference_image_id','claim_id','blob','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'referenceImage' => 'App\ReferenceImage'
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'reference_image_id',
        'claim_id',
        'blob'
    ];
                
    public function referenceImage()
    {
        return $this->belongsTo('App\ReferenceImage');
    }
    
}
