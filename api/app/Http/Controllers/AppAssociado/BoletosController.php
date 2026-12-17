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
                if ($this->cancelado($b)) {
                    continue;
                }
                $boletos[(string) $b['nosso_numero']] = $this->formatar($b);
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
        if (!$b || $this->cancelado($b) || preg_replace('/\D/', '', $b['cpf_associado'] ?? ($b['cpf'] ?? '')) !== $doc) {
            return $this->erro('Boleto não encontrado.', 404);
        }

        return response()->json($this->formatar($b));
    }

    private function cancelado(array $b): bool
    {
        $sit = strtoupper($b['situacao_boleto'] ?? ($b['descricao_situacao_boleto'] ?? ''));

        return strpos($sit, 'CANCEL') !== false || strpos($sit, 'EXCLU') !== false;
    }

    /** Aceita tanto o formato da listagem quanto o de buscar/boleto (os nomes dos campos variam). */
    private function formatar(array $b): array
    {
        $sit = strtoupper($b['situacao_boleto'] ?? ($b['descricao_situacao_boleto'] ?? ''));
        $pago = !empty($b['data_pagamento']) && $b['data_pagamento'] !== '0000-00-00' || $sit === 'BAIXADO';
        $venc = $b['data_vencimento'] ?? null;
        $ref = $b['mes_referente'] ?? ($venc ? substr($venc, 5, 2) . '/' . substr($venc, 0, 4) : null);
        $pdf = $b['link_boleto'] ?? ($b['short_link'] ?? null);

        return [
            'nosso_numero' => (string) $b['nosso_numero'],
            'referencia' => $ref,
            'tipo' => $b['tipo_boleto'] ?? ($b['descricao_tipo_boleto'] ?? null),
            'vencimento' => $venc,
            'valor' => isset($b['valor_boleto']) ? (float) $b['valor_boleto'] : null,
            'status' => $pago ? 'pago' : 'aberto',
            'situacao_sga' => $sit ?: null,
            'pago_em' => $pago ? ($b['data_pagamento'] ?? null) : null,
            'linha_digitavel' => $pago ? null : ($b['linha_digitavel'] ?? null),
            'pdf_url' => $pago ? null : $pdf,
            'pix_copia_cola' => $pago ? null : ($b['pix']['copia_cola'] ?? null),
            'placas' => array_values(array_filter(array_map(function ($v) {
                return $v['placa'] ?? null;
            }, $b['veiculos'] ?? []))),
        ];
    }
}
