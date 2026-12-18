<?php

namespace App\Services\Sga;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Cliente HTTP da API v2 do SGA Hinova.
 *
 * Fluxo de autenticação: o token da associação (SGA_TOKEN) é enviado como Bearer em
 * /usuario/autenticar junto com usuário e senha; a resposta traz o token_usuario, que
 * não expira e é guardado em cache. As demais chamadas usam o token_usuario.
 */
class SgaClient implements SgaGateway
{
    private const CACHE_KEY = 'sga.token_usuario';

    public function buscarAssociadoPorCpf(string $documento): ?array
    {
        return $this->getOrNull("associado/buscar/{$documento}/cpf");
    }

    public function buscarVeiculo(string $placa): ?array
    {
        // A API devolve uma lista com um item.
        return $this->primeiro($this->getOrNull('veiculo/buscar/' . rawurlencode($placa)));
    }

    public function produtosDoVeiculo(string $placa): array
    {
        $resp = $this->getOrNull('produto-vinculado-veiculo/listar/' . rawurlencode($placa)) ?? [];

        return $resp['produtos'] ?? [];
    }

    public function situacaoFinanceiraVeiculo(string $placa): ?array
    {
        return $this->primeiro($this->getOrNull('buscar/situacao-financeira-veiculo/' . rawurlencode($placa)));
    }

    public function listarBoletos(string $documento, string $vencimentoInicial, string $vencimentoFinal): array
    {
        $resp = $this->request('post', 'listar/boleto-associado-veiculo', [
            'cpf_associado' => $documento,
            'data_vencimento_inicial' => $vencimentoInicial,
            'data_vencimento_final' => $vencimentoFinal,
        ], true);

        return $resp ?? [];
    }

    public function buscarBoleto(string $nossoNumero): ?array
    {
        return $this->getOrNull('buscar/boleto/' . rawurlencode($nossoNumero));
    }

    public function eventosDoVeiculo(string $placa): array
    {
        $resp = $this->getOrNull('listar/evento-veiculo/' . rawurlencode($placa));

        return $resp['eventos'] ?? [];
    }

    public function historicoAtendimento(string $documento): array
    {
        $resp = $this->getOrNull("buscar/historico-atendimento-associado/{$documento}");

        return $resp['historico_atendimento'] ?? [];
    }

    public function cadastrarAtendimento(array $dados): ?string
    {
        $resp = $this->request('post', 'cadastrar/historico-atendimento-associado', $dados);

        return isset($resp['codigo_historico_atendimento']) ? (string) $resp['codigo_historico_atendimento'] : null;
    }

    public function cadastrarIndicacao(array $dados): bool
    {
        return $this->request('post', 'indicacao-externa/cadastrar', $dados) !== null;
    }

    // ------------------------------------------------------------------

    private function primeiro(?array $resp): ?array
    {
        if ($resp === null) {
            return null;
        }

        return array_key_exists(0, $resp) ? ($resp[0] ?: null) : $resp;
    }

    private function getOrNull(string $path): ?array
    {
        return $this->request('get', $path, [], true);
    }

    /**
     * @param bool $nullOnNotFound devolve null em vez de lançar exceção quando o SGA
     *                             responde que o registro não existe.
     */
    private function request(string $method, string $path, array $body = [], bool $nullOnNotFound = false, bool $retry = true): ?array
    {
        $resp = Http::withToken($this->tokenUsuario())
            ->acceptJson()
            ->timeout((int) config('sga.timeout'))
            ->{$method}(rtrim(config('sga.base_url'), '/') . '/' . ltrim($path, '/'), $body);

        if ($resp->status() === 401 && $retry) {
            Cache::forget(self::CACHE_KEY);

            return $this->request($method, $path, $body, $nullOnNotFound, false);
        }

        $json = $resp->json();

        if ($resp->successful() && is_array($json) && !isset($json['error'])) {
            return $json;
        }

        // O SGA costuma responder HTTP 200 com {"error": [...]} quando não encontra registros.
        if ($nullOnNotFound && in_array($resp->status(), [200, 204, 404, 406], true)) {
            return null;
        }

        throw new SgaException('SGA respondeu ' . $resp->status() . ' em ' . $path);
    }

    private function tokenUsuario(): string
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            if (!config('sga.token') || !config('sga.usuario') || !config('sga.senha')) {
                throw new SgaException('Credenciais do SGA não configuradas (SGA_TOKEN, SGA_USUARIO, SGA_SENHA).');
            }

            $resp = Http::withToken(config('sga.token'))
                ->acceptJson()
                ->timeout((int) config('sga.timeout'))
                ->post(rtrim(config('sga.base_url'), '/') . '/usuario/autenticar', [
                    'usuario' => config('sga.usuario'),
                    'senha' => config('sga.senha'),
                ]);

            $token = $resp->json('token_usuario');
            if (!$token) {
                throw new SgaException('Falha ao autenticar no SGA: ' . ($resp->json('error.mensagem') ?? $resp->status()));
            }

            return $token;
        });
    }
}
