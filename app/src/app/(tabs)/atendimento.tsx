import { router } from 'expo-router';
import { Linking } from 'react-native';
import { Botao, Card, Carregando, Erro, Linha, Pill, Suave, Tela, Titulo } from '../../components/ui';
import { dataHora } from '../../lib/format';
import type { Chamado } from '../../lib/types';
import { useApi } from '../../lib/useApi';
import { ASSISTENCIA_24H, ASSISTENCIA_24H_FORMATADO, WHATSAPP, WHATSAPP_FORMATADO } from '../../lib/contatos';


export default function Atendimento() {
  const { dados, erro, carregando, recarregar } = useApi<{ chamados: Chamado[] }>('chamados');
  return (
    <Tela onRefresh={recarregar}>
      <Card>
        <Titulo>Fale com a Realvale</Titulo>
        <Botao titulo="📣 Abrir chamado ou reclamação" onPress={() => router.push('/chamado/novo')} />
        {WHATSAPP ? <Botao titulo={`💬 WhatsApp: ${WHATSAPP_FORMATADO}`} tipo="secundario" onPress={() => Linking.openURL(`https://wa.me/${WHATSAPP}`)} /> : null}
        <Botao titulo={`📞 Assistência 24h: ${ASSISTENCIA_24H_FORMATADO}`} tipo="contorno" onPress={() => Linking.openURL(`tel:${ASSISTENCIA_24H}`)} />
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
