<?php

namespace App\Services\Sga;

use Illuminate\Support\Carbon;

/**
 * Dados fictícios no formato da API v2 do SGA, para desenvolvimento e testes (SGA_FAKE=true).
 * Qualquer CPF/CNPJ é aceito como associado, exceto os que terminam em "00000" (não encontrado)
 * e os que terminam em "99999" (associado inativo).
 */
class SgaFake implements SgaGateway
{
    /** @var array */
    public $atendimentosCadastrados = [];
    /** @var array */
    public $indicacoesCadastradas = [];

    public function buscarAssociadoPorCpf(string $documento): ?array
    {
        if (substr($documento, -5) === '00000') {
            return null;
        }

        return [
            'codigo_associado' => '4821',
            'nome' => 'MARIANA SOUZA (TESTE)',
            'cpf' => $documento,
            'celular' => '(12)99876-5432',
            'email' => 'associado.teste@example.com',
            'logradouro' => 'AV. DOM PEDRO I', 'numero' => '3450', 'bairro' => 'CENTRO',
            'cidade' => 'TAUBATE', 'estado' => 'SP', 'cep' => '12000-000',
            'descricao_situacao' => substr($documento, -5) === '99999' ? 'INATIVO' : 'ATIVO',
            'veiculos' => [
                ['codigo_veiculo' => 101, 'placa' => 'RVL-2B45', 'chassi' => '9BD000000TESTE001', 'valor_fipe' => 68900,
                    'descricao_situacao' => 'ATIVO', 'descricao_modelo' => 'FIAT ARGO DRIVE 1.3', 'codigo_modelo' => '1'],
                ['codigo_veiculo' => 102, 'placa' => 'QWE-7J21', 'chassi' => '9C2000000TESTE002', 'valor_fipe' => 16400,
                    'descricao_situacao' => 'ATIVO', 'descricao_modelo' => 'HONDA CG 160 FAN', 'codigo_modelo' => '2'],
            ],
        ];
    }

    public function buscarVeiculo(string $placa): ?array
    {
        $v = collect($this->buscarAssociadoPorCpf('12345678909')['veiculos'])->firstWhere('placa', $placa);

        return $v ? $v + ['ano_modelo' => '2021', 'descricao_cor' => 'PRATA', 'cpf' => '12345678909'] : null;
    }

    public function produtosDoVeiculo(string $placa): array
    {
        return [
            ['descricao_produto' => 'COLISÃO'], ['descricao_produto' => 'ROUBO E FURTO'],
            ['descricao_produto' => 'INCÊNDIO'], ['descricao_produto' => 'VIDROS'],
            ['descricao_produto' => 'ASSISTÊNCIA 24H - 400 KM'], ['descricao_produto' => 'TERCEIROS R$ 50.000'],
        ];
    }

    public function situacaoFinanceiraVeiculo(string $placa): ?array
    {
        return ['situacao' => 'ADIMPLENTE'];
    }

    public function listarBoletos(string $documento, string $vencimentoInicial, string $vencimentoFinal): array
    {
        $ini = Carbon::createFromFormat('d/m/Y', $vencimentoInicial)->startOfDay();
        $fim = Carbon::createFromFormat('d/m/Y', $vencimentoFinal)->endOfDay();

        return collect($this->todosBoletos($documento))
            ->filter(function ($b) use ($ini, $fim) {
                return Carbon::parse($b['data_vencimento'])->between($ini, $fim);
            })
            ->values()->all();
    }

    public function buscarBoleto(string $nossoNumero): ?array
    {
        return collect($this->todosBoletos('12345678909'))->firstWhere('nosso_numero', $nossoNumero);
    }

    public function eventosDoVeiculo(string $placa): array
    {
        return $placa === 'RVL-2B45' ? [['codigo_evento' => '932', 'protocolo' => '2025-0932']] : [];
    }

    public function historicoAtendimento(string $documento): array
    {
        return array_merge([[
            'codigo_atendimento' => 55120,
            'descricao_status_atendimento' => 'FINALIZADO',
            'descricao_tipo_atendimento' => 'FINANCEIRO',
            'descricao_departamento' => 'FINANCEIRO',
            'titulo' => 'Boleto com valor diferente',
            'descricao' => 'O boleto de outubro veio com valor maior.',
            'data_cadastro' => Carbon::now()->subDays(15)->toDateString(),
            'hora_cadastro' => '10:12:00',
        ]], $this->atendimentosCadastrados);
    }

    public function cadastrarAtendimento(array $dados): ?string
    {
        $codigo = (string) (56000 + count($this->atendimentosCadastrados));
        $this->atendimentosCadastrados[] = [
            'codigo_atendimento' => (int) $codigo,
            'descricao_status_atendimento' => 'ABERTO',
            'descricao_tipo_atendimento' => 'RECLAMAÇÃO',
            'descricao_departamento' => 'ATENDIMENTO',
            'titulo' => $dados['titulo'] ?? '',
            'descricao' => $dados['descricao'] ?? '',
            'data_cadastro' => Carbon::now()->toDateString(),
            'hora_cadastro' => Carbon::now()->format('H:i:s'),
        ];

        return $codigo;
    }

    public function cadastrarIndicacao(array $dados): bool
    {
        $this->indicacoesCadastradas[] = $dados;

        return true;
    }

    private function todosBoletos(string $documento): array
    {
        $b = function (string $nn, int $dias, float $valor, ?int $pagoDias, string $ref) use ($documento) {
            $venc = Carbon::now()->addDays($dias)->toDateString();

            return [
                'nosso_numero' => $nn,
                'cpf_associado' => $documento,
                'mes_referente' => $ref,
                'data_vencimento' => $venc,
                'data_vencimento_original' => $venc,
                'valor_boleto' => number_format($valor, 2, '.', ''),
                'data_pagamento' => $pagoDias === null ? null : Carbon::now()->addDays($pagoDias)->toDateString(),
                'valor_pagamento' => $pagoDias === null ? null : number_format($valor, 2, '.', ''),
                'descricao_situacao_boleto' => $pagoDias === null ? 'ABERTO' : 'BAIXADO',
                'descricao_tipo_boleto' => 'MENSALIDADE',
                'linha_digitavel' => '34191.79001 01043.510047 91020.150008 1 1025000' . str_pad((string) ($valor * 100), 7, '0', STR_PAD_LEFT),
                'link_boleto' => 'https://example.com/boleto-teste/' . $nn . '.pdf',
                'veiculos' => [['placa' => 'RVL-2B45']],
            ];
        };

        return [
            $b('900101', 6, 189.90, null, Carbon::now()->format('m/Y')),
            $b('900103', -24, 189.90, -26, Carbon::now()->subMonth()->format('m/Y')),
            $b('900104', -54, 189.90, -55, Carbon::now()->subMonths(2)->format('m/Y')),
            $b('900105', -85, 184.50, -85, Carbon::now()->subMonths(3)->format('m/Y')),
        ];
    }
}
