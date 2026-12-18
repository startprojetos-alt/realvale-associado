import { Tabs } from 'expo-router/js-tabs';
import { Text } from 'react-native';
import { cores } from '../../lib/theme';

const icone = (e: string) => ({ focused }: { focused: boolean }) => <Text style={{ fontSize: 21, opacity: focused ? 1 : 0.5 }}>{e}</Text>;

export default function TabsLayout() {
  return (
    <Tabs
      screenOptions={{
        tabBarActiveTintColor: cores.navy,
        tabBarInactiveTintColor: '#9a99a8',
        headerStyle: { backgroundColor: cores.navy },
        headerTintColor: '#fff',
        headerTitleStyle: { fontWeight: '700' },
      }}
    >
      <Tabs.Screen name="index" options={{ title: 'Início', headerShown: false, tabBarIcon: icone('🏠') }} />
      <Tabs.Screen name="eventos" options={{ title: 'Meus eventos', tabBarIcon: icone('🔧') }} />
      <Tabs.Screen name="boletos" options={{ title: 'Boletos', tabBarIcon: icone('💳') }} />
      <Tabs.Screen name="atendimento" options={{ title: 'Atendimento', tabBarIcon: icone('💬') }} />
      <Tabs.Screen name="perfil" options={{ title: 'Perfil', tabBarIcon: icone('👤') }} />
    </Tabs>
  );
}
