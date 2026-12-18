<?php

namespace App\Http\Controllers\AppAssociado;

use App\Models\AppAssociado\AppEvento;
use App\Services\Sga\AssociadoSga;
use App\Services\Sga\SgaException;
use App\Services\Sga\SgaGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Eventos (sinistros): comunicação pelo app com fotos/áudio/B.O., andamento do conserto
 * em etapas e mensagens com o analista. O SGA não tem endpoint para isso; os eventos que
 * já existem no SGA aparecem na lista só com protocolo.
 */
class EventosController extends AppController
{
    public function index(Request $request, AssociadoSga $as, SgaGateway $sga)
    {
        $a = $this->associado($request);
        $locais = $a->eventos()->orderByDesc('created_at')->get()->map(function ($e) {
            return $this->resumo($e);
        })->all();

        // Eventos registrados direto no SGA (sem detalhes de andamento na API).
        $sgaEventos = [];
        $conhecidos = $a->eventos()->whereNotNull('sga_codigo_evento')->pluck('sga_codigo_evento')->all();
        try {
            foreach ($as->veiculos($a) as $v) {
                foreach ($sga->eventosDoVeiculo($v['placa']) as $ev) {
                    if (in_array((string) $ev['codigo_evento'], $conhecidos, true)) {
                        continue;
                    }
                    $sgaEventos[] = ['protocolo' => $ev['protocolo'] ?? null, 'placa' => $v['placa'], 'origem' => 'sga'];
                }
            }
        } catch (SgaException $e) {
            Log::warning('AppAssociado eventos SGA: ' . $e->getMessage());
        }

        return response()->json(['eventos' => $locais, 'eventos_sga' => $sgaEventos, 'etapas' => AppEvento::ETAPAS]);
    }

    public function store(Request $request, AssociadoSga $as)
    {
        $a = $this->associado($request);
        $request->validate([
            'placa' => 'required|string',
            'tipo' => 'required|in:' . implode(',', AppEvento::TIPOS),
            'descricao' => 'nullable|string|max:5000',
            'data_ocorrencia' => 'nullable|date',
            'local' => 'nullable|string|max:255',
            'latitude' => 'nullable|string|max:30',
            'longitude' => 'nullable|string|max:30',
            'terceiro_placa' => 'nullable|string|max:10',
            'terceiro_telefone' => 'nullable|string|max:30',
            'fotos' => 'required|array|min:3|max:12',
            'fotos.*' => 'file|image|max:10240',
            'rotulos' => 'nullable|array',
            'audio' => 'nullable|file|max:20480',
            'bo' => 'nullable|file|max:10240',
        ]);

        $v = $as->veiculoDoAssociado($a, $request->input('placa'));
        if (!$v) {
            return $this->erro('Veículo não encontrado.', 404);
        }

        $evento = DB::transaction(function () use ($request, $a, $v) {
            $terceiro = $request->filled('terceiro_placa') || $request->filled('terceiro_telefone')
                ? ['placa' => $request->input('terceiro_placa'), 'telefone' => $request->input('terceiro_telefone')]
                : null;

            $e = $a->eventos()->create([
                'protocolo' => AppEvento::novoProtocolo(),
                'placa' => $v['placa'],
                'tipo' => $request->input('tipo'),
                'descricao' => $request->input('descricao'),
                'data_ocorrencia' => $request->input('data_ocorrencia'),
                'local' => $request->input('local'),
                'latitude' => $request->input('latitude'),
                'longitude' => $request->input('longitude'),
                'terceiro' => $terceiro,
                'etapa' => 0,
            ]);
            $e->historicos()->create(['etapa' => 0, 'descricao' => 'Evento comunicado pelo app']);

            $rotulos = $request->input('rotulos', []);
            foreach ($request->file('fotos') as $i => $foto) {
                $e->arquivos()->create(['tipo' => 'foto', 'rotulo' => $rotulos[$i] ?? null, 'path' => $foto->store("app-eventos/{$e->id}")]);
            }
            foreach (['audio', 'bo'] as $campo) {
                if ($request->hasFile($campo)) {
                    $e->arquivos()->create(['tipo' => $campo, 'path' => $request->file($campo)->store("app-eventos/{$e->id}")]);
                }
            }
            $e->mensagens()->create(['autor' => 'analista', 'texto' => 'Olá! Recebemos seu evento e um analista vai acompanhar o seu caso. Qualquer dúvida, fale com a gente por aqui.']);

            return $e;
        });

        return response()->json($this->detalhe($evento->fresh()), 201);
    }

