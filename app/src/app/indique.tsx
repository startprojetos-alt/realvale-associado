import { useState } from 'react';
import { Text } from 'react-native';
import { Botao, Campo, Card, Suave, Tela, Titulo } from '../components/ui';
import { api } from '../lib/api';
import { cores } from '../lib/theme';

export default function Indique() {
  const [nome, setNome] = useState('');
  const [fone, setFone] = useState('');
  const [ok, setOk] = useState('');
  const [erro, setErro] = useState('');
  const [enviando, setEnviando] = useState(false);

  const enviar = async () => {
    setEnviando(true); setErro(''); setOk('');
    try {
      const r = await api<{ mensagem: string }>('indicacoes', 'POST', { nome, telefone: fone });
      setOk(r.mensagem); setNome(''); setFone('');
    } catch (e) {
      setErro((e as Error).message);
    } finally {
      setEnviando(false);
    }
  };

  return (
    <Tela>
      <Card style={{ alignItems: 'center' }}>
        <Text style={{ fontSize: 54 }}>🎁</Text>
        <Titulo>Indique amigos para a Realvale</Titulo>
        <Suave style={{ textAlign: 'center' }}>Nossa equipe entra em contato com quem você indicar.</Suave>
      </Card>
      <Card>
        <Campo rotulo="Nome do amigo" value={nome} onChangeText={setNome} />
        <Campo rotulo="Telefone com DDD" value={fone} onChangeText={setFone} keyboardType="phone-pad" />
        {ok ? <Text style={{ color: cores.ok, marginTop: 10 }}>{ok}</Text> : null}
        {erro ? <Text style={{ color: cores.erro, marginTop: 10 }}>{erro}</Text> : null}
        <Botao titulo="Enviar indicação" desabilitado={!nome.trim() || fone.replace(/\D/g, '').length < 10} onPress={enviar} carregando={enviando} />
      </Card>
    </Tela>
  );
}
