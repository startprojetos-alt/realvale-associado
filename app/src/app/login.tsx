import { useState } from 'react';
import { Image, KeyboardAvoidingView, Platform, ScrollView, Text, View } from 'react-native';
import { Botao, Campo, Card, Suave, Titulo } from '../components/ui';
import { modoDemo } from '../lib/api';
import { useAuth } from '../lib/auth';
import { soDigitos } from '../lib/format';
import { cores } from '../lib/theme';

export default function Login() {
  const { entrar } = useAuth();
  const [doc, setDoc] = useState('');
  const [senha, setSenha] = useState('');
  const [erro, setErro] = useState('');
  const [enviando, setEnviando] = useState(false);

  const onEntrar = async () => {
    setErro('');
    const d = soDigitos(doc);
    if (d.length !== 11 && d.length !== 14) return setErro('Informe um CPF (11 dígitos) ou CNPJ (14 dígitos).');
    setEnviando(true);
    try {
      await entrar(d, senha.trim());
    } catch (e) {
      setErro((e as Error).message);
    } finally {
      setEnviando(false);
    }
  };

  return (
    <KeyboardAvoidingView style={{ flex: 1, backgroundColor: cores.fundo }} behavior={Platform.OS === 'ios' ? 'padding' : undefined}>
      <ScrollView contentContainerStyle={{ flexGrow: 1 }} keyboardShouldPersistTaps="handled">
        <View style={{ backgroundColor: cores.navy, height: 300, position: 'absolute', left: 0, right: 0, top: 0 }} />
        <View style={{ padding: 22, paddingTop: 80 }}>
          <View style={{ backgroundColor: '#fff', borderRadius: 22, padding: 22, alignItems: 'center' }}>
            <Image source={require('../../assets/icon.png')} style={{ width: 120, height: 120, borderRadius: 24 }} />
            <Suave style={{ marginTop: 8 }}>App do Associado</Suave>
          </View>
          <Card style={{ marginTop: 22 }}>
            <Titulo>Entrar</Titulo>
            <Suave>
              Primeiro acesso? Sua senha é <Text style={{ fontWeight: '700' }}>RV</Text> + seu CPF/CNPJ, só números.
            </Suave>
            <Campo rotulo="CPF ou CNPJ" value={doc} onChangeText={setDoc} keyboardType="number-pad" placeholder="Somente números" />
            <Campo rotulo="Senha" value={senha} onChangeText={setSenha} secureTextEntry autoCapitalize="characters" onSubmitEditing={onEntrar} />
            {erro ? <Text style={{ color: cores.erro, marginTop: 10 }}>{erro}</Text> : null}
            <Botao titulo="Entrar" onPress={onEntrar} carregando={enviando} />
          </Card>
          {modoDemo ? (
            <Suave style={{ textAlign: 'center' }}>Modo demonstração: dados fictícios. Use qualquer CPF e a senha RV + CPF.</Suave>
          ) : null}
        </View>
      </ScrollView>
    </KeyboardAvoidingView>
  );
}
