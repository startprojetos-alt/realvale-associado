import Constants from 'expo-constants';
import { mockFetch } from './mock';

/**
 * Endereço da realvale-api, ex.: https://realvaleadmin.com/realvale-api/public/api
 * Defina EXPO_PUBLIC_API_URL (ou expo.extra.apiUrl no app.json).
 * Sem endereço, o app roda em MODO DEMONSTRAÇÃO com dados fictícios.
 */
const BASE = (process.env.EXPO_PUBLIC_API_URL || (Constants.expoConfig?.extra as { apiUrl?: string } | undefined)?.apiUrl || '').replace(/\/$/, '');

export const modoDemo = BASE === '';

let token: string | null = null;
let aoExpirar: (() => void) | null = null;

export const definirToken = (t: string | null) => {
  token = t;
};
export const aoSessaoExpirar = (fn: () => void) => {
  aoExpirar = fn;
};

export class ApiErro extends Error {
  status: number;
  codigo?: string;
  constructor(mensagem: string, status: number, codigo?: string) {
    super(mensagem);
    this.status = status;
    this.codigo = codigo;
  }
}

export type Corpo = Record<string, unknown> | FormData | undefined;

export async function api<T = unknown>(caminho: string, metodo: 'GET' | 'POST' = 'GET', corpo?: Corpo): Promise<T> {
  let status: number;
  let json: any;

  if (modoDemo) {
    ({ status, json } = await mockFetch(caminho, metodo, corpo, token));
  } else {
    const headers: Record<string, string> = { Accept: 'application/json' };
    if (token) headers.Authorization = `Bearer ${token}`;
    let body: BodyInit | undefined;
    if (corpo instanceof FormData) body = corpo;
    else if (corpo) {
      headers['Content-Type'] = 'application/json';
      body = JSON.stringify(corpo);
    }
    let resp: Response;
    try {
      resp = await fetch(`${BASE}/app/${caminho}`, { method: metodo, headers, body });
    } catch {
      throw new ApiErro('Sem conexão. Verifique sua internet.', 0);
    }
    status = resp.status;
    json = await resp.json().catch(() => ({}));
  }

  if (status === 401 && token) aoExpirar?.();
  if (status >= 400) {
    const msg = json?.mensagem || (json?.errors ? Object.values(json.errors).flat()[0] : null) || 'Algo deu errado. Tente novamente.';
    throw new ApiErro(String(msg), status, json?.codigo);
  }
  return json as T;
}
