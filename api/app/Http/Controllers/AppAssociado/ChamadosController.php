<?php

namespace App\Http\Controllers\AppAssociado;

use App\Services\Sga\AssociadoSga;
use App\Services\Sga\SgaGateway;
use Illuminate\Http\Request;

/** Reclamações e chamados: gravados e lidos direto no histórico de atendimento do SGA. */
class ChamadosController extends AppController
{
    public const CATEGORIAS = ['Reclamação', 'Financeiro', 'Evento / oficina', 'Elogio', 'Sugestão', 'Outros'];

    public function index(Request $request, SgaGateway $sga)
    {
        $lista = array_map(function ($h) {
            return [
                'codigo' => (string) ($h['codigo_atendimento'] ?? ''),
                'titulo' => $h['titulo'] ?? '',
                'descricao' => $h['descricao'] ?? '',
                'status' => $h['descricao_status_atendimento'] ?? null,
                'tipo' => $h['descricao_tipo_atendimento'] ?? null,
                'departamento' => $h['descricao_departamento'] ?? null,
                'data' => trim(($h['data_cadastro'] ?? '') . ' ' . ($h['hora_cadastro'] ?? '')),
            ];
        }, $sga->historicoAtendimento($this->associado($request)->documento));

        usort($lista, function ($x, $y) {
            return strcmp($y['data'], $x['data']);
        });

        return response()->json(['chamados' => $lista, 'categorias' => self::CATEGORIAS]);
    }

    public function store(Request $request, SgaGateway $sga, AssociadoSga $as)
    {
        $a = $this->associado($request);
        $request->validate([
            'categoria' => 'required|in:' . implode(',', self::CATEGORIAS),
            'assunto' => 'required|string|max:120',
            'mensagem' => 'required|string|max:4000',
            'placa' => 'nullable|string',
        ]);
        $placa = null;
        if ($request->filled('placa')) {
            $v = $as->veiculoDoAssociado($a, $request->input('placa'));
            $placa = $v['placa'] ?? null;
        }

        $codigo = $sga->cadastrarAtendimento(array_filter([
            'cpf' => $a->documento,
            'codigo_associado' => $a->sga_codigo_associado,
            'placa' => $placa,
            'titulo' => '[App] ' . $request->input('categoria') . ': ' . $request->input('assunto'),
            'descricao' => $request->input('mensagem'),
            'codigo_tipo_atendimento' => config('sga.atendimento.tipo_reclamacao'),
            'codigo_status_atendimento' => config('sga.atendimento.status_aberto'),
            'codigo_departamento' => config('sga.atendimento.departamento_padrao'),
        ]));

        return response()->json(['codigo' => $codigo, 'mensagem' => 'Chamado registrado.'], 201);
    }
}
