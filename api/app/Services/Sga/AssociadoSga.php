<?php

namespace App\Services\Sga;

use App\Models\AppAssociado\AppAssociado;
use Illuminate\Support\Facades\Cache;

/**
 * Dados do associado logado vindos do SGA, com cache curto, e checagens de posse
 * (o associado só vê veículos e boletos que são dele).
 */
class AssociadoSga
{
    private $sga;

    public function __construct(SgaGateway $sga)
    {
        $this->sga = $sga;
    }

    public function dados(AppAssociado $a): array
    {
        return Cache::remember("app.sga.associado.{$a->documento}", now()->addMinutes(5), function () use ($a) {
            $d = $this->sga->buscarAssociadoPorCpf($a->documento);
            if (!$d) {
                throw new SgaException('Associado não encontrado no SGA.');
            }

            return $d;
        });
    }

    public function veiculos(AppAssociado $a): array
    {
        return $this->dados($a)['veiculos'] ?? [];
    }

    public static function normalizarPlaca(string $placa): string
    {
        return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $placa));
    }

    /** Devolve o veículo do associado com essa placa, ou null se não for dele. */
    public function veiculoDoAssociado(AppAssociado $a, string $placa): ?array
    {
        $alvo = self::normalizarPlaca($placa);
        foreach ($this->veiculos($a) as $v) {
            if (self::normalizarPlaca($v['placa'] ?? '') === $alvo) {
                return $v;
            }
        }

        return null;
    }

    public function esquecer(AppAssociado $a): void
    {
        Cache::forget("app.sga.associado.{$a->documento}");
    }
}
