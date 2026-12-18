import { useLocalSearchParams } from 'expo-router';
import { View } from 'react-native';
import { Card, Carregando, Erro, KV, Pill, Placa, Tela, Titulo } from '../../components/ui';
import { brl } from '../../lib/format';
import type { VeiculoDetalhe } from '../../lib/types';
import { useApi } from '../../lib/useApi';

export default function DetalheVeiculo() {
  const { placa } = useLocalSearchParams<{ placa: string }>();
  const { dados: v, erro, carregando, recarregar } = useApi<VeiculoDetalhe>(`veiculos/${encodeURIComponent(placa)}`);
  if (carregando) return <Carregando />;
  if (erro || !v) return <Tela><Erro texto={erro || 'Erro'} tentar={recarregar} /></Tela>;
  return (
    <Tela onRefresh={recarregar}>
      <Card>
        <View style={{ flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', marginBottom: 10 }}>
          <Placa placa={v.placa} />
          <Pill texto={v.situacao || '-'} tipo={/ATIVO/i.test(v.situacao || '') ? 'ok' : 'aviso'} />
        </View>
        <Titulo>{v.modelo}</Titulo>
        <KV k="Ano / cor" v={[v.ano, v.cor].filter(Boolean).join(' · ') || '-'} />
        <KV k="Valor FIPE protegido" v={brl(v.valor_fipe)} />
      </Card>
      <Card>
        <Titulo>Coberturas</Titulo>
        {v.coberturas.length ? v.coberturas.map((c) => <KV key={c} k="✓" v={c} />) : <KV k="-" v="Consulte o atendimento" />}
      </Card>
    </Tela>
  );
}