    public function show(Request $request, string $protocolo)
    {
        $e = $this->buscar($request, $protocolo);

        return $e ? response()->json($this->detalhe($e)) : $this->erro('Evento não encontrado.', 404);
    }

    public function mensagem(Request $request, string $protocolo)
    {
        $e = $this->buscar($request, $protocolo);
        if (!$e) {
            return $this->erro('Evento não encontrado.', 404);
        }
        $request->validate(['texto' => 'required|string|max:2000']);
        $m = $e->mensagens()->create(['autor' => 'associado', 'texto' => $request->input('texto')]);

        return response()->json($this->msg($m), 201);
    }

    public function confirmarRetirada(Request $request, string $protocolo)
    {
        $e = $this->buscar($request, $protocolo);
        if (!$e) {
            return $this->erro('Evento não encontrado.', 404);
        }
        if ($e->etapa !== AppEvento::ETAPA_PRONTO) {
            return $this->erro('O veículo ainda não está pronto para retirada.');
        }
        $e->irParaEtapa(AppEvento::ETAPA_ENTREGUE, 'Veículo entregue ao associado');

        return response()->json($this->detalhe($e->fresh()));
    }

    public function avaliar(Request $request, string $protocolo)
    {
        $e = $this->buscar($request, $protocolo);
        if (!$e) {
            return $this->erro('Evento não encontrado.', 404);
        }
        $request->validate(['nota' => 'required|integer|min:1|max:5']);
        if ($e->etapa !== AppEvento::ETAPA_ENTREGUE) {
            return $this->erro('A avaliação fica disponível após a entrega.');
        }
        $e->update(['avaliacao' => (int) $request->input('nota')]);

        return response()->json($this->detalhe($e->fresh()));
    }

    // ------------------------------------------------------------------

    private function buscar(Request $request, string $protocolo): ?AppEvento
    {
        return $this->associado($request)->eventos()->where('protocolo', $protocolo)->first();
    }

    private function resumo(AppEvento $e): array
    {
        return [
            'protocolo' => $e->protocolo,
            'placa' => $e->placa,
            'tipo' => $e->tipo,
            'etapa' => $e->etapa,
            'etapa_nome' => AppEvento::ETAPAS[$e->etapa][0],
            'aberto_em' => $e->created_at->toIso8601String(),
            'previsao_entrega' => optional($e->previsao_entrega)->toDateString(),
            'oficina' => $e->oficina_nome,
            'origem' => 'app',
        ];
    }

    private function detalhe(AppEvento $e): array
    {
        return $this->resumo($e) + [
            'descricao' => $e->descricao,
            'data_ocorrencia' => optional($e->data_ocorrencia)->toIso8601String(),
            'local' => $e->local,
            'terceiro' => $e->terceiro,
            'oficina_endereco' => $e->oficina_endereco,
            'oficina_telefone' => $e->oficina_telefone,
            'participacao' => $e->participacao,
            'avaliacao' => $e->avaliacao,
            'historico' => $e->historicos()->orderBy('id')->get()->map(function ($h) {
                return ['etapa' => $h->etapa, 'descricao' => $h->descricao, 'em' => $h->created_at->toIso8601String()];
            })->all(),
            'mensagens' => $e->mensagens()->orderBy('id')->get()->map(function ($m) {
                return $this->msg($m);
            })->all(),
            'arquivos' => $e->arquivos()->orderBy('id')->get()->map(function ($f) {
                return ['tipo' => $f->tipo, 'rotulo' => $f->rotulo, 'url' => Storage::url($f->path)];
            })->all(),
            'etapas' => AppEvento::ETAPAS,
        ];
    }

    private function msg($m): array
    {
        return ['autor' => $m->autor, 'texto' => $m->texto, 'em' => $m->created_at->toIso8601String()];
    }
}
