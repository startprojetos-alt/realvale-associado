import { router } from 'expo-router';
import { useState } from 'react';
import { Pressable, Text, View } from 'react-native';
import { Card, Carregando, Erro, Linha, Suave, Tela } from '../../components/ui';
import { brl, data } from '../../lib/format';
import { cores } from '../../lib/theme';
import type { Boleto } from '../../lib/types';
import { useApi } from '../../lib/useApi';

export default function Boletos() {
  const [aba, setAba] = useState<'aberto' | 'pago'>('aberto');
  const { dados, erro, carregando, recarregar } = useApi<{ boletos: Boleto[] }>('boletos');
  const lista = dados?.boletos.filter((b) => b.status === aba) ?? [];

  return (
    <Tela onRefresh={recarregar}>
      <View style={{ flexDirection: 'row', backgroundColor: '#e9e8f1', borderRadius: 12, padding: 4, marginBottom: 14 }}>
        {(['aberto', 'pago'] as const).map((k) => (
          <Pressable key={k} onPress={() => setAba(k)} style={{ flex: 1, padding: 9, borderRadius: 9, backgroundColor: aba === k ? '#fff' : 'transparent' }}>
            <Text style={{ textAlign: 'center', fontWeight: '600', color: aba === k ? cores.navy : cores.suave }}>{k === 'aberto' ? 'Em aberto' : 'Pagos'}</Text>
          </Pressable>
        ))}
      </View>
      {carregando ? <Carregando /> : erro ? <Erro texto={erro} tentar={recarregar} /> : (
        <Card>
          {lista.length ? lista.map((b) => (
            <Linha key={b.nosso_numero} icone={b.status === 'pago' ? '✅' : '🧾'}
              titulo={b.tipo === 'MENSALIDADE' ? `Mensalidade ${b.referencia}` : b.tipo || 'Boleto'}
              sub={b.status === 'pago' ? `Pago em ${data(b.pago_em)}` : `Vence em ${data(b.vencimento)}`}
              direita={<Text style={{ fontWeight: '700' }}>{brl(b.valor)}</Text>}
              onPress={() => router.push(`/boleto/${b.nosso_numero}`)} />
          )) : <Suave style={{ textAlign: 'center' }}>Nada por aqui 🎉</Suave>}
        </Card>
      )}
    </Tela>
  );
}
