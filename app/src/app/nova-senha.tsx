import { useState } from 'react';
import { ScrollView, Text, View } from 'react-native';
import { Botao, Campo, Card, Suave, Titulo } from '../components/ui';
import { useAuth } from '../lib/auth';
import { cores } from '../lib/theme';

export default function NovaSenha() {
  const { trocarSenha, sair } = useAuth();
  const [a, setA] = useState('');
  const [b, setB] = useState('');
  const [erro, setErro] = useState('');
  const [enviando, setEnviando] = useState(false);

  const salvar = async () => {
    setErro('');
    if (a.length < 6 || !/\d/.test(a) || !/[a-z]/i.test(a)) return setErro('Use pelo menos 6 caracteres, com letras e números.');
    if (a !== b) return setErro('As senhas não conferem.');
    setEnviando(true);
    try {
      await trocarSenha(a);
    } catch (e) {
      setErro((e as Error).message);
    } finally {
      setEnviando(false);
    }
  };

  return (
    <ScrollView style={{ flex: 1, backgroundColor: cores.navy }} contentContainerStyle={{ padding: 22, paddingTop: 90 }} keyboardShouldPersistTaps="handled">
      <View>
        <Text style={{ color: '#fff', fontSize: 24, fontWeight: '800', marginBottom: 16 }}>Crie sua senha</Text>
        <Card>
          <Titulo>Por segurança, troque a senha inicial</Titulo>
          <Suave>Você vai usar essa senha nos próximos acessos.</Suave>
          <Campo rotulo="Nova senha" value={a} onChangeText={setA} secureTextEntry placeholder="Mínimo 6 caracteres, letras e números" />
          <Campo rotulo="Confirme a nova senha" value={b} onChangeText={setB} secureTextEntry onSubmitEditing={salvar} />
          {erro ? <Text style={{ color: cores.erro, marginTop: 10 }}>{erro}</Text> : null}
          <Botao titulo="Salvar e entrar" onPress={salvar} carregando={enviando} />
          <Botao titulo="Voltar" tipo="contorno" onPress={sair} />
        </Card>
      </View>
    </ScrollView>
  );
}
