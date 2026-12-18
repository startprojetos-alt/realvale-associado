import { Image, Text, View } from 'react-native';
import { Card, Carregando, Erro, KV, Suave, Tela } from '../components/ui';
import { documento } from '../lib/format';
import { cores } from '../lib/theme';
import type { Perfil } from '../lib/types';
import { useApi } from '../lib/useApi';
import { ASSISTENCIA_24H_FORMATADO, WHATSAPP_FORMATADO } from '../lib/contatos';

export default function Carteirinha() {
  const { dados: p, erro, carregando, recarregar } = useApi<Perfil>('me');
  if (carregando) return <Carregando />;
  if (erro || !p) return <Tela><Erro texto={erro || 'Erro'} tentar={recarregar} /></Tela>;
  const v = p.veiculos[0];
  const M = ({ k, v: val }: { k: string; v?: string | null }) => (
    <View style={{ marginRight: 22, marginTop: 12 }}>
      <Text style={{ color: '#fff', opacity: 0.75, fontSize: 11 }}>{k}</Text>
      <Text style={{ color: '#fff', fontWeight: '700' }}>{val || '-'}</Text>
    </View>
  );
  return (
    <Tela>
      <View style={{ backgroundColor: cores.navy, borderRadius: 20, padding: 20, minHeight: 210 }}>
        <Image source={require('../../assets/icon.png')} style={{ width: 56, height: 56, borderRadius: 12 }} />
        <Text style={{ color: '#fff', fontSize: 18, fontWeight: '800', marginTop: 18 }}>{p.nome}</Text>
        <View style={{ flexDirection: 'row', flexWrap: 'wrap' }}>
          <M k="Matrícula" v={p.matricula} />
          <M k={p.documento.length === 14 ? 'CNPJ' : 'CPF'} v={documento(p.documento)} />
          <M k="Veículo" v={v?.placa} />
          <M k="Situação" v={p.situacao} />
        </View>
      </View>
      <Card style={{ marginTop: 14 }}>
        <Suave>Apresente esta carteirinha na rede credenciada.</Suave>
        <KV k="Assistência 24h" v={ASSISTENCIA_24H_FORMATADO} />
        <KV k="WhatsApp" v={WHATSAPP_FORMATADO} />
      </Card>
    </Tela>
  );
}
