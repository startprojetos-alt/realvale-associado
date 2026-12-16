<?php

namespace App\Http\Controllers\AppAssociado;

use App\Services\Sga\SgaGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BoletosController extends AppController
{
    /**
     * Boletos dos últimos 6 meses e dos próximos 60 dias.
     * A API do SGA limita cada consulta a 90 dias, então a busca é feita em janelas.
     */
    public function index(Request $request, SgaGateway $sga)
    {
        $doc = $this->associado($request)->documento;
        $inicio = Carbon::today()->subMonths(6);
        $fim = Carbon::today()->addDays(60);

        $boletos = [];
        for ($ini = $inicio->copy(); $ini->lte($fim); $ini->addDays(90)) {
            $janelaFim = $ini->copy()->addDays(89)->min($fim);
            foreach ($sga->listarBoletos($doc, $ini->format('d/m/Y'), $janelaFim->format('d/m/Y')) as $b) {
                $boletos[$b['nosso_numero']] = $this->formatar($b);
            }
        }

        usort($boletos, function ($x, $y) {
            return strcmp($y['vencimento'], $x['vencimento']);
        });

        return response()->json(['boletos' => array_values($boletos)]);
    }

    public function show(Request $request, string $nossoNumero, SgaGateway $sga)
    {
        $b = $sga->buscarBoleto($nossoNumero);
        $doc = $this->associado($request)->documento;
        if (!$b || preg_replace('/\D/', '', $b['cpf_associado'] ?? '') !== $doc) {
            return $this->erro('Boleto não encontrado.', 404);
        }

        return response()->json($this->formatar($b));
    }

    private function formatar(array $b): array
    {
        $pago = !empty($b['data_pagamento']);

        return [
            'nosso_numero' => (string) $b['nosso_numero'],
            'referencia' => $b['mes_referente'] ?? null,
            'tipo' => $b['descricao_tipo_boleto'] ?? null,
            'vencimento' => $b['data_vencimento'] ?? null,
            'valor' => isset($b['valor_boleto']) ? (float) $b['valor_boleto'] : null,
            'status' => $pago ? 'pago' : 'aberto',
            'situacao_sga' => $b['descricao_situacao_boleto'] ?? null,
            'pago_em' => $b['data_pagamento'] ?? null,
            'linha_digitavel' => $pago ? null : ($b['linha_digitavel'] ?? null),
            'pdf_url' => $pago ? null : ($b['link_boleto'] ?? null),
            // A API do SGA não informa PIX; preencher quando o banco emissor fornecer.
            'pix_copia_cola' => null,
            'placas' => array_values(array_filter(array_map(function ($v) {
                return $v['placa'] ?? null;
            }, $b['veiculos'] ?? []))),
        ];
    }
}
