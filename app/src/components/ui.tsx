import { ReactNode } from 'react';
import {
  ActivityIndicator, Pressable, RefreshControl, ScrollView, StyleProp, StyleSheet, Text, TextInput, TextInputProps, View, ViewStyle,
} from 'react-native';
import { cores, raio } from '../lib/theme';

export function Tela({ children, onRefresh, refreshing = false }: { children: ReactNode; onRefresh?: () => void; refreshing?: boolean }) {
  return (
    <ScrollView
      style={{ flex: 1, backgroundColor: cores.fundo }}
      contentContainerStyle={{ padding: 16, paddingBottom: 40 }}
      keyboardShouldPersistTaps="handled"
      refreshControl={onRefresh ? <RefreshControl refreshing={refreshing} onRefresh={onRefresh} /> : undefined}
    >
      {children}
    </ScrollView>
  );
}

export function Card({ children, style, onPress }: { children: ReactNode; style?: StyleProp<ViewStyle>; onPress?: () => void }) {
  const conteudo = <View style={[s.card, style]}>{children}</View>;
  return onPress ? <Pressable onPress={onPress} style={({ pressed }) => ({ opacity: pressed ? 0.85 : 1 })}>{conteudo}</Pressable> : conteudo;
}

export function Titulo({ children, style }: { children: ReactNode; style?: object }) {
  return <Text style={[s.titulo, style]}>{children}</Text>;
}

export function Suave({ children, style }: { children: ReactNode; style?: object }) {
  return <Text style={[s.suave, style]}>{children}</Text>;
}

type BotaoTipo = 'primario' | 'secundario' | 'contorno' | 'navy';
export function Botao({ titulo, onPress, tipo = 'primario', desabilitado, carregando, style }: {
  titulo: string; onPress: () => void; tipo?: BotaoTipo; desabilitado?: boolean; carregando?: boolean; style?: StyleProp<ViewStyle>;
}) {
  const bg = { primario: cores.laranja, secundario: cores.lilas, contorno: 'transparent', navy: cores.navy }[tipo];
  const fg = tipo === 'secundario' || tipo === 'contorno' ? cores.navy : '#fff';
  return (
    <Pressable
      accessibilityRole="button"
      disabled={desabilitado || carregando}
      onPress={onPress}
      style={({ pressed }) => [
        s.botao, { backgroundColor: bg, opacity: desabilitado ? 0.45 : pressed ? 0.85 : 1 },
        tipo === 'contorno' && { borderWidth: 1.5, borderColor: cores.linha }, style,
      ]}
    >
      {carregando ? <ActivityIndicator color={fg} /> : <Text style={[s.botaoTxt, { color: fg }]}>{titulo}</Text>}
    </Pressable>
  );
}

export function Campo({ rotulo, ...p }: TextInputProps & { rotulo: string }) {
  return (
    <View style={{ marginTop: 12 }}>
      <Text style={s.rotulo}>{rotulo}</Text>
      <TextInput placeholderTextColor="#aaa" {...p} style={[s.input, p.multiline && { minHeight: 96, textAlignVertical: 'top' }, p.style]} />
    </View>
  );
}

const PILL = {
  ok: ['#d9f5e5', '#13703b'], aviso: ['#fff1cc', '#8a6200'], erro: ['#fde0e0', '#a52a2a'], info: [cores.lilas, cores.navy], laranja: ['#ffe6d9', '#b2440f'],
} as const;
export function Pill({ texto, tipo = 'info' }: { texto: string; tipo?: keyof typeof PILL }) {
  const [bg, fg] = PILL[tipo];
  return <Text style={[s.pill, { backgroundColor: bg, color: fg }]}>{texto}</Text>;
}

export function Chip({ emoji, texto, ativo, onPress }: { emoji: string; texto: string; ativo: boolean; onPress: () => void }) {
  return (
    <Pressable onPress={onPress} style={[s.chip, ativo && { borderColor: cores.laranja, backgroundColor: cores.pessego }]}>
      <Text style={{ fontSize: 22 }}>{emoji}</Text>
      <Text style={s.chipTxt}>{texto}</Text>
    </Pressable>
  );
}

export function Grade({ children }: { children: ReactNode }) {
  return <View style={s.grade}>{children}</View>;
}

export function Linha({ icone, titulo, sub, direita, onPress }: { icone?: string; titulo: string; sub?: string; direita?: ReactNode; onPress?: () => void }) {
  return (
    <Pressable onPress={onPress} disabled={!onPress} style={s.linha}>
      {icone ? <View style={s.linhaIc}><Text style={{ fontSize: 18 }}>{icone}</Text></View> : null}
      <View style={{ flex: 1 }}>
        <Text style={s.linhaT}>{titulo}</Text>
        {sub ? <Text style={s.suave}>{sub}</Text> : null}
      </View>
      {direita}
      {onPress && !direita ? <Text style={{ color: '#bbb', fontSize: 20 }}>›</Text> : null}
    </Pressable>
  );
}

export function KV({ k, v }: { k: string; v: ReactNode }) {
  return (
    <View style={s.kv}>
      <Text style={s.suave}>{k}</Text>
      <Text style={{ fontWeight: '600', color: cores.texto, flexShrink: 1, textAlign: 'right', marginLeft: 12 }}>{v}</Text>
    </View>
  );
}

