<?php

namespace App\Services\Sga;

/**
 * Operações do SGA usadas pelo app do associado.
 * Os retornos seguem o formato da API v2 da Hinova (arrays associativos).
 */
interface SgaGateway
{
    /** associado/buscar/:cpf/cpf — retorna null se não encontrado. */
    public function buscarAssociadoPorCpf(string $documento): ?array;

    /** /veiculo/buscar/:placa */
    public function buscarVeiculo(string $placa): ?array;

    /** produto-vinculado-veiculo/listar/:placa */
    public function produtosDoVeiculo(string $placa): array;

    /** /buscar/situacao-financeira-veiculo/:placa */
    public function situacaoFinanceiraVeiculo(string $placa): ?array;

    /**
     * /listar/boleto-associado-veiculo — a API limita a 90 dias por consulta.
     * Datas no formato d/m/Y.
     */
    public function listarBoletos(string $documento, string $vencimentoInicial, string $vencimentoFinal): array;

    /** buscar/boleto/:nosso_numero */
    public function buscarBoleto(string $nossoNumero): ?array;

    /** listar/evento-veiculo/:placa */
    public function eventosDoVeiculo(string $placa): array;

    /** buscar/historico-atendimento-associado/:cpf */
    public function historicoAtendimento(string $documento): array;

    /** /cadastrar/historico-atendimento-associado — retorna o código do atendimento. */
    public function cadastrarAtendimento(array $dados): ?string;

    /** indicacao-externa/cadastrar */
    public function cadastrarIndicacao(array $dados): bool;
}
