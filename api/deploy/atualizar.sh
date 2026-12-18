#!/usr/bin/env bash
# Atualiza a API para a versão mais nova do repositório.
set -euo pipefail
cd "$(dirname "$0")/.."
git pull --ff-only
docker compose -f docker-compose.prod.yml up -d --build
docker image prune -f >/dev/null
echo "Atualizado."
