import { router } from 'expo-router';
import { Text, View } from 'react-native';
import { Botao, Card, Carregando, Erro, Linha, Pill, Progresso, Suave, Tela, Titulo } from '../../components/ui';
import { data, dataHora } from '../../lib/format';
import type { Assistencia, EventoResumo } from '../../lib/types';
import { useApi } from '../../lib/useApi';

const STATUS: Record<string, string> = { recebido: 'Recebido', a_caminho: 'A caminho', no_local: 'No local', concluido: 'Concluído', cancelado: 'Cancelado' };

export default function Eventos() {
  const ev = useApi<{ eventos: EventoResumo[]; eventos_sga: { protocolo: string; placa: string }[] }>('eventos');
  const as = useApi<{ assistencias: Assistencia[] }>('assistencias');

  return (
    <Tela onRefresh={() => { ev.recarregar(); as.recarregar(); }}>
      <Botao titulo="+ Comunicar novo evento" onPress={() => router.push('/evento/novo')} style={{ marginTop: 0, marginBottom: 14 }} />
      {ev.carregando ? <Carregando /> : ev.erro ? <Erro texto={ev.erro} tentar={ev.recarregar} /> : null}
      {ev.dados?.eventos.map((e) => (
        <Card key={e.protocolo} onPress={() => router.push(`/evento/${e.protocolo}`)}>
          <View style={{ flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center' }}>
            <Text style={{ fontWeight: '700', fontSize: 15 }}>{e.tipo} · {e.placa}</Text>
            <Pill texto={e.etapa_nome} tipo={e.etapa === 7 ? 'ok' : 'laranja'} />
          </View>
          <Suave>Evento {e.protocolo} · aberto em {data(e.aberto_em)}</Suave>
          {e.etapa < 7 ? (
            <>
              <Progresso fracao={(e.etapa + 1) / 8} />
              <Suave>{e.previsao_entrega ? `Previsão de entrega: ${data(e.previsao_entrega)}` : 'Previsão definida após a vistoria'}</Suave>
            </>
          ) : null}
        </Card>
      ))}
      {ev.dados?.eventos_sga.length ? (
        <Card>
          <Titulo>Eventos anteriores</Titulo>
          {ev.dados.eventos_sga.map((e) => <Linha key={e.protocolo} icone="📁" titulo={`Protocolo ${e.protocolo}`} sub={e.placa} />)}
          <Suave style={{ marginTop: 8 }}>Para detalhes desses eventos, fale com o atendimento.</Suave>
        </Card>
      ) : null}
      {as.dados?.assistencias.length ? (
        <Card>
          <Titulo>Assistências</Titulo>
          {as.dados.assistencias.map((a) => (
            <Linha key={a.protocolo} icone="🛻" titulo={a.servico} sub={`${a.protocolo} · ${dataHora(a.criado_em)}`}
              direita={<Pill texto={STATUS[a.status]} tipo={a.status === 'concluido' ? 'ok' : a.status === 'cancelado' ? 'erro' : 'laranja'} />}
              onPress={() => router.push(`/assistencia/${a.protocolo}`)} />
          ))}
        </Card>
      ) : null}
      {ev.dados && !ev.dados.eventos.length && !ev.dados.eventos_sga.length ? <Suave style={{ textAlign: 'center' }}>Nenhum evento por aqui.</Suave> : null}
    </Tela>
  );
}
