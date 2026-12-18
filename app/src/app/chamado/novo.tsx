import { router } from 'expo-router';
import { useState } from 'react';
import { Text } from 'react-native';
import { Botao, Campo, Card, Chip, Grade, Suave, Tela, Titulo } from '../../components/ui';
import { api } from '../../lib/api';
import { cores } from '../../lib/theme';

const CATS: [string, string][] = [['📣', 'Reclamação'], ['💰', 'Financeiro'], ['🔧', 'Evento / oficina'], ['🌟', 'Elogio'], ['💡', 'Sugestão'], ['❓', 'Outros']];

export default function NovoChamado() {
  const [cat, setCat] = useState<string | null>(null);
  const [assunto, setAssunto] = useState('');
  const [msg, setMsg] = useState('');
  const [enviando, setEnviando] = useState(false);
  const [erro, setErro] = useState('');

  const enviar = async () => {
    setEnviando(true); setErro('');
    try {
      const r = await api<{ codigo: string }>('chamados', 'POST', { categoria: cat, assunto, mensagem: msg });
      alert(`Chamado ${r.codigo || ''} registrado. Responderemos em até 2 dias úteis.`);
      router.back();
    } catch (e) {
      setErro((e as Error).message);
    } finally {
      setEnviando(false);
    }
  };

  return (
    <Tela>
      <Card>
        <Titulo>Sobre o que é?</Titulo>
        <Grade>{CATS.map(([e, t]) => <Chip key={t} emoji={e} texto={t} ativo={cat === t} onPress={() => setCat(t)} />)}</Grade>
        <Campo rotulo="Assunto" value={assunto} onChangeText={setAssunto} placeholder="Resumo em poucas palavras" maxLength={120} />
        <Campo rotulo="Mensagem" value={msg} onChangeText={setMsg} multiline placeholder="Conte o que aconteceu" />
      </Card>
      {erro ? <Text style={{ color: cores.erro }}>{erro}</Text> : null}
      <Botao titulo="Enviar" desabilitado={!cat || !assunto.trim() || !msg.trim()} onPress={enviar} carregando={enviando} />
      <Suave style={{ textAlign: 'center', marginTop: 10 }}>Prazo de resposta: até 2 dias úteis.</Suave>
    </Tela>
  );
}
