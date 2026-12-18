/**
 * API fictícia usada no MODO DEMONSTRAÇÃO (sem EXPO_PUBLIC_API_URL).
 * Imita as rotas /api/app/* da realvale-api para testar o app sem servidor.
 */
import type { Corpo } from './api';

const hoje = () => new Date();
const dias = (n: number) => {
  const d = hoje();
  d.setDate(d.getDate() + n);
  return d.toISOString();
};
const ETAPAS: [string, string][] = [
  ['Evento comunicado', 'Recebemos sua comunicação'],
  ['Em análise', 'Conferência de documentos e fotos'],
  ['Vistoria', 'Avaliação dos danos'],
  ['Orçamento aprovado', 'Reparo autorizado pela Realvale'],
  ['Aguardando peças', 'Peças solicitadas aos fornecedores'],
  ['Em reparo', 'Funilaria, mecânica e pintura'],
  ['Pronto para retirada', 'Veículo liberado na oficina'],
  ['Entregue', 'Retirado pelo associado'],
];

type Conta = { senha: string | null };
const contas: Record<string, Conta> = {};
const sessoes: Record<string, string> = {};
let doc = '';

const veiculos = [
  { placa: 'RVL-2B45', modelo: 'FIAT ARGO DRIVE 1.3', valor_fipe: 68900, situacao: 'ATIVO' },
  { placa: 'QWE-7J21', modelo: 'HONDA CG 160 FAN', valor_fipe: 16400, situacao: 'ATIVO' },
];
const boletos = [
  { nosso_numero: '900101', referencia: '12/2026', tipo: 'MENSALIDADE', vencimento: dias(6).slice(0, 10), valor: 189.9, status: 'aberto', pago_em: null,
    linha_digitavel: '34191.79001 01043.510047 91020.150008 1 10250000018990', pdf_url: 'https://example.com/boleto-teste.pdf', pix_copia_cola: null, placas: ['RVL-2B45'] },
  { nosso_numero: '900103', referencia: '11/2026', tipo: 'MENSALIDADE', vencimento: dias(-24).slice(0, 10), valor: 189.9, status: 'pago', pago_em: dias(-26).slice(0, 10), linha_digitavel: null, pdf_url: null, pix_copia_cola: null, placas: ['RVL-2B45'] },
  { nosso_numero: '900104', referencia: '10/2026', tipo: 'MENSALIDADE', vencimento: dias(-54).slice(0, 10), valor: 189.9, status: 'pago', pago_em: dias(-55).slice(0, 10), linha_digitavel: null, pdf_url: null, pix_copia_cola: null, placas: ['RVL-2B45'] },
];
const eventos: any[] = [
  {
    protocolo: '2026-0187', placa: 'RVL-2B45', tipo: 'Colisão', etapa: 5, aberto_em: dias(-11), previsao_entrega: dias(4).slice(0, 10),
    oficina: 'Auto Center Vale Ltda.', oficina_endereco: 'Av. Independência, 1200 · Taubaté', oficina_telefone: '(12) 3621-0000',
    descricao: 'Colisão traseira em semáforo.', local: null, participacao: 1450, avaliacao: null, arquivos: [],
    historico: [
      { etapa: 0, descricao: 'Evento comunicado pelo app', em: dias(-11) }, { etapa: 1, descricao: 'Em análise', em: dias(-10) },
      { etapa: 2, descricao: 'Vistoria realizada na oficina', em: dias(-9) }, { etapa: 3, descricao: 'Orçamento aprovado', em: dias(-7) },
      { etapa: 4, descricao: 'Peças solicitadas', em: dias(-6) }, { etapa: 5, descricao: 'Peças recebidas. Veículo em funilaria', em: dias(-2) },
    ],
    mensagens: [{ autor: 'analista', texto: 'Olá! Seu veículo já está em funilaria. Previsão de entrega mantida.', em: dias(-2) }],
  },
];
const assistencias: any[] = [];
const chamados: any[] = [
  { codigo: '55120', titulo: 'Boleto com valor diferente', descricao: 'O boleto de outubro veio com valor maior.', status: 'FINALIZADO', tipo: 'FINANCEIRO', departamento: 'FINANCEIRO', data: dias(-15).slice(0, 10) + ' 10:12:00' },
];

