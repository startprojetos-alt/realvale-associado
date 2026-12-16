<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ClaimAudio extends Model
{

    const TABELA = 'clains_audios';
    const CAMPOS = ['id','reference_audio_id','claim_id','blob','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'referenceAudio' => 'App\referenceAudio'
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'reference_audio_id',
        'claim_id',
        'blob'
    ];
                
    public function referenceAudio()
    {
        return $this->belongsTo('App\referenceAudio');
    }
    
}
