<?php

namespace App\Http\Middleware;

use App\Models\AppAssociado\AppToken;
use Closure;
use Illuminate\Http\Request;

/**
 * Autenticação do app do associado (Authorization: Bearer <token>).
 * Enquanto a senha inicial (RV + CPF/CNPJ) não for trocada, só a rota de troca de senha é liberada.
 */
class AuthAssociadoApp
{
    public function handle(Request $request, Closure $next, string $modo = 'completo')
    {
        $plain = $request->bearerToken();
        $token = $plain ? AppToken::with('associado')->where('token_hash', hash('sha256', $plain))->first() : null;

        if (!$token || !$token->associado || ($token->expires_at && $token->expires_at->isPast())) {
            return response()->json(['mensagem' => 'Sessão expirada. Entre novamente.'], 401);
        }

        if ($modo !== 'troca-senha' && $token->associado->must_change_password) {
            return response()->json(['mensagem' => 'Troque a senha inicial para continuar.', 'codigo' => 'TROCAR_SENHA'], 403);
        }

        if (!$token->last_used_at || $token->last_used_at->lt(now()->subMinutes(5))) {
            $token->forceFill(['last_used_at' => now()])->save();
        }

        $request->attributes->set('associado', $token->associado);
        $request->attributes->set('app_token', $token);

        return $next($request);
    }
}
