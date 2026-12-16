<?php

namespace App\Models\AppAssociado;

use Illuminate\Database\Eloquent\Model;

class AppEventoArquivo extends Model
{
    protected $table = 'app_evento_arquivos';
    protected $fillable = ['tipo', 'rotulo', 'path'];

    public function evento()
    {
        return $this->belongsTo(AppEvento::class, 'evento_id');
    }
}
