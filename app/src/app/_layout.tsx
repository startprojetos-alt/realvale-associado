import { Stack } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { ActivityIndicator, View } from 'react-native';
import { AuthProvider, useAuth } from '../lib/auth';
import { cores } from '../lib/theme';

function Navegacao() {
  const { estado } = useAuth();
  if (estado === 'carregando') {
    return (
      <View style={{ flex: 1, backgroundColor: cores.navy, alignItems: 'center', justifyContent: 'center' }}>
        <ActivityIndicator color="#fff" />
      </View>
    );
  }
  return (
    <Stack
      screenOptions={{
        headerStyle: { backgroundColor: cores.navy },
        headerTintColor: '#fff',
        headerTitleStyle: { fontWeight: '700' },
        headerBackTitle: 'Voltar',
        contentStyle: { backgroundColor: cores.fundo },
      }}
    >
      <Stack.Protected guard={estado === 'deslogado'}>
        <Stack.Screen name="login" options={{ headerShown: false }} />
      </Stack.Protected>
      <Stack.Protected guard={estado === 'trocar_senha'}>
        <Stack.Screen name="nova-senha" options={{ headerShown: false }} />
      </Stack.Protected>
      <Stack.Protected guard={estado === 'logado'}>
        <Stack.Screen name="(tabs)" options={{ headerShown: false }} />
        <Stack.Screen name="assistencia/index" options={{ title: 'Assistência 24h' }} />
        <Stack.Screen name="assistencia/[protocolo]" options={{ title: 'Acompanhar assistência' }} />
        <Stack.Screen name="evento/novo" options={{ title: 'Comunicar evento' }} />
        <Stack.Screen name="evento/[protocolo]" options={{ title: 'Evento' }} />
        <Stack.Screen name="boleto/[nossoNumero]" options={{ title: 'Boleto' }} />
        <Stack.Screen name="chamado/novo" options={{ title: 'Abrir chamado' }} />
        <Stack.Screen name="veiculo/[placa]" options={{ title: 'Veículo' }} />
        <Stack.Screen name="carteirinha" options={{ title: 'Carteirinha digital' }} />
        <Stack.Screen name="indique" options={{ title: 'Indique e ganhe' }} />
      </Stack.Protected>
    </Stack>
  );
}

export default function RootLayout() {
  return (
    <AuthProvider>
      <StatusBar style="light" />
      <Navegacao />
    </AuthProvider>
  );
}
