export type Veiculo = { placa: string; modelo: string | null; valor_fipe: number | null; situacao: string | null };
export type VeiculoDetalhe = Veiculo & { ano: string | null; cor: string | null; coberturas: string[] };
export type Perfil = {
  nome: string; documento: string; matricula: string | null; celular: string | null; email: string | null;
  endereco: string; situacao: string | null; veiculos: Veiculo[];
};
export type Boleto = {
  nosso_numero: string; referencia: string | null; tipo: string | null; vencimento: string | null; valor: number | null;
  status: 'aberto' | 'pago'; pago_em: string | null; linha_digitavel: string | null; pdf_url: string | null;
  pix_copia_cola: string | null; placas: string[];
};
export type Etapa = [string, string];
export type EventoResumo = {
  protocolo: string; placa: string; tipo: string; etapa: number; etapa_nome: string; aberto_em: string;
  previsao_entrega: string | null; oficina: string | null; origem: 'app';
};
export type Mensagem = { autor: 'associado' | 'analista'; texto: string; em: string };
export type Evento = EventoResumo & {
  descricao: string | null; local: string | null; oficina_endereco: string | null; oficina_telefone: string | null;
  participacao: number | null; avaliacao: number | null;
  historico: { etapa: number | null; descricao: string; em: string }[];
  mensagens: Mensagem[]; arquivos: { tipo: string; rotulo: string | null; url: string }[]; etapas: Etapa[];
};
export type Assistencia = {
  protocolo: string; placa: string; servico: string;
  status: 'recebido' | 'a_caminho' | 'no_local' | 'concluido' | 'cancelado';
  endereco: string | null; referencia: string | null; destino: string | null;
  prestador: { nome: string; telefone: string | null; placa: string | null } | null;
  eta_minutos: number | null; avaliacao: number | null; criado_em: string;
};
export type Chamado = {
  codigo: string; titulo: string; descricao: string; status: string | null; tipo: string | null;
  departamento: string | null; data: string;
};
