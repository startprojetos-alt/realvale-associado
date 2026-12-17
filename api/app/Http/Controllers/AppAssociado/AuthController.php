<?php

namespace App\Http\Controllers\AppAssociado;

use App\Models\AppAssociado\AppAssociado;
use App\Services\Sga\SgaException;
use App\Services\Sga\SgaGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Login do app: CPF/CNPJ + senha.
 * Primeiro acesso: senha = "RV" + CPF/CNPJ (só dígitos). O associado precisa existir e estar ativo
 * no SGA, e é obrigado a criar uma senha nova antes de usar o app.
 */
class AuthController extends AppController
{
    /** Situações do SGA que não podem entrar no app (inadimplentes entram, para pagar os boletos). */
    public const SITUACOES_BLOQUEADAS = ['INATIVO', 'NEGADO', 'CANCELADO', 'CANCELAMENTO', 'EXPIRADO', 'RECUSADO'];

    public function login(Request $request, SgaGateway $sga)
    {
        $doc = AppAssociado::normalizarDocumento($request->input('documento'));
        $senha = (string) $request->input('senha');

        if (!in_array(strlen($doc), [11, 14], true) || $senha === '') {
            return $this->erro('Informe CPF (11 dígitos) ou CNPJ (14 dígitos) e a senha.');
        }

        $associado = AppAssociado::where('documento', $doc)->first();

        if (!$associado) {
            // Primeiro acesso: só aceita a senha inicial e só cria a conta se o SGA confirmar o associado.
            if (strtoupper(trim($senha)) !== AppAssociado::senhaInicial($doc)) {
                return $this->erro('CPF/CNPJ ou senha incorretos.', 401);
            }
            try {
                $dados = $sga->buscarAssociadoPorCpf($doc);
            } catch (SgaException $e) {
                Log::warning('AppAssociado login: ' . $e->getMessage());

                return $this->erro('Não foi possível validar seu cadastro agora. Tente novamente em instantes.', 503);
            }
            if (!$dados) {
                return $this->erro('CPF/CNPJ ou senha incorretos.', 401);
            }
            if (in_array(strtoupper($dados['descricao_situacao'] ?? ''), self::SITUACOES_BLOQUEADAS, true)) {
                return $this->erro('Seu cadastro não está ativo. Fale com a Realvale.', 403);
            }
            $associado = AppAssociado::create([
                'documento' => $doc,
                'nome' => $dados['nome'] ?? null,
                'sga_codigo_associado' => $dados['codigo_associado'] ?? null,
                'must_change_password' => true,
            ]);
        } elseif (!$associado->confereSenha($senha)) {
            return $this->erro('CPF/CNPJ ou senha incorretos.', 401);
        }

        $associado->forceFill(['last_login_at' => now()])->save();

        return response()->json([
            'token' => $associado->emitirToken(),
            'trocar_senha' => $associado->must_change_password,
            'associado' => ['nome' => $associado->nome, 'documento' => $associado->documento],
        ]);
    }

    public function trocarSenha(Request $request)
    {
        $a = $this->associado($request);
        $nova = (string) $request->input('nova_senha');

        if (!$a->must_change_password && !$a->confereSenha((string) $request->input('senha_atual'))) {
            return $this->erro('Senha atual incorreta.', 401);
        }
        if (strlen($nova) < 6 || !preg_match('/\d/', $nova) || !preg_match('/[A-Za-z]/', $nova)) {
            return $this->erro('Use pelo menos 6 caracteres, com letras e números.');
        }
        if (strtoupper($nova) === AppAssociado::senhaInicial($a->documento)) {
            return $this->erro('A nova senha não pode ser igual à senha inicial.');
        }

        $a->definirSenha($nova);
        // Encerra as outras sessões; mantém a atual.
        $a->tokens()->where('id', '!=', $request->attributes->get('app_token')->id)->delete();

        return response()->json(['mensagem' => 'Senha alterada.']);
    }

    public function logout(Request $request)
    {
        $request->attributes->get('app_token')->delete();

        return response()->json(['mensagem' => 'Até logo!']);
    }
}
