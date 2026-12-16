<?php

namespace App\Http\Controllers\AppAssociado;

use App\Services\Sga\AssociadoSga;
use App\Services\Sga\SgaGateway;
use Illuminate\Http\Request;

/** Indique e ganhe: registra a indicação no SGA (indicacao-externa/cadastrar). */
class IndicacoesController extends AppController
{
    public function store(Request $request, SgaGateway $sga, AssociadoSga $as)
    {
        $a = $this->associado($request);
        $request->validate([
            'nome' => 'required|string|max:120',
            'telefone' => 'required|string|max:20',
            'cpf' => 'nullable|string|max:18',
        ]);
        $tel = preg_replace('/\D/', '', $request->input('telefone'));
        if (strlen($tel) < 10) {
            return $this->erro('Informe o telefone com DDD.');
        }
        $veiculo = $as->veiculos($a)[0] ?? [];

        $sga->cadastrarIndicacao(array_filter([
            'nome' => $request->input('nome'),
            'cpf' => preg_replace('/\D/', '', (string) $request->input('cpf')) ?: null,
            'ddd_telefone' => substr($tel, 0, 2),
            'telefone' => substr($tel, 2),
            'codigo_associado_indicador' => $a->sga_codigo_associado,
            'codigo_veiculo_indicador' => $veiculo['codigo_veiculo'] ?? null,
        ]));

        return response()->json(['mensagem' => 'Indicação enviada. Obrigado!'], 201);
    }
}
