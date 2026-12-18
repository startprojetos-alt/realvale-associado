import { router } from 'expo-router';
import * as Clipboard from 'expo-clipboard';
import { Pressable, RefreshControl, ScrollView, StyleSheet, Text, View } from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';
import { Botao, Card, Pill, Placa, Progresso, Suave, Titulo } from '../../components/ui';
import { brl, data } from '../../lib/format';
import { cores } from '../../lib/theme';
import type { Assistencia, Boleto, EventoResumo, Perfil } from '../../lib/types';
import { useApi } from '../../lib/useApi';

const ATALHOS: [string, string, string, boolean?][] = [
  ['💥', 'Comunicar evento', '/evento/novo', true],
  ['🔧', 'Acompanhar conserto', '/eventos'],
  ['🧾', '2ª via de boleto', '/boletos'],
  ['📣', 'Reclamação', '/chamado/novo'],
  ['🪪', 'Carteirinha', '/carteirinha'],
  ['💬', 'Atendimento', '/atendimento'],
  ['🚗', 'Meus veículos', '/perfil'],
  ['🎁', 'Indique e ganhe', '/indique'],
];

export default function Inicio() {
  const insets = useSafeAreaInsets();
  const perfil = useApi<Perfil>('me');
  const boletos = useApi<{ boletos: Boleto[] }>('boletos');
  const eventos = useApi<{ eventos: EventoResumo[] }>('eventos');
  const assist = useApi<{ assistencias: Assistencia[] }>('assistencias', 15000);

  const p = perfil.dados;
  const v = p?.veiculos[0];
  const proximo = boletos.dados?.boletos.filter((b) => b.status === 'aberto').sort((a, b) => (a.vencimento || '').localeCompare(b.vencimento || ''))[0];
  const ev = eventos.dados?.eventos.find((e) => e.etapa < 7);
  const as = assist.dados?.assistencias.find((a) => !['concluido', 'cancelado'].includes(a.status));
  const recarregar = () => { perfil.recarregar(); boletos.recarregar(); eventos.recarregar(); assist.recarregar(); };

  return (
    <ScrollView style={{ flex: 1, backgroundColor: cores.fundo }} refreshControl={<RefreshControl refreshing={false} onRefresh={recarregar} tintColor="#fff" />}>
      <View style={[st.topo, { paddingTop: insets.top + 16 }]}>
        <Text style={{ color: '#fff', opacity: 0.75 }}>Olá,</Text>
        <Text style={{ color: '#fff', fontSize: 22, fontWeight: '800' }}>{p ? p.nome.split(' ')[0].toLowerCase().replace(/^./, (c) => c.toUpperCase()) : '...'} 👋</Text>
        {v ? (
          <Pressable style={st.veic} onPress={() => router.push(`/veiculo/${v.placa}`)}>
            <Placa placa={v.placa} />
            <View style={{ flex: 1 }}>
              <Text style={{ color: '#fff', fontWeight: '700' }}>{v.modelo}</Text>
              <Text style={{ color: '#fff', opacity: 0.8, fontSize: 12 }}>{v.situacao}</Text>
            </View>
            <Text style={{ color: '#fff', fontSize: 20 }}>›</Text>
          </Pressable>
        ) : null}
      </View>

      <View style={{ padding: 16 }}>
        <Pressable style={st.sos} onPress={() => router.push('/assistencia')}>
          <Text style={{ fontSize: 26 }}>🚨</Text>
          <View>
            <Text style={{ color: '#fff', fontWeight: '800', fontSize: 16 }}>Assistência 24h</Text>
            <Text style={{ color: '#fff', opacity: 0.92, fontSize: 12.5 }}>Guincho, pane, chaveiro, pneu e mais</Text>
          </View>
        </Pressable>

        {as ? (
          <Card onPress={() => router.push(`/assistencia/${as.protocolo}`)} style={{ borderLeftWidth: 4, borderLeftColor: cores.laranja }}>
            <Titulo>{as.servico} em andamento</Titulo>
            <Suave>Toque para acompanhar o prestador</Suave>
          </Card>
        ) : null}

        <View style={st.grade}>
          {ATALHOS.map(([e, t, rota, destaque]) => (
            <Pressable key={t} style={st.tile} onPress={() => router.push(rota as never)}>
              <View style={[st.tileIc, destaque && { backgroundColor: '#ffe8dc' }]}><Text style={{ fontSize: 20 }}>{e}</Text></View>
              <Text style={st.tileTxt}>{t}</Text>
            </Pressable>
          ))}
        </View>

        {ev ? (
          <>
            <Titulo>Seu conserto</Titulo>
            <Card onPress={() => router.push(`/evento/${ev.protocolo}`)}>
              <View style={{ flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center' }}>
                <Text style={{ fontWeight: '700' }}>{ev.tipo} · {ev.placa}</Text>
                <Pill texto={ev.etapa_nome} tipo="laranja" />
              </View>
              <Progresso fracao={(ev.etapa + 1) / 8} />
              <Suave>{ev.oficina || 'Oficina a definir'}{ev.previsao_entrega ? ` · previsão ${data(ev.previsao_entrega)}` : ''}</Suave>
            </Card>
          </>
        ) : null}

        {proximo ? (
          <>
            <Titulo>Próximo boleto</Titulo>
            <Card>
              <View style={{ flexDirection: 'row', justifyContent: 'space-between' }}>
                <View>
                  <Suave>{proximo.tipo === 'MENSALIDADE' ? `Mensalidade ${proximo.referencia}` : proximo.tipo}</Suave>
                  <Text style={{ fontSize: 26, fontWeight: '800', color: cores.navy }}>{brl(proximo.valor)}</Text>
                </View>
                <Pill texto={`Vence ${data(proximo.vencimento)}`} tipo="aviso" />
              </View>
              <View style={{ flexDirection: 'row', gap: 8 }}>
                {proximo.linha_digitavel ? (
                  <Botao style={{ flex: 1 }} titulo="Copiar código" onPress={() => Clipboard.setStringAsync(proximo.linha_digitavel!)} />
                ) : null}
                <Botao style={{ flex: 1 }} tipo="secundario" titulo="Ver boleto" onPress={() => router.push(`/boleto/${proximo.nosso_numero}`)} />
              </View>
            </Card>
          </>
        ) : null}
      </View>
    </ScrollView>
  );
}

const st = StyleSheet.create({
  topo: { backgroundColor: cores.navy, paddingHorizontal: 20, paddingBottom: 34, borderBottomLeftRadius: 26, borderBottomRightRadius: 26 },
  veic: { marginTop: 16, backgroundColor: 'rgba(255,255,255,0.1)', borderRadius: 16, padding: 14, flexDirection: 'row', alignItems: 'center', gap: 12 },
  sos: { flexDirection: 'row', alignItems: 'center', gap: 14, backgroundColor: cores.laranja, borderRadius: 16, padding: 16, marginTop: -34, marginBottom: 14 },
  grade: { flexDirection: 'row', flexWrap: 'wrap', justifyContent: 'space-between', marginBottom: 6 },
  tile: { width: '23.5%', backgroundColor: '#fff', borderRadius: 14, paddingVertical: 12, paddingHorizontal: 4, alignItems: 'center', marginBottom: 10 },
  tileIc: { width: 40, height: 40, borderRadius: 12, backgroundColor: cores.lilas, alignItems: 'center', justifyContent: 'center', marginBottom: 6 },
  tileTxt: { fontSize: 11, fontWeight: '600', textAlign: 'center', color: cores.texto },
});
