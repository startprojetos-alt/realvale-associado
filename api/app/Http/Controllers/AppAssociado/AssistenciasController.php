<?php

namespace App\Http\Controllers\AppAssociado;

use App\Models\AppAssociado\AppAssistencia;
use App\Services\Sga\AssociadoSga;
use App\Services\Sga\SgaException;
use App\Services\Sga\SgaGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Pedidos de assistência 24h. O pedido fica registrado aqui e também como atendimento no SGA
 * (tipo "assistência", se configurado). O acionamento do prestador e a atualização de status
 * (a_caminho, no_local, concluido) dependem da central de assistência usada pela Realvale.
 */
class AssistenciasController extends AppController
{
    public function index(Request $request)
    {
        return response()->json([
            'assistencias' => $this->associado($request)->assistencias()->orderByDesc('id')->get()->map([$this, 'formatar'])->all(),
            'servicos' => AppAssistencia::SERVICOS,
        ]);
    }

    public function store(Request $request, AssociadoSga $as, SgaGateway $sga)
    {
        $a = $this->associado($request);
        $request->validate([
            'placa' => 'required|string',
            'servico' => 'required|in:' . implode(',', AppAssistencia::SERVICOS),
            'endereco' => 'nullable|string|max:255',
            'latitude' => 'nullable|string|max:30',
            'longitude' => 'nullable|string|max:30',
            'referencia' => 'nullable|string|max:255',
            'destino' => 'nullable|string|max:255',
        ]);
        $v = $as->veiculoDoAssociado($a, $request->input('placa'));
        if (!$v) {
            return $this->erro('Veículo não encontrado.', 404);
        }

        $pedido = $a->assistencias()->create($request->only(['servico', 'endereco', 'latitude', 'longitude', 'referencia', 'destino']) + [
            'protocolo' => AppAssistencia::novoProtocolo(),
            'placa' => $v['placa'],
            'status' => 'recebido',
        ]);

        try {
            $codigo = $sga->cadastrarAtendimento(array_filter([
                'cpf' => $a->documento,
                'codigo_associado' => $a->sga_codigo_associado,
                'placa' => $v['placa'],
                'titulo' => 'Assistência 24h - ' . $pedido->servico . ' (' . $pedido->protocolo . ')',
                'descricao' => trim(($pedido->endereco ?? '') . ' ' . ($pedido->referencia ? 'Ref.: ' . $pedido->referencia : '') . ' ' . ($pedido->destino ? 'Destino: ' . $pedido->destino : '')),
                'codigo_tipo_atendimento' => config('sga.atendimento.tipo_assistencia'),
                'codigo_status_atendimento' => config('sga.atendimento.status_aberto'),
                'codigo_departamento' => config('sga.atendimento.departamento_padrao'),
            ]));
            $pedido->update(['sga_codigo_atendimento' => $codigo]);
        } catch (SgaException $e) {
            Log::warning('AppAssociado assistência SGA: ' . $e->getMessage());
        }

        return response()->json($this->formatar($pedido->fresh()), 201);
    }

    public function show(Request $request, string $protocolo)
    {
        $p = $this->associado($request)->assistencias()->where('protocolo', $protocolo)->first();

        return $p ? response()->json($this->formatar($p)) : $this->erro('Pedido não encontrado.', 404);
    }

    public function cancelar(Request $request, string $protocolo)
    {
        $p = $this->associado($request)->assistencias()->where('protocolo', $protocolo)->first();
        if (!$p) {
            return $this->erro('Pedido não encontrado.', 404);
        }
        if (!in_array($p->status, ['recebido', 'a_caminho'], true)) {
            return $this->erro('Este pedido não pode mais ser cancelado.');
        }
        $p->update(['status' => 'cancelado']);

        return response()->json($this->formatar($p));
    }

    public function avaliar(Request $request, string $protocolo)
    {
        $p = $this->associado($request)->assistencias()->where('protocolo', $protocolo)->first();
        if (!$p) {
            return $this->erro('Pedido não encontrado.', 404);
        }
        $request->validate(['nota' => 'required|integer|min:1|max:5']);
        if ($p->status !== 'concluido') {
            return $this->erro('A avaliação fica disponível após a conclusão.');
        }
        $p->update(['avaliacao' => (int) $request->input('nota')]);

        return response()->json($this->formatar($p));
    }

    public function formatar(AppAssistencia $p): array
    {
        return [
            'protocolo' => $p->protocolo,
            'placa' => $p->placa,
            'servico' => $p->servico,
            'status' => $p->status,
            'endereco' => $p->endereco,
            'referencia' => $p->referencia,
            'destino' => $p->destino,
            'prestador' => $p->prestador_nome ? [
                'nome' => $p->prestador_nome, 'telefone' => $p->prestador_telefone, 'placa' => $p->prestador_placa,
            ] : null,
            'eta_minutos' => $p->eta_minutos,
            'avaliacao' => $p->avaliacao,
            'criado_em' => $p->created_at->toIso8601String(),
        ];
    }
}
