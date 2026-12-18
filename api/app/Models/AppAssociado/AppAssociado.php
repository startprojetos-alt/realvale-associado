<?php

namespace App\Models\AppAssociado;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AppAssociado extends Model
{
    protected $table = 'app_associados';
    protected $fillable = ['documento', 'nome', 'sga_codigo_associado', 'must_change_password'];
    protected $hidden = ['password'];
    protected $casts = ['must_change_password' => 'boolean', 'last_login_at' => 'datetime'];

    /** Senha do primeiro acesso: "RV" + CPF/CNPJ só com dígitos. */
    public static function senhaInicial(string $documento): string
    {
        return 'RV' . $documento;
    }

    public static function normalizarDocumento(?string $doc): string
    {
        return preg_replace('/\D/', '', (string) $doc);
    }

    public function confereSenha(string $senha): bool
    {
        if ($this->password === null) {
            return strtoupper(trim($senha)) === self::senhaInicial($this->documento);
        }

        return Hash::check($senha, $this->password);
    }

    public function definirSenha(string $senha): void
    {
        $this->password = Hash::make($senha);
        $this->must_change_password = false;
        $this->save();
    }

    /** Cria um token de acesso e devolve o valor em texto (só aparece uma vez). */
    public function emitirToken(): string
    {
        $plain = Str::random(64);
        $this->tokens()->create([
            'token_hash' => hash('sha256', $plain),
            'expires_at' => now()->addDays(90),
        ]);

        return $plain;
    }

    public function tokens()
    {
        return $this->hasMany(AppToken::class, 'associado_id');
    }

    public function eventos()
    {
        return $this->hasMany(AppEvento::class, 'associado_id');
    }

    public function assistencias()
    {
        return $this->hasMany(AppAssistencia::class, 'associado_id');
    }
}
