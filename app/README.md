# App do Associado Realvale (Expo / React Native)

## Rodar
```bash
npm install
npx expo start          # abre o QR code para o app Expo Go
```
Sem `EXPO_PUBLIC_API_URL`, o app roda em **modo demonstração** (dados fictícios em `src/lib/mock.ts`).
Login de demonstração: qualquer CPF e a senha `RV` + CPF; depois crie uma senha nova.

Para usar a API real:
```bash
EXPO_PUBLIC_API_URL=https://SEU-SERVIDOR/realvale-api/public/api npx expo start
```

## Estrutura
- `src/app/` — telas (Expo Router). `(tabs)/` são as abas: Início, Meus eventos, Boletos, Atendimento, Perfil.
- `src/lib/api.ts` — chamadas à realvale-api (`/api/app/*`), token no SecureStore.
- `src/lib/mock.ts` — API fictícia do modo demonstração.
- `src/components/ui.tsx` — componentes visuais (cores da Realvale em `src/lib/theme.ts`).

## Publicar nas lojas
Use EAS: `npx eas-cli@latest build -p android` / `-p ios` e depois `eas submit`.
Bundle id / package: `br.com.realvale.associado` (em `app.json`).

## Pendências
- Telefones oficiais da central/assistência/WhatsApp (marcados com TODO).
- PIX: a API do SGA não retorna; exibido quando a API informar `pix_copia_cola`.
- Notificações push.
