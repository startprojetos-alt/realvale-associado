<?php

namespace App\Models\AppAssociado;

use Illuminate\Database\Eloquent\Model;

class AppEventoMensagem extends Model
{
    protected $table = 'app_evento_mensagens';
    protected $fillable = ['autor', 'user_id', 'texto'];

    public function evento()
    {
        return $this->belongsTo(AppEvento::class, 'evento_id');
    }
}
