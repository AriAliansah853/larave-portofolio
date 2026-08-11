#!/usr/bin/env bash
set -euo pipefail

# Usage: ./scripts/git-push.sh origin git@github.com:USERNAME/REPO.git main
REMOTE_NAME=${1:-origin}
REMOTE_URL=${2:-}
BRANCH=${3:-main}

if [ -z "$REMOTE_URL" ]; then
  echo "Usage: $0 <remote-name> <remote-url> [branch]"
  exit 1
fi

git remote remove "$REMOTE_NAME" 2>/dev/null || true
git remote add "$REMOTE_NAME" "$REMOTE_URL"
git push -u "$REMOTE_NAME" "$BRANCH"
