#!/usr/bin/env bash
# Backup do banco e dos arquivos enviados pelo app. Guarda os últimos 14 dias em ./backups
set -euo pipefail
cd "$(dirname "$0")/.."
set -a; . ./.env; set +a
mkdir -p backups; chmod 700 backups
D=$(date +%F)
docker compose -f docker-compose.prod.yml exec -T db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" exec mysqldump --single-transaction --no-tablespaces -u"$MYSQL_USER" "$MYSQL_DATABASE"' | gzip > "backups/banco-$D.sql.gz"
docker compose -f docker-compose.prod.yml exec -T api tar -czf - -C /var/www/html storage/app > "backups/arquivos-$D.tar.gz"
find backups -type f -mtime +14 -delete
