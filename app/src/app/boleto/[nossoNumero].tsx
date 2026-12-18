import * as Clipboard from 'expo-clipboard';
import { useLocalSearchParams } from 'expo-router';
import * as WebBrowser from 'expo-web-browser';
import { useState } from 'react';
import { Share, Text } from 'react-native';
import { Botao, Card, Carregando, Erro, KV, Pill, Suave, Tela, Titulo } from '../../components/ui';
import { brl, data } from '../../lib/format';
import { cores } from '../../lib/theme';
import type { Boleto } from '../../lib/types';
import { useApi } from '../../lib/useApi';

export default function DetalheBoleto() {
  const { nossoNumero } = useLocalSearchParams<{ nossoNumero: string }>();
  const { dados: b, erro, carregando, recarregar } = useApi<Boleto>(`boletos/${nossoNumero}`);
  const [copiado, setCopiado] = useState<string | null>(null);
  if (carregando) return <Carregando />;
  if (erro || !b) return <Tela><Erro texto={erro || 'Erro'} tentar={recarregar} /></Tela>;

  const copiar = async (txt: string, qual: string) => {
    await Clipboard.setStringAsync(txt);
    setCopiado(qual);
    setTimeout(() => setCopiado(null), 2000);
  };

  return (
    <Tela onRefresh={recarregar}>
      <Card style={{ alignItems: 'center' }}>
        <Suave>{b.tipo === 'MENSALIDADE' ? `Mensalidade ${b.referencia}` : b.tipo}</Suave>
        <Text style={{ fontSize: 32, fontWeight: '800', color: cores.navy, marginVertical: 4 }}>{brl(b.valor)}</Text>
        <Pill texto={b.status === 'pago' ? `Pago em ${data(b.pago_em)}` : `Vencimento ${data(b.vencimento)}`} tipo={b.status === 'pago' ? 'ok' : 'aviso'} />
      </Card>
      {b.pix_copia_cola ? (
        <Card>
          <Titulo>PIX copia e cola</Titulo>
          <Suave>Pagamento confirmado na hora</Suave>
          <Botao titulo={copiado === 'pix' ? 'Copiado!' : 'Copiar código PIX'} onPress={() => copiar(b.pix_copia_cola!, 'pix')} />
        </Card>
      ) : null}
      {b.linha_digitavel ? (
        <Card>
          <Titulo>Linha digitável</Titulo>
          <Text selectable style={{ fontFamily: 'monospace', backgroundColor: cores.fundo, padding: 12, borderRadius: 10, lineHeight: 20 }}>{b.linha_digitavel}</Text>
          <Botao titulo={copiado === 'linha' ? 'Copiado!' : 'Copiar código de barras'} onPress={() => copiar(b.linha_digitavel!, 'linha')} />
          {b.pdf_url ? <Botao titulo="⬇️ Abrir boleto em PDF" tipo="secundario" onPress={() => WebBrowser.openBrowserAsync(b.pdf_url!)} /> : null}
          <Botao titulo="📲 Compartilhar" tipo="contorno" onPress={() => Share.share({ message: `Boleto Realvale ${brl(b.valor)} - venc. ${data(b.vencimento)}\n${b.linha_digitavel}${b.pdf_url ? '\n' + b.pdf_url : ''}` })} />
        </Card>
      ) : null}
      <Card>
        <KV k="Nosso número" v={b.nosso_numero} />
        {b.placas.length ? <KV k="Veículo" v={b.placas.join(', ')} /> : null}
      </Card>
    </Tela>
  );
}
