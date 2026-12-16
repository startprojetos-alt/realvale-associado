import { useLocalSearchParams } from 'expo-router';
import { useState } from 'react';
import { Linking, Pressable, Text, TextInput, View } from 'react-native';
import { Botao, Card, Carregando, Erro, KV, LinhaDoTempo, Pill, Progresso, Suave, Tela, Titulo } from '../../components/ui';
import { api, modoDemo } from '../../lib/api';
import { brl, data, dataHora } from '../../lib/format';
import { cores } from '../../lib/theme';
import type { Evento } from '../../lib/types';
import { useApi } from '../../lib/useApi';

type Aba = 'andamento' | 'oficina' | 'mensagens';

export default function DetalheEvento() {
  const { protocolo } = useLocalSearchParams<{ protocolo: string }>();
  const { dados: e, erro, carregando, recarregar, setDados } = useApi<Evento>(`eventos/${protocolo}`, 20000);
  const [aba, setAba] = useState<Aba>('andamento');
  const [texto, setTexto] = useState('');

  if (carregando) return <Carregando />;
  if (erro || !e) return <Tela><Erro texto={erro || 'Erro'} tentar={recarregar} /></Tela>;

  const post = async (caminho: string, corpo?: Record<string, unknown>) => {
    try { setDados(await api<Evento>(`eventos/${e.protocolo}/${caminho}`, 'POST', corpo)); } catch (x) { alert((x as Error).message); }
  };
  const enviarMsg = async () => {
    const t = texto.trim();
    if (!t) return;
    setTexto('');
    await api(`eventos/${e.protocolo}/mensagens`, 'POST', { texto: t }).catch((x) => alert((x as Error).message));
    recarregar();
    if (modoDemo) setTimeout(recarregar, 2300);
  };

  return (
    <Tela onRefresh={recarregar}>
      <Card>
        <View style={{ flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center' }}>
          <Titulo style={{ marginBottom: 0 }}>{e.tipo}</Titulo>
          <Pill texto={e.etapa_nome} tipo={e.etapa === 7 ? 'ok' : 'laranja'} />
        </View>
        <Suave>Evento {e.protocolo} · {e.placa}</Suave>
        <Progresso fracao={(e.etapa + 1) / e.etapas.length} />
        {e.descricao ? <Suave>{e.descricao}</Suave> : null}
      </Card>

      <View style={{ flexDirection: 'row', backgroundColor: '#e9e8f1', borderRadius: 12, padding: 4, marginBottom: 14 }}>
        {([['andamento', 'Andamento'], ['oficina', 'Oficina'], ['mensagens', 'Mensagens']] as [Aba, string][]).map(([k, l]) => (
          <Pressable key={k} onPress={() => setAba(k)} style={{ flex: 1, padding: 9, borderRadius: 9, backgroundColor: aba === k ? '#fff' : 'transparent' }}>
            <Text style={{ textAlign: 'center', fontWeight: '600', color: aba === k ? cores.navy : cores.suave }}>{l}</Text>
          </Pressable>
        ))}
      </View>

      {aba === 'andamento' ? (
        <>
          <Card><LinhaDoTempo itens={e.etapas.map(([t, s]) => ({ titulo: t, sub: s }))} atual={e.etapa} concluido={e.etapa === 7} /></Card>
          {e.etapa === 6 ? (
            <Card style={{ borderLeftWidth: 4, borderLeftColor: cores.ok }}>
              <Titulo>🎉 Seu carro está pronto!</Titulo>
              <Suave>Retire na oficina e confirme aqui.</Suave>
              <Botao titulo="Confirmar retirada" onPress={() => post('retirada')} />
            </Card>
          ) : null}
          {e.etapa === 7 ? (
            <Card style={{ alignItems: 'center' }}>
              <Titulo>{e.avaliacao ? 'Obrigado pela avaliação!' : 'Avalie o reparo'}</Titulo>
              <View style={{ flexDirection: 'row', gap: 6 }}>
                {[1, 2, 3, 4, 5].map((n) => (
                  <Pressable key={n} disabled={!!e.avaliacao} onPress={() => post('avaliacao', { nota: n })}>
                    <Text style={{ fontSize: 32, color: cores.laranja }}>{(e.avaliacao || 0) >= n ? '★' : '☆'}</Text>
                  </Pressable>
                ))}
              </View>
            </Card>
          ) : null}
          <Card>
            <Titulo>Histórico</Titulo>
            {[...e.historico].reverse().map((h, i) => <KV key={i} k={dataHora(h.em)} v={h.descricao} />)}
          </Card>
          {modoDemo && e.etapa < 7 ? <Botao titulo="Demonstração: avançar etapa" tipo="contorno" onPress={() => post('simular')} /> : null}
        </>
      ) : null}

      {aba === 'oficina' ? (
        <Card>
          <Titulo>{e.oficina || 'Oficina a definir'}</Titulo>
          <Suave>{e.oficina_endereco || 'Será definida após a vistoria.'}</Suave>
          {e.oficina_telefone ? <Botao titulo="📞 Ligar para a oficina" tipo="secundario" onPress={() => Linking.openURL(`tel:${e.oficina_telefone!.replace(/\D/g, '')}`)} /> : null}
          {e.oficina_endereco ? <Botao titulo="🧭 Ver rota" tipo="contorno" onPress={() => Linking.openURL(`https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(e.oficina_endereco!)}`)} /> : null}
          <View style={{ marginTop: 10 }}>
            <KV k="Previsão de entrega" v={e.previsao_entrega ? data(e.previsao_entrega) : 'A definir'} />
            <KV k="Cota de participação" v={e.participacao == null ? 'A definir' : e.participacao === 0 ? 'Isento' : brl(e.participacao)} />
          </View>
        </Card>
      ) : null}

      {aba === 'mensagens' ? (
        <>
          {e.mensagens.map((m, i) => (
            <View key={i} style={{ alignSelf: m.autor === 'associado' ? 'flex-end' : 'flex-start', maxWidth: '82%', backgroundColor: m.autor === 'associado' ? cores.navy : '#fff', borderRadius: 16, padding: 11, marginVertical: 4, borderWidth: m.autor === 'associado' ? 0 : 1, borderColor: cores.linha }}>
              <Text style={{ color: m.autor === 'associado' ? '#fff' : cores.texto }}>{m.texto}</Text>
              <Text style={{ fontSize: 10.5, marginTop: 3, color: m.autor === 'associado' ? '#cfcbea' : cores.suave }}>{m.autor === 'associado' ? 'Você' : 'Analista Realvale'} · {dataHora(m.em)}</Text>
            </View>
          ))}
          <View style={{ flexDirection: 'row', gap: 8, marginTop: 10 }}>
            <TextInput value={texto} onChangeText={setTexto} placeholder="Escreva uma mensagem" style={{ flex: 1, borderWidth: 1.5, borderColor: cores.linha, borderRadius: 12, paddingHorizontal: 14, backgroundColor: '#fff' }} onSubmitEditing={enviarMsg} />
            <Botao titulo="Enviar" onPress={enviarMsg} style={{ marginTop: 0, paddingHorizontal: 18 }} />
          </View>
        </>
      ) : null}
    </Tela>
  );
}
