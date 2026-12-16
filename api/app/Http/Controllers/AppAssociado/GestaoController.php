<?php

namespace App\Http\Controllers\AppAssociado;

use App\Http\Controllers\Controller;
use App\Models\AppAssociado\AppAssistencia;
use App\Models\AppAssociado\AppEvento;
use Illuminate\Http\Request;

/**
 * Rotas para a equipe da Realvale (painel) atualizar o que o associado acompanha no app:
 * etapa do conserto, oficina, previsão, mensagens e status da assistência.
 * Protegidas pelo login do painel (auth:api).
 */
class GestaoController extends Controller
{
    public function eventos(Request $request)
    {
        $q = AppEvento::query()->with('associado:id,nome,documento')->orderByDesc('id');
        if ($request->filled('etapa')) {
            $q->where('etapa', (int) $request->input('etapa'));
        }

        return response()->json($q->paginate(30));
    }

    public function atualizarEvento(Request $request, string $protocolo)
    {
        $e = AppEvento::where('protocolo', $protocolo)->firstOrFail();
        $request->validate([
            'etapa' => 'nullable|integer|min:0|max:' . (count(AppEvento::ETAPAS) - 1),
            'descricao_historico' => 'nullable|string|max:255',
            'oficina_nome' => 'nullable|string|max:255',
            'oficina_endereco' => 'nullable|string|max:255',
            'oficina_telefone' => 'nullable|string|max:30',
            'previsao_entrega' => 'nullable|date',
            'participacao' => 'nullable|numeric|min:0',
            'sga_codigo_evento' => 'nullable|string|max:30',
        ]);
        $e->fill($request->only(['oficina_nome', 'oficina_endereco', 'oficina_telefone', 'previsao_entrega', 'participacao', 'sga_codigo_evento']))->save();
        if ($request->filled('etapa') && (int) $request->input('etapa') !== $e->etapa) {
            $e->irParaEtapa((int) $request->input('etapa'), $request->input('descricao_historico'));
        } elseif ($request->filled('descricao_historico')) {
            $e->historicos()->create(['etapa' => $e->etapa, 'descricao' => $request->input('descricao_historico')]);
        }

        return response()->json($e->fresh(['historicos']));
    }

    public function responderEvento(Request $request, string $protocolo)
    {
        $e = AppEvento::where('protocolo', $protocolo)->firstOrFail();
        $request->validate(['texto' => 'required|string|max:2000']);
        $m = $e->mensagens()->create(['autor' => 'analista', 'user_id' => optional($request->user())->id, 'texto' => $request->input('texto')]);

        return response()->json($m, 201);
    }

    public function atualizarAssistencia(Request $request, string $protocolo)
    {
        $p = AppAssistencia::where('protocolo', $protocolo)->firstOrFail();
        $request->validate([
            'status' => 'nullable|in:' . implode(',', AppAssistencia::STATUS),
            'prestador_nome' => 'nullable|string|max:255',
            'prestador_telefone' => 'nullable|string|max:30',
            'prestador_placa' => 'nullable|string|max:10',
            'eta_minutos' => 'nullable|integer|min:0|max:1000',
        ]);
        $p->fill($request->only(['status', 'prestador_nome', 'prestador_telefone', 'prestador_placa', 'eta_minutos']))->save();

        return response()->json($p);
    }
}
