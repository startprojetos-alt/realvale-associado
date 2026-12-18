<?php

namespace App\Http\Controllers\AppAssociado;

use App\Services\Sga\AssociadoSga;
use App\Services\Sga\SgaGateway;
use Illuminate\Http\Request;

class PerfilController extends AppController
{
    public function me(Request $request, AssociadoSga $as)
    {
        $a = $this->associado($request);
        $d = $as->dados($a);

        return response()->json([
            'nome' => $d['nome'] ?? $a->nome,
            'documento' => $a->documento,
            'matricula' => $d['codigo_associado'] ?? null,
            'celular' => $d['telefone_celular'] ?? ($d['celular'] ?? null),
            'email' => $d['email'] ?? null,
            'endereco' => trim(($d['logradouro'] ?? '') . ', ' . ($d['numero'] ?? '') . ' - ' . ($d['cidade'] ?? '') . '/' . ($d['estado'] ?? ''), ' ,-/'),
            'situacao' => $d['descricao_situacao'] ?? null,
            'veiculos' => array_map([$this, 'veiculoResumo'], $d['veiculos'] ?? []),
        ]);
    }

    public function veiculo(Request $request, string $placa, AssociadoSga $as, SgaGateway $sga)
    {
        $v = $as->veiculoDoAssociado($this->associado($request), $placa);
        if (!$v) {
            return $this->erro('Veículo não encontrado.', 404);
        }
        $detalhe = $sga->buscarVeiculo($v['placa']) ?? [];
        $produtos = $sga->produtosDoVeiculo($v['placa']);

        return response()->json($this->veiculoResumo($v) + [
            'ano' => isset($detalhe['ano_modelo']) ? (string) $detalhe['ano_modelo'] : null,
            'cor' => $detalhe['descricao_cor'] ?? null,
            'coberturas' => array_values(array_filter(array_map(function ($p) {
                if (isset($p['situacao']) && strtoupper($p['situacao']) !== 'ATIVO') {
                    return null;
                }

                return $p['descricao'] ?? ($p['descricao_produto'] ?? null);
            }, $produtos))),
            'situacao_financeira' => ($sga->situacaoFinanceiraVeiculo($v['placa']) ?? [])['situacao_financeira'] ?? null,
        ]);
    }

    public function veiculoResumo(array $v): array
    {
        return [
            'placa' => $v['placa'] ?? null,
            'modelo' => $v['descricao_modelo'] ?? null,
            'valor_fipe' => isset($v['valor_fipe']) ? (float) $v['valor_fipe'] : null,
            'situacao' => $v['situacao'] ?? ($v['descricao_situacao'] ?? null),
        ];
    }
}
