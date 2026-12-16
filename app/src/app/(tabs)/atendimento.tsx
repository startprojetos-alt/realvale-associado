import { router } from 'expo-router';
import { Linking } from 'react-native';
import { Botao, Card, Carregando, Erro, Linha, Pill, Suave, Tela, Titulo } from '../../components/ui';
import { dataHora } from '../../lib/format';
import type { Chamado } from '../../lib/types';
import { useApi } from '../../lib/useApi';

// TODO: confirmar telefones oficiais da Realvale.
const CENTRAL = '08000000000';
const WHATSAPP = '5512900000000';

export default function Atendimento() {
  const { dados, erro, carregando, recarregar } = useApi<{ chamados: Chamado[] }>('chamados');
  return (
    <Tela onRefresh={recarregar}>
      <Card>
        <Titulo>Fale com a Realvale</Titulo>
        <Botao titulo="📣 Abrir chamado ou reclamação" onPress={() => router.push('/chamado/novo')} />
        <Botao titulo="💬 WhatsApp" tipo="secundario" onPress={() => Linking.openURL(`https://wa.me/${WHATSAPP}`)} />
        <Botao titulo="📞 Ligar para a central" tipo="contorno" onPress={() => Linking.openURL(`tel:${CENTRAL}`)} />
      </Card>
      <Titulo>Meus chamados</Titulo>
      {carregando ? <Carregando /> : erro ? <Erro texto={erro} tentar={recarregar} /> : (
        <Card>
          {dados?.chamados.length ? dados.chamados.map((c) => (
            <Linha key={c.codigo} icone="💬" titulo={c.titulo.replace(/^\[App\] /, '')} sub={`Nº ${c.codigo} · ${dataHora(c.data)}${c.departamento ? ' · ' + c.departamento : ''}`}
              direita={<Pill texto={(c.status || '').toLowerCase()} tipo={/finaliz|resolv/i.test(c.status || '') ? 'ok' : 'aviso'} />} />
          )) : <Suave>Você ainda não abriu chamados.</Suave>}
        </Card>
      )}
    </Tela>
  );
}
