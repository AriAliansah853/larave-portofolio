#!/usr/bin/env bash
set -euo pipefail

# Usage: ./scripts/deploy_vps.sh user@host /path/to/deploy [ssh_port]
# Copies repository to remote server and runs docker-compose to build and start.

REMOTE=${1:-}
DEST=${2:-/var/www/laravel}
PORT=${3:-22}

if [ -z "$REMOTE" ]; then
  echo "Usage: $0 user@host /remote/path [ssh_port]"
  exit 1
fi

echo "Syncing files to $REMOTE:$DEST (port $PORT)"

rsync -avz --delete --exclude .git --exclude node_modules --exclude vendor --exclude storage/logs --exclude .env --exclude public/build ./ "$REMOTE:$DEST" -e "ssh -p $PORT"

echo "Running remote deploy commands..."
ssh -p $PORT $REMOTE <<'SSH'
set -e
cd "${DEST}"
# Ensure .env exists (copy from example if present)
if [ ! -f .env ] && [ -f .env.example ]; then
  cp .env.example .env
fi
docker compose pull || true
docker compose up -d --build --remove-orphans
SSH

echo "Deployment finished."