export function Progresso({ fracao }: { fracao: number }) {
  return (
    <View style={s.prog}>
      <View style={[s.progIn, { width: `${Math.max(4, Math.min(100, fracao * 100))}%` }]} />
    </View>
  );
}

export function LinhaDoTempo({ itens, atual, concluido }: { itens: { titulo: string; sub?: string }[]; atual: number; concluido?: boolean }) {
  return (
    <View style={{ marginTop: 4 }}>
      {itens.map((it, i) => {
        const feito = i < atual || (concluido && i === atual);
        const corrente = i === atual && !concluido;
        const cor = feito ? cores.ok : corrente ? cores.laranja : '#d4d3de';
        return (
          <View key={i} style={{ flexDirection: 'row', minHeight: 46 }}>
            <View style={{ width: 24, alignItems: 'center' }}>
              <View style={{ width: 14, height: 14, borderRadius: 7, backgroundColor: cor, marginTop: 3 }} />
              {i < itens.length - 1 ? <View style={{ flex: 1, width: 2, backgroundColor: feito ? cores.ok : '#e1e0ea' }} /> : null}
            </View>
            <View style={{ flex: 1, paddingLeft: 8, paddingBottom: 12 }}>
              <Text style={{ fontWeight: '600', color: feito || corrente ? cores.texto : '#a8a7b5' }}>{it.titulo}</Text>
              {(feito || corrente) && it.sub ? <Text style={s.suave}>{it.sub}</Text> : null}
            </View>
          </View>
        );
      })}
    </View>
  );
}

export function Carregando() {
  return <View style={{ padding: 40 }}><ActivityIndicator color={cores.navy} /></View>;
}

export function Erro({ texto, tentar }: { texto: string; tentar?: () => void }) {
  return (
    <Card style={{ backgroundColor: '#fff4f4' }}>
      <Text style={{ color: cores.erro, fontWeight: '600' }}>{texto}</Text>
      {tentar ? <Botao titulo="Tentar de novo" tipo="secundario" onPress={tentar} /> : null}
    </Card>
  );
}

export function Placa({ placa }: { placa: string }) {
  return <Text style={s.placa}>{placa.replace('-', '')}</Text>;
}

export const s = StyleSheet.create({
  card: { backgroundColor: cores.card, borderRadius: raio, padding: 16, marginBottom: 14, shadowColor: cores.navy, shadowOpacity: 0.06, shadowRadius: 10, shadowOffset: { width: 0, height: 2 }, elevation: 2 },
  titulo: { fontSize: 16, fontWeight: '700', color: cores.texto, marginBottom: 6 },
  suave: { color: cores.suave, fontSize: 13 },
  botao: { borderRadius: 14, paddingVertical: 15, alignItems: 'center', marginTop: 10 },
  botaoTxt: { fontSize: 15, fontWeight: '700' },
  rotulo: { fontSize: 12.5, fontWeight: '600', color: cores.suave, marginBottom: 6 },
  input: { borderWidth: 1.5, borderColor: cores.linha, borderRadius: 12, paddingHorizontal: 14, paddingVertical: 12, fontSize: 15, backgroundColor: '#fff', color: cores.texto },
  pill: { fontSize: 11, fontWeight: '700', paddingHorizontal: 9, paddingVertical: 3, borderRadius: 20, overflow: 'hidden', alignSelf: 'flex-start' },
  chip: { width: '48%', borderWidth: 1.5, borderColor: cores.linha, borderRadius: 14, padding: 12, backgroundColor: '#fff', flexDirection: 'row', alignItems: 'center', gap: 8, marginBottom: 10 },
  chipTxt: { fontSize: 13.5, fontWeight: '600', color: cores.texto, flexShrink: 1 },
  grade: { flexDirection: 'row', flexWrap: 'wrap', justifyContent: 'space-between' },
  linha: { flexDirection: 'row', alignItems: 'center', gap: 12, paddingVertical: 12, borderBottomWidth: 1, borderBottomColor: cores.linha },
  linhaIc: { width: 40, height: 40, borderRadius: 12, backgroundColor: cores.lilas, alignItems: 'center', justifyContent: 'center' },
  linhaT: { fontSize: 14, fontWeight: '600', color: cores.texto },
  kv: { flexDirection: 'row', justifyContent: 'space-between', paddingVertical: 8, borderBottomWidth: 1, borderBottomColor: cores.linha, borderStyle: 'dashed' },
  prog: { height: 8, backgroundColor: '#ecebf3', borderRadius: 8, overflow: 'hidden', marginVertical: 10 },
  progIn: { height: '100%', backgroundColor: cores.laranja, borderRadius: 8 },
  placa: { backgroundColor: '#fff', color: '#111', fontWeight: '800', fontSize: 15, letterSpacing: 1, paddingHorizontal: 8, paddingBottom: 3, paddingTop: 1, borderTopWidth: 7, borderTopColor: '#1e4fb5', borderRadius: 6, overflow: 'hidden', textAlign: 'center', minWidth: 92 },
});
