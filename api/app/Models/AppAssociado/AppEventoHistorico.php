<?php

namespace App\Models\AppAssociado;

use Illuminate\Database\Eloquent\Model;

class AppEventoHistorico extends Model
{
    protected $table = 'app_evento_historicos';
    protected $fillable = ['etapa', 'descricao'];

    public function evento()
    {
        return $this->belongsTo(AppEvento::class, 'evento_id');
    }
}
