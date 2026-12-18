import * as ImagePicker from 'expo-image-picker';
import { router } from 'expo-router';
import { useEffect, useState } from 'react';
import { Image, Pressable, Switch, Text, View } from 'react-native';
import { Botao, Campo, Card, Chip, Grade, KV, Suave, Tela, Titulo } from '../../components/ui';
import { api } from '../../lib/api';
import { cores } from '../../lib/theme';
import type { Evento, Perfil } from '../../lib/types';
import { useApi } from '../../lib/useApi';

const TIPOS: [string, string][] = [
  ['💥', 'Colisão'], ['🚨', 'Roubo / furto'], ['🪟', 'Vidros'], ['🌧️', 'Alagamento / natureza'], ['🔥', 'Incêndio'], ['🧍', 'Dano a terceiro'],
];
const ANGULOS = ['Frente', 'Traseira', 'Lateral esq.', 'Lateral dir.', 'Dano (perto)', 'CNH / CRLV'];
type Foto = { uri: string; mime: string; nome: string };

export default function NovoEvento() {
  const { dados: perfil } = useApi<Perfil>('me');
  const [passo, setPasso] = useState(1);
  const [tipo, setTipo] = useState<string | null>(null);
  const [placa, setPlaca] = useState<string | null>(null);
  const [descricao, setDescricao] = useState('');
  const [local, setLocal] = useState('');
  const [terceiro, setTerceiro] = useState(false);
  const [tPlaca, setTPlaca] = useState('');
  const [tFone, setTFone] = useState('');
  const [fotos, setFotos] = useState<(Foto | null)[]>(ANGULOS.map(() => null));
  const [bo, setBo] = useState<Foto | null>(null);
  const [enviando, setEnviando] = useState(false);
  const [erro, setErro] = useState('');

  useEffect(() => {
    if (!placa && perfil?.veiculos[0]) setPlaca(perfil.veiculos[0].placa);
  }, [perfil, placa]);

  const fotografar = async (i: number | 'bo') => {
    const perm = await ImagePicker.requestCameraPermissionsAsync();
    const opcoes: ImagePicker.ImagePickerOptions = { mediaTypes: ['images'], quality: 0.6 };
    const r = perm.granted ? await ImagePicker.launchCameraAsync(opcoes) : await ImagePicker.launchImageLibraryAsync(opcoes);
    if (r.canceled || !r.assets[0]) return;
    const a = r.assets[0];
    const f = { uri: a.uri, mime: a.mimeType || 'image/jpeg', nome: a.fileName || `foto-${Date.now()}.jpg` };
    if (i === 'bo') setBo(f);
    else setFotos((atual) => atual.map((x, j) => (j === i ? f : x)));
  };

  const enviar = async () => {
    setEnviando(true); setErro('');
    const fd = new FormData();
    fd.append('placa', placa!);
    fd.append('tipo', tipo!);
    if (descricao) fd.append('descricao', descricao);
    if (local) fd.append('local', local);
    fd.append('data_ocorrencia', new Date().toISOString());
    if (terceiro) { fd.append('terceiro_placa', tPlaca); fd.append('terceiro_telefone', tFone); }
    fotos.forEach((f, i) => {
      if (!f) return;
      fd.append('fotos[]', { uri: f.uri, type: f.mime, name: f.nome } as unknown as Blob);
      fd.append('rotulos[]', ANGULOS[i]);
    });
    if (bo) fd.append('bo', { uri: bo.uri, type: bo.mime, name: bo.nome } as unknown as Blob);
    try {
      const e = await api<Evento>('eventos', 'POST', fd);
      router.replace(`/evento/${e.protocolo}`);
    } catch (e) {
      setErro((e as Error).message);
    } finally {
      setEnviando(false);
    }
  };

  const nFotos = fotos.filter(Boolean).length;

  if (passo === 1) return (
    <Tela>
      <Card style={{ backgroundColor: cores.pessego }}>
        <Text style={{ fontWeight: '700' }}>⚠️ Está em local seguro?</Text>
        <Suave>Em caso de feridos ligue 192 (SAMU) ou 193 (Bombeiros). Em roubo/furto, registre o B.O.</Suave>
      </Card>
      <Card>
        <Titulo>Tipo de evento</Titulo>
        <Grade>{TIPOS.map(([e, t]) => <Chip key={t} emoji={e} texto={t} ativo={tipo === t} onPress={() => setTipo(t)} />)}</Grade>
        <Titulo style={{ marginTop: 6 }}>Veículo</Titulo>
        <Grade>{perfil?.veiculos.map((v) => <Chip key={v.placa} emoji="🚗" texto={v.placa} ativo={placa === v.placa} onPress={() => setPlaca(v.placa)} />)}</Grade>
      </Card>
      <Botao titulo="Continuar" desabilitado={!tipo || !placa} onPress={() => setPasso(2)} />
    </Tela>
  );

  if (passo === 2) return (
    <Tela>
      <Card>
        <Campo rotulo="Onde aconteceu?" value={local} onChangeText={setLocal} placeholder="Rua, bairro, cidade" />
        <Campo rotulo="Descreva o que aconteceu" value={descricao} onChangeText={setDescricao} multiline placeholder="Conte com suas palavras..." />
        <View style={{ flexDirection: 'row', alignItems: 'center', marginTop: 14 }}>
          <View style={{ flex: 1 }}>
            <Text style={{ fontWeight: '600' }}>Envolveu outro veículo?</Text>
            <Suave>Vamos pedir os dados do terceiro</Suave>
          </View>
          <Switch value={terceiro} onValueChange={setTerceiro} trackColor={{ true: cores.ok, false: '#d4d3de' }} />
        </View>
        {terceiro ? (
          <>
            <Campo rotulo="Placa do terceiro" value={tPlaca} onChangeText={setTPlaca} autoCapitalize="characters" />
            <Campo rotulo="Telefone do terceiro" value={tFone} onChangeText={setTFone} keyboardType="phone-pad" />
          </>
        ) : null}
      </Card>
      <Botao titulo="Continuar" onPress={() => setPasso(3)} />
      <Botao titulo="Voltar" tipo="contorno" onPress={() => setPasso(1)} />
    </Tela>
  );

  if (passo === 3) return (
    <Tela>
      <Card>
        <Titulo>Fotos do veículo</Titulo>
        <Suave>Toque em cada item para fotografar. Mínimo de 3 fotos.</Suave>
        <View style={{ flexDirection: 'row', flexWrap: 'wrap', gap: 8, marginTop: 12 }}>
          {ANGULOS.map((rot, i) => (
            <Pressable key={rot} onPress={() => fotografar(i)} style={{ width: '31%', aspectRatio: 1, borderRadius: 12, borderWidth: fotos[i] ? 0 : 1.5, borderStyle: 'dashed', borderColor: '#c9c8d6', backgroundColor: '#fff', alignItems: 'center', justifyContent: 'center', overflow: 'hidden' }}>
              {fotos[i] ? <Image source={{ uri: fotos[i]!.uri }} style={{ width: '100%', height: '100%' }} /> : <><Text style={{ fontSize: 22 }}>📷</Text><Text style={{ fontSize: 11, color: cores.suave }}>{rot}</Text></>}
            </Pressable>
          ))}
        </View>
        <Botao titulo={bo ? '✅ B.O. anexado' : '📎 Anexar B.O. (opcional em colisão)'} tipo="contorno" onPress={() => fotografar('bo')} />
      </Card>
      <Botao titulo={nFotos < 3 ? `Envie ao menos 3 fotos (${nFotos}/3)` : 'Revisar'} desabilitado={nFotos < 3} onPress={() => setPasso(4)} />
      <Botao titulo="Voltar" tipo="contorno" onPress={() => setPasso(2)} />
    </Tela>
  );

  return (
    <Tela>
      <Card>
        <Titulo>Revisar e enviar</Titulo>
        <KV k="Tipo" v={tipo} />
        <KV k="Veículo" v={placa} />
        <KV k="Fotos" v={`${nFotos} anexadas`} />
        <KV k="Terceiro envolvido" v={terceiro ? 'Sim' : 'Não'} />
      </Card>
      <Suave>Declaro que as informações são verdadeiras. A cota de participação segue o regulamento do plano e só é cobrada após a aprovação do evento.</Suave>
      {erro ? <Text style={{ color: cores.erro, marginTop: 8 }}>{erro}</Text> : null}
      <Botao titulo="Enviar comunicação" onPress={enviar} carregando={enviando} />
      <Botao titulo="Voltar" tipo="contorno" onPress={() => setPasso(3)} />
    </Tela>
  );
}
