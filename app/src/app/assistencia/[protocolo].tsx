import { router, useLocalSearchParams } from 'expo-router';
import { Linking, Pressable, Text, View } from 'react-native';
import { Botao, Card, Carregando, Erro, KV, LinhaDoTempo, Pill, Suave, Tela, Titulo } from '../../components/ui';
import { api } from '../../lib/api';
import { cores } from '../../lib/theme';
import type { Assistencia } from '../../lib/types';
import { useApi } from '../../lib/useApi';

const FASES = ['recebido', 'a_caminho', 'no_local', 'concluido'];

export default function AcompanharAssistencia() {
  const { protocolo } = useLocalSearchParams<{ protocolo: string }>();
  const { dados: a, erro, carregando, recarregar, setDados } = useApi<Assistencia>(`assistencias/${protocolo}`, 8000);
  if (carregando) return <Carregando />;
  if (erro || !a) return <Tela><Erro texto={erro || 'Erro'} tentar={recarregar} /></Tela>;

  const fase = FASES.indexOf(a.status);
  const itens = [
    { titulo: 'Pedido recebido', sub: 'Central Realvale acionando o prestador' },
    { titulo: 'Prestador a caminho', sub: a.eta_minutos ? `Chega em cerca de ${a.eta_minutos} min` : undefined },
    { titulo: 'Prestador no local', sub: 'Confira a placa antes de entregar a chave' },
    { titulo: 'Atendimento concluído' },
  ];
  const acao = async (caminho: string, corpo?: Record<string, unknown>) => {
    try { setDados(await api<Assistencia>(`assistencias/${a.protocolo}/${caminho}`, 'POST', corpo)); } catch (e) { alert((e as Error).message); }
  };

  return (
    <Tela onRefresh={recarregar}>
      <Card>
        <View style={{ flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center' }}>
          <Titulo>{a.servico}</Titulo>
          <Pill texto={a.status === 'cancelado' ? 'Cancelado' : a.status === 'concluido' ? 'Concluído' : 'Em andamento'} tipo={a.status === 'concluido' ? 'ok' : a.status === 'cancelado' ? 'erro' : 'laranja'} />
        </View>
        <Suave>Protocolo {a.protocolo} · {a.placa}</Suave>
        {a.endereco ? <Suave>📍 {a.endereco}</Suave> : null}
      </Card>
      {a.status !== 'cancelado' ? <Card><LinhaDoTempo itens={itens} atual={Math.max(0, fase)} concluido={a.status === 'concluido'} /></Card> : null}
      {a.prestador ? (
        <Card>
          <Titulo>Prestador</Titulo>
          <KV k="Nome" v={a.prestador.nome} />
          {a.prestador.placa ? <KV k="Placa do veículo" v={a.prestador.placa} /> : null}
          {a.prestador.telefone ? <Botao titulo="📞 Ligar para o prestador" tipo="secundario" onPress={() => Linking.openURL(`tel:${a.prestador!.telefone!.replace(/\D/g, '')}`)} /> : null}
        </Card>
      ) : null}
      {a.status === 'concluido' ? (
        <Card style={{ alignItems: 'center' }}>
          <Titulo>{a.avaliacao ? 'Obrigado pela avaliação!' : 'Como foi o atendimento?'}</Titulo>
          <View style={{ flexDirection: 'row', gap: 6 }}>
            {[1, 2, 3, 4, 5].map((n) => (
              <Pressable key={n} disabled={!!a.avaliacao} onPress={() => acao('avaliacao', { nota: n })}>
                <Text style={{ fontSize: 32, color: cores.laranja }}>{(a.avaliacao || 0) >= n ? '★' : '☆'}</Text>
              </Pressable>
            ))}
          </View>
        </Card>
      ) : null}
      {['recebido', 'a_caminho'].includes(a.status) ? <Botao titulo="Cancelar pedido" tipo="contorno" onPress={() => acao('cancelar')} /> : null}
      <Botao titulo="Voltar ao início" tipo="secundario" onPress={() => router.dismissTo('/')} />
    </Tela>
  );
}