const ok = (json: unknown, status = 200) => ({ status, json });
const erro = (mensagem: string, status = 422, codigo?: string) => ({ status, json: { mensagem, codigo } });
const espera = () => new Promise((r) => setTimeout(r, 350));
const resumo = (e: any) => ({ ...e, etapa_nome: ETAPAS[e.etapa][0], origem: 'app', etapas: ETAPAS });
const get = (c: Corpo, k: string): any => (c instanceof FormData ? (c as any).get?.(k) : (c as any)?.[k]);

// Assistência avança sozinha na demonstração.
const avancarAssistencias = () => {
  const agora = Date.now();
  for (const a of assistencias) {
    if (a.status === 'cancelado' || a.status === 'concluido') continue;
    const s = (agora - new Date(a.criado_em).getTime()) / 1000;
    if (s > 35) a.status = 'concluido';
    else if (s > 20) { a.status = 'no_local'; a.eta_minutos = 0; }
    else if (s > 5) {
      a.status = 'a_caminho';
      a.eta_minutos = Math.max(3, Math.round(28 - s));
      a.prestador = { nome: 'Reboques Paraíba · João P.', telefone: '(12) 98888-0000', placa: 'FJK-8C21' };
    }
  }
};

export async function mockFetch(caminho: string, metodo: string, corpo: Corpo, token: string | null) {
  await espera();
  const [rota, id, acao] = caminho.split('/');

  if (rota === 'login') {
    const d = String(get(corpo, 'documento') || '').replace(/\D/g, '');
    const s = String(get(corpo, 'senha') || '');
    if (d.length !== 11 && d.length !== 14) return erro('Informe CPF (11 dígitos) ou CNPJ (14 dígitos) e a senha.');
    const c = contas[d];
    if (c?.senha ? s !== c.senha : s.trim().toUpperCase() !== 'RV' + d) return erro('CPF/CNPJ ou senha incorretos.', 401);
    contas[d] = c || { senha: null };
    const t = Math.random().toString(36).slice(2);
    sessoes[t] = d;
    doc = d;
    return ok({ token: t, trocar_senha: !contas[d].senha, associado: { nome: 'MARIANA SOUZA (DEMO)', documento: d } });
  }

  if (!token || !sessoes[token]) return erro('Sessão expirada. Entre novamente.', 401);
  doc = sessoes[token];

  if (rota === 'senha') {
    const n = String(get(corpo, 'nova_senha') || '');
    if (n.length < 6 || !/\d/.test(n) || !/[a-z]/i.test(n)) return erro('Use pelo menos 6 caracteres, com letras e números.');
    if (n.toUpperCase() === 'RV' + doc) return erro('A nova senha não pode ser igual à senha inicial.');
    contas[doc].senha = n;
    return ok({ mensagem: 'Senha alterada.' });
  }
  if (rota === 'logout') { delete sessoes[token]; return ok({}); }
  if (!contas[doc]?.senha) return erro('Troque a senha inicial para continuar.', 403, 'TROCAR_SENHA');

  switch (rota) {
    case 'me':
      return ok({ nome: 'MARIANA SOUZA (DEMO)', documento: doc, matricula: '4821', celular: '(12)99876-5432', email: 'associado.teste@example.com',
        endereco: 'Av. Dom Pedro I, 3450 - Taubaté/SP', situacao: 'ATIVO', veiculos });
    case 'veiculos': {
      const v = veiculos.find((x) => x.placa.replace('-', '') === id.replace(/[^A-Z0-9]/gi, '').toUpperCase());
      return v ? ok({ ...v, ano: '2021', cor: 'PRATA', coberturas: ['COLISÃO', 'ROUBO E FURTO', 'INCÊNDIO', 'VIDROS', 'ASSISTÊNCIA 24H - 400 KM', 'TERCEIROS R$ 50.000'] }) : erro('Veículo não encontrado.', 404);
    }
    case 'boletos':
      if (id) { const b = boletos.find((x) => x.nosso_numero === id); return b ? ok(b) : erro('Boleto não encontrado.', 404); }
      return ok({ boletos });
    case 'eventos': {
      if (!id && metodo === 'GET') return ok({ eventos: eventos.map(resumo), eventos_sga: [{ protocolo: '2025-0932', placa: 'RVL-2B45', origem: 'sga' }], etapas: ETAPAS });
      if (!id && metodo === 'POST') {
        const e = {
          protocolo: `2026-0${200 + eventos.length}`, placa: get(corpo, 'placa'), tipo: get(corpo, 'tipo'), etapa: 0, aberto_em: dias(0),
          previsao_entrega: null, oficina: null, oficina_endereco: null, oficina_telefone: null, descricao: get(corpo, 'descricao') || null,
          local: get(corpo, 'local') || null, participacao: null, avaliacao: null, arquivos: [],
          historico: [{ etapa: 0, descricao: 'Evento comunicado pelo app', em: dias(0) }],
          mensagens: [{ autor: 'analista', texto: 'Olá! Recebemos seu evento e um analista vai acompanhar o seu caso.', em: dias(0) }],
        };
        eventos.unshift(e);
        return ok(resumo(e), 201);
      }
      const e = eventos.find((x) => x.protocolo === id);
      if (!e) return erro('Evento não encontrado.', 404);
      if (acao === 'mensagens') {
        e.mensagens.push({ autor: 'associado', texto: get(corpo, 'texto'), em: dias(0) });
        setTimeout(() => e.mensagens.push({ autor: 'analista', texto: 'Recebido! Vou verificar e te retorno em breve.', em: dias(0) }), 2000);
        return ok({}, 201);
      }
      if (acao === 'retirada') {
        if (e.etapa !== 6) return erro('O veículo ainda não está pronto para retirada.');
        e.etapa = 7; e.historico.push({ etapa: 7, descricao: 'Veículo entregue ao associado', em: dias(0) });
      }
      if (acao === 'avaliacao') e.avaliacao = Number(get(corpo, 'nota'));
      if (acao === 'simular') { if (e.etapa < 7) { e.etapa++; e.historico.push({ etapa: e.etapa, descricao: ETAPAS[e.etapa][0], em: dias(0) }); if (e.etapa >= 3 && !e.oficina) { e.oficina = 'Auto Center Vale Ltda.'; e.previsao_entrega = dias(10).slice(0, 10); } } }
      return ok(resumo(e));
    }
    case 'assistencias': {
      avancarAssistencias();
      if (!id && metodo === 'GET') return ok({ assistencias, servicos: [] });
      if (!id) {
        const a = { protocolo: 'AS-' + Math.floor(10000 + Math.random() * 89999), placa: get(corpo, 'placa'), servico: get(corpo, 'servico'), status: 'recebido',
          endereco: get(corpo, 'endereco') || null, referencia: get(corpo, 'referencia') || null, destino: get(corpo, 'destino') || null,
          prestador: null, eta_minutos: null, avaliacao: null, criado_em: dias(0) };
        assistencias.unshift(a);
        return ok(a, 201);
      }
      const a = assistencias.find((x) => x.protocolo === id);
      if (!a) return erro('Pedido não encontrado.', 404);
      if (acao === 'cancelar') a.status = 'cancelado';
      if (acao === 'avaliacao') a.avaliacao = Number(get(corpo, 'nota'));
      return ok(a);
    }
    case 'chamados':
      if (metodo === 'POST') {
        const c = { codigo: String(56000 + chamados.length), titulo: `[App] ${get(corpo, 'categoria')}: ${get(corpo, 'assunto')}`, descricao: get(corpo, 'mensagem'),
          status: 'ABERTO', tipo: 'RECLAMAÇÃO', departamento: 'ATENDIMENTO', data: dias(0).slice(0, 19).replace('T', ' ') };
        chamados.unshift(c);
        return ok({ codigo: c.codigo }, 201);
      }
      return ok({ chamados, categorias: ['Reclamação', 'Financeiro', 'Evento / oficina', 'Elogio', 'Sugestão', 'Outros'] });
    case 'indicacoes':
      return ok({ mensagem: 'Indicação enviada. Obrigado!' }, 201);
  }
  return erro('Rota não encontrada.', 404);
}
