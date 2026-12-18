import * as Location from 'expo-location';
import { router } from 'expo-router';
import { useEffect, useState } from 'react';
import { Linking, Text } from 'react-native';
import { Botao, Campo, Card, Chip, Grade, KV, Suave, Tela, Titulo } from '../../components/ui';
import { api } from '../../lib/api';
import { cores } from '../../lib/theme';
import type { Assistencia, Perfil } from '../../lib/types';
import { useApi } from '../../lib/useApi';
import { ASSISTENCIA_24H, ASSISTENCIA_24H_FORMATADO } from '../../lib/contatos';

const SERVICOS: [string, string][] = [
  ['🛻', 'Guincho / reboque'], ['🔋', 'Bateria / pane elétrica'], ['🛞', 'Troca de pneu'],
  ['🔑', 'Chaveiro'], ['⛽', 'Pane seca'], ['🚕', 'Táxi / transporte'],
];

export default function NovaAssistencia() {
  const { dados: perfil } = useApi<Perfil>('me');
  const [passo, setPasso] = useState(1);
  const [placa, setPlaca] = useState<string | null>(null);
  const [servico, setServico] = useState<string | null>(null);
  const [endereco, setEndereco] = useState('');
  const [coords, setCoords] = useState<{ latitude: number; longitude: number } | null>(null);
  const [referencia, setReferencia] = useState('');
  const [destino, setDestino] = useState('');
  const [buscandoGps, setBuscandoGps] = useState(false);
  const [enviando, setEnviando] = useState(false);
  const [erro, setErro] = useState('');

  useEffect(() => {
    if (!placa && perfil?.veiculos[0]) setPlaca(perfil.veiculos[0].placa);
  }, [perfil, placa]);

  const usarGps = async () => {
    setBuscandoGps(true);
    try {
      const { status } = await Location.requestForegroundPermissionsAsync();
      if (status !== 'granted') { setErro('Sem permissão de localização. Digite o endereço.'); return; }
      const pos = await Location.getCurrentPositionAsync({});
      setCoords({ latitude: pos.coords.latitude, longitude: pos.coords.longitude });
      const [r] = await Location.reverseGeocodeAsync(pos.coords).catch(() => []);
      if (r) setEndereco([r.street, r.streetNumber, r.district, r.city || r.subregion].filter(Boolean).join(', '));
      else setEndereco(`${pos.coords.latitude.toFixed(5)}, ${pos.coords.longitude.toFixed(5)}`);
    } catch {
      setErro('Não foi possível obter sua localização. Digite o endereço.');
    } finally {
      setBuscandoGps(false);
    }
  };

  useEffect(() => {
    if (passo === 2 && !endereco) usarGps();
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [passo]);

  const enviar = async () => {
    setEnviando(true); setErro('');
    try {
      const a = await api<Assistencia>('assistencias', 'POST', {
        placa, servico, endereco, referencia, destino: servico === 'Guincho / reboque' ? destino : undefined,
        latitude: coords ? String(coords.latitude) : undefined, longitude: coords ? String(coords.longitude) : undefined,
      });
      router.replace(`/assistencia/${a.protocolo}`);
    } catch (e) {
      setErro((e as Error).message);
    } finally {
      setEnviando(false);
    }
  };

  if (passo === 1) return (
    <Tela>
      <Card>
        <Titulo>Qual veículo?</Titulo>
        <Grade>
          {perfil?.veiculos.map((v) => <Chip key={v.placa} emoji={/CG|MOTO|HONDA CG/i.test(v.modelo || '') ? '🏍️' : '🚗'} texto={v.placa} ativo={placa === v.placa} onPress={() => setPlaca(v.placa)} />)}
        </Grade>
      </Card>
      <Card>
        <Titulo>O que aconteceu?</Titulo>
        <Grade>{SERVICOS.map(([e, t]) => <Chip key={t} emoji={e} texto={t} ativo={servico === t} onPress={() => setServico(t)} />)}</Grade>
      </Card>
      <Botao titulo="Continuar" desabilitado={!placa || !servico} onPress={() => setPasso(2)} />
      <Botao titulo={`📞 Prefiro ligar: ${ASSISTENCIA_24H_FORMATADO}`} tipo="contorno" onPress={() => Linking.openURL(`tel:${ASSISTENCIA_24H}`)} />
    </Tela>
  );

  if (passo === 2) return (
    <Tela>
      <Card>
        <Titulo>Onde você está?</Titulo>
        <Campo rotulo="Endereço" value={endereco} onChangeText={setEndereco} placeholder={buscandoGps ? 'Buscando sua localização…' : 'Rua, número, bairro, cidade'} multiline />
        <Botao titulo={buscandoGps ? 'Buscando…' : '📍 Usar minha localização'} tipo="secundario" onPress={usarGps} carregando={buscandoGps} />
        <Campo rotulo="Ponto de referência" value={referencia} onChangeText={setReferencia} placeholder="Ex.: em frente ao posto" />
        {servico === 'Guincho / reboque' ? <Campo rotulo="Para onde levar o veículo?" value={destino} onChangeText={setDestino} placeholder="Oficina credenciada mais próxima" /> : null}
      </Card>
      {erro ? <Text style={{ color: cores.erro }}>{erro}</Text> : null}
      <Botao titulo="Revisar pedido" desabilitado={endereco.trim().length < 5} onPress={() => setPasso(3)} />
      <Botao titulo="Voltar" tipo="contorno" onPress={() => setPasso(1)} />
    </Tela>
  );

  return (
    <Tela>
      <Card>
        <Titulo>Confirme o pedido</Titulo>
        <KV k="Serviço" v={servico} />
        <KV k="Veículo" v={placa} />
        <KV k="Local" v={endereco} />
        {referencia ? <KV k="Referência" v={referencia} /> : null}
        {destino ? <KV k="Destino" v={destino} /> : null}
        <KV k="Contato" v={perfil?.celular || '-'} />
      </Card>
      <Suave>Em caso de feridos, ligue 192 (SAMU) ou 193 (Bombeiros).</Suave>
      {erro ? <Text style={{ color: cores.erro, marginTop: 8 }}>{erro}</Text> : null}
      <Botao titulo="Solicitar agora" onPress={enviar} carregando={enviando} />
      <Botao titulo="Voltar" tipo="contorno" onPress={() => setPasso(2)} />
    </Tela>
  );
}
