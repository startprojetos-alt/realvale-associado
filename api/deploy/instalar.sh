#!/usr/bin/env bash
# Instala a API do app Realvale num servidor Ubuntu novo (22.04 ou 24.04).
# Uso, dentro da pasta api/ do repositório:  sudo bash deploy/instalar.sh api.seudominio.com.br
set -euo pipefail
DOMINIO="${1:-}"
[ -z "$DOMINIO" ] && { echo "Informe o domínio: sudo bash deploy/instalar.sh api.seudominio.com.br"; exit 1; }
cd "$(dirname "$0")/.."

if ! command -v docker >/dev/null; then
  echo ">> Instalando Docker..."
  curl -fsSL https://get.docker.com | sh
fi

if command -v ufw >/dev/null; then
  ufw allow OpenSSH >/dev/null; ufw allow 80/tcp >/dev/null; ufw allow 443/tcp >/dev/null; ufw --force enable >/dev/null
fi

if [ ! -f .env ]; then
  echo ">> Criando .env"
  cp .env.example .env
  umask 077
  set_env() { if grep -q "^$1=" .env; then sed -i "s|^$1=.*|$1=$2|" .env; else echo "$1=$2" >> .env; fi; }
  set_env APP_NAME Realvale
  set_env APP_ENV production
  set_env APP_DEBUG false
  set_env APP_KEY "base64:$(head -c32 /dev/urandom | base64)"
  set_env APP_URL "https://$DOMINIO"
  set_env LOG_CHANNEL stderr
  set_env LOG_LEVEL warning
  set_env DB_DATABASE realvale
  set_env DB_USERNAME realvale
  set_env DB_PASSWORD "$(head -c24 /dev/urandom | base64 | tr -dc 'A-Za-z0-9')"
  set_env API_DOMINIO "$DOMINIO"
  echo ">> Dados de acesso ao SGA Hinova (ficam só neste servidor)"
  read -rp "Token da associação: " SGA_TOKEN
  read -rp "Usuário SGA: " SGA_USUARIO
  read -rsp "Senha SGA: " SGA_SENHA; echo
  set_env SGA_TOKEN "$SGA_TOKEN"; set_env SGA_USUARIO "$SGA_USUARIO"; set_env SGA_SENHA "$SGA_SENHA"
  set_env SGA_FAKE false
  chmod 600 .env
fi

echo ">> Subindo os serviços"
docker compose -f docker-compose.prod.yml up -d --build

echo ">> Agendando backup diário do banco (03:00)"
chmod +x deploy/backup.sh
( crontab -l 2>/dev/null | grep -v realvale-backup; echo "0 3 * * * cd $(pwd) && bash deploy/backup.sh # realvale-backup" ) | crontab -

echo
echo "Pronto. Em 1 ou 2 minutos a API responde em https://$DOMINIO/api/app/login"
echo "Teste rápido: curl -s -o /dev/null -w '%{http_code}\n' https://$DOMINIO/api/app/me   (esperado: 401)"
