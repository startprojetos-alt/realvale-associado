import { router } from 'expo-router';
import { Text, View } from 'react-native';
import { Botao, Card, Carregando, Erro, KV, Linha, Placa, Tela, Titulo } from '../../components/ui';
import { modoDemo } from '../../lib/api';
import { useAuth } from '../../lib/auth';
import { documento } from '../../lib/format';
import { cores } from '../../lib/theme';
import type { Perfil as P } from '../../lib/types';
import { useApi } from '../../lib/useApi';

export default function Perfil() {
  const { sair } = useAuth();
  const { dados: p, erro, carregando, recarregar } = useApi<P>('me');
  if (carregando) return <Carregando />;
  if (erro || !p) return <Tela><Erro texto={erro || 'Erro'} tentar={recarregar} /></Tela>;

  const iniciais = p.nome.split(' ').filter(Boolean).slice(0, 2).map((x) => x[0]).join('');
  return (
    <Tela onRefresh={recarregar}>
      <Card style={{ flexDirection: 'row', alignItems: 'center', gap: 14 }}>
        <View style={{ width: 58, height: 58, borderRadius: 29, backgroundColor: cores.navy, alignItems: 'center', justifyContent: 'center' }}>
          <Text style={{ color: '#fff', fontSize: 20, fontWeight: '700' }}>{iniciais}</Text>
        </View>
        <View style={{ flex: 1 }}>
          <Text style={{ fontWeight: '700', fontSize: 16 }}>{p.nome}</Text>
          <Text style={{ color: cores.suave }}>Matrícula {p.matricula} · {p.situacao}</Text>
        </View>
      </Card>
      <Card>
        <KV k={p.documento.length === 14 ? 'CNPJ' : 'CPF'} v={documento(p.documento)} />
        <KV k="Celular" v={p.celular || '-'} />
        <KV k="E-mail" v={p.email || '-'} />
        <KV k="Endereço" v={p.endereco || '-'} />
      </Card>
      <Titulo>Meus veículos</Titulo>
      <Card>
        {p.veiculos.map((v) => (
          <Linha key={v.placa} titulo={v.modelo || v.placa} sub={v.situacao || ''} direita={<Placa placa={v.placa} />} onPress={() => router.push(`/veiculo/${v.placa}`)} />
        ))}
      </Card>
      <Card>
        <Linha icone="🪪" titulo="Carteirinha digital" onPress={() => router.push('/carteirinha')} />
        <Linha icone="🎁" titulo="Indique e ganhe" onPress={() => router.push('/indique')} />
      </Card>
      <Botao titulo="Sair" tipo="contorno" onPress={sair} />
      {modoDemo ? <Text style={{ textAlign: 'center', color: cores.suave, marginTop: 12, fontSize: 12 }}>Modo demonstração · dados fictícios</Text> : null}
    </Tela>
  );
}
