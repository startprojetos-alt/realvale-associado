<?php

namespace App\Models\AppAssociado;

use Illuminate\Database\Eloquent\Model;

class AppToken extends Model
{
    protected $table = 'app_tokens';
    protected $fillable = ['token_hash', 'expires_at', 'last_used_at'];
    protected $casts = ['expires_at' => 'datetime', 'last_used_at' => 'datetime'];

    public function associado()
    {
        return $this->belongsTo(AppAssociado::class, 'associado_id');
    }
}
