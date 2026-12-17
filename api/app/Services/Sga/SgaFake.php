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
            'telefone_celular' => '(12)99876-5432',
            'email' => 'associado.teste@example.com',
            'logradouro' => 'AV. DOM PEDRO I', 'numero' => '3450', 'bairro' => 'CENTRO',
            'cidade' => 'TAUBATE', 'estado' => 'SP', 'cep' => '12000-000',
            'descricao_situacao' => substr($documento, -5) === '99999' ? 'INATIVO' : 'ATIVO',
            'veiculos' => [
                ['codigo_veiculo' => 101, 'placa' => 'RVL2B45', 'chassi' => '9BD000000TESTE001', 'valor_fipe' => 68900,
                    'situacao' => 'ATIVO', 'descricao_modelo' => 'FIAT ARGO DRIVE 1.3', 'codigo_modelo' => '1'],
                ['codigo_veiculo' => 102, 'placa' => 'QWE7J21', 'chassi' => '9C2000000TESTE002', 'valor_fipe' => 16400,
                    'situacao' => 'ATIVO', 'descricao_modelo' => 'HONDA CG 160 FAN', 'codigo_modelo' => '2'],
            ],
        ];
    }

    public function buscarVeiculo(string $placa): ?array
    {
        $v = collect($this->buscarAssociadoPorCpf('12345678909')['veiculos'])->firstWhere('placa', $placa);

        return $v ? $v + ['ano_modelo' => 2021, 'marca' => 'FIAT', 'modelo' => $v['descricao_modelo'], 'cpf' => '12345678909'] : null;
    }

    public function produtosDoVeiculo(string $placa): array
    {
        return [
            ['descricao' => 'COLISÃO', 'situacao' => 'ATIVO'], ['descricao' => 'ROUBO E FURTO', 'situacao' => 'ATIVO'],
            ['descricao' => 'INCÊNDIO', 'situacao' => 'ATIVO'], ['descricao' => 'VIDROS', 'situacao' => 'ATIVO'],
            ['descricao' => 'ASSISTÊNCIA 24H - 400 KM', 'situacao' => 'ATIVO'], ['descricao' => 'TERCEIROS R$ 50.000', 'situacao' => 'ATIVO'],
            ['descricao' => 'CARRO RESERVA', 'situacao' => 'INATIVO'],
        ];
    }

    public function situacaoFinanceiraVeiculo(string $placa): ?array
    {
        return ['placa' => $placa, 'situacao_financeira' => 'ADIMPLENTE'];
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

    /** Formato de buscar/boleto (diferente da listagem). */
    public function buscarBoleto(string $nossoNumero): ?array
    {
        $b = collect($this->todosBoletos('12345678909'))->firstWhere('nosso_numero', (int) $nossoNumero);
        if (!$b) {
            return null;
        }

        return [
            'nosso_numero' => $b['nosso_numero'],
            'cpf_associado' => '123.456.789-09',
            'mes_referente' => substr($b['data_vencimento'], 5, 2) . '/' . substr($b['data_vencimento'], 0, 4),
            'data_vencimento' => $b['data_vencimento'],
            'valor_boleto' => $b['valor_boleto'],
            'data_pagamento' => $b['data_pagamento'],
            'descricao_situacao_boleto' => $b['situacao_boleto'],
            'descricao_tipo_boleto' => $b['tipo_boleto'],
            'linha_digitavel' => $b['linha_digitavel'],
            'link_boleto' => 'https://example.com/boleto-teste/' . $b['nosso_numero'] . '.pdf',
            'short_link' => null,
            'pix' => $b['pix'],
            'veiculos' => $b['veiculos'],
        ];
    }

    public function eventosDoVeiculo(string $placa): array
    {
        return $placa === 'RVL2B45' ? [['codigo_evento' => '932', 'protocolo' => '2025-0932']] : [];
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
        $b = function (string $nn, int $dias, float $valor, ?int $pagoDias, string $situacao = null) use ($documento) {
            $venc = Carbon::now()->addDays($dias)->toDateString();

            // Formato de listar/boleto-associado-veiculo.
            return [
                'nosso_numero' => (int) $nn,
                'cpf' => $documento,
                'tipo_boleto' => 'FECHAMENTO',
                'data_vencimento' => $venc,
                'data_vencimento_original' => $venc,
                'valor_boleto' => number_format($valor, 2, '.', ''),
                'data_pagamento' => $pagoDias === null ? null : Carbon::now()->addDays($pagoDias)->toDateString(),
                'valor_pagamento' => $pagoDias === null ? null : number_format($valor, 2, '.', ''),
                'situacao_boleto' => $situacao ?? ($pagoDias === null ? 'ABERTO' : 'BAIXADO'),
                'linha_digitavel' => '34191.79001 01043.510047 91020.150008 1 1025000' . str_pad((string) round($valor * 100), 7, '0', STR_PAD_LEFT),
                'pix' => ['qrcode' => null, 'copia_cola' => $pagoDias === null ? '00020126580014br.gov.bcb.pix-TESTE-' . $nn : null],
                'veiculos' => [['placa' => 'RVL2B45']],
            ];
        };

        return [
            $b('900101', 6, 189.90, null),
            $b('900103', -24, 189.90, -26),
            $b('900104', -54, 189.90, -55),
            $b('900105', -85, 184.50, -85),
            $b('900106', -10, 189.90, null, 'CANCELADO'),
        ];
    }
}
