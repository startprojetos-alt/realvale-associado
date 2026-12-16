import * as SecureStore from 'expo-secure-store';
import { createContext, ReactNode, useCallback, useContext, useEffect, useState } from 'react';
import { Platform } from 'react-native';
import { aoSessaoExpirar, api, definirToken } from './api';

type Estado = 'carregando' | 'deslogado' | 'trocar_senha' | 'logado';
type Ctx = {
  estado: Estado;
  nome: string | null;
  entrar: (documento: string, senha: string) => Promise<void>;
  trocarSenha: (nova: string) => Promise<void>;
  sair: () => Promise<void>;
};

const AuthCtx = createContext<Ctx | null>(null);
const CHAVE = 'rv_sessao';

// SecureStore não existe na web (usada só para testes rápidos).
const store = {
  get: (k: string) => (Platform.OS === 'web' ? Promise.resolve(globalThis.localStorage?.getItem(k) ?? null) : SecureStore.getItemAsync(k)),
  set: (k: string, v: string) => (Platform.OS === 'web' ? Promise.resolve(globalThis.localStorage?.setItem(k, v)) : SecureStore.setItemAsync(k, v)),
  del: (k: string) => (Platform.OS === 'web' ? Promise.resolve(globalThis.localStorage?.removeItem(k)) : SecureStore.deleteItemAsync(k)),
};

export function AuthProvider({ children }: { children: ReactNode }) {
  const [estado, setEstado] = useState<Estado>('carregando');
  const [nome, setNome] = useState<string | null>(null);

  const limpar = useCallback(async () => {
    definirToken(null);
    await store.del(CHAVE);
    setEstado('deslogado');
  }, []);

  useEffect(() => {
    aoSessaoExpirar(() => {
      limpar();
    });
    store.get(CHAVE).then((salvo) => {
      if (!salvo) return setEstado('deslogado');
      const s = JSON.parse(salvo) as { token: string; nome: string | null; trocar: boolean };
      definirToken(s.token);
      setNome(s.nome);
      setEstado(s.trocar ? 'trocar_senha' : 'logado');
    });
  }, [limpar]);

  const entrar = async (documento: string, senha: string) => {
    const r = await api<{ token: string; trocar_senha: boolean; associado: { nome: string | null } }>('login', 'POST', { documento, senha });
    definirToken(r.token);
    setNome(r.associado.nome);
    await store.set(CHAVE, JSON.stringify({ token: r.token, nome: r.associado.nome, trocar: r.trocar_senha }));
    setEstado(r.trocar_senha ? 'trocar_senha' : 'logado');
  };

  const trocarSenha = async (nova: string) => {
    await api('senha', 'POST', { nova_senha: nova });
    const salvo = await store.get(CHAVE);
    if (salvo) await store.set(CHAVE, JSON.stringify({ ...JSON.parse(salvo), trocar: false }));
    setEstado('logado');
  };

  const sair = async () => {
    await api('logout', 'POST').catch(() => undefined);
    await limpar();
  };

  return <AuthCtx.Provider value={{ estado, nome, entrar, trocarSenha, sair }}>{children}</AuthCtx.Provider>;
}

export const useAuth = () => {
  const c = useContext(AuthCtx);
  if (!c) throw new Error('useAuth fora do AuthProvider');
  return c;
};
