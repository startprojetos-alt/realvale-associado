import { useFocusEffect } from 'expo-router';
import { useCallback, useRef, useState } from 'react';
import { api } from './api';

/** Busca dados ao abrir a tela (e opcionalmente a cada `intervalo` ms). */
export function useApi<T>(caminho: string | null, intervalo?: number) {
  const [dados, setDados] = useState<T | null>(null);
  const [erro, setErro] = useState<string | null>(null);
  const [carregando, setCarregando] = useState(true);
  const vivo = useRef(true);

  const recarregar = useCallback(async () => {
    if (!caminho) return;
    try {
      const r = await api<T>(caminho);
      if (vivo.current) { setDados(r); setErro(null); }
    } catch (e) {
      if (vivo.current) setErro((e as Error).message);
    } finally {
      if (vivo.current) setCarregando(false);
    }
  }, [caminho]);

  useFocusEffect(
    useCallback(() => {
      vivo.current = true;
      recarregar();
      const t = intervalo ? setInterval(recarregar, intervalo) : undefined;
      return () => {
        vivo.current = false;
        if (t) clearInterval(t);
      };
    }, [recarregar, intervalo]),
  );

  return { dados, erro, carregando, recarregar, setDados };
}
