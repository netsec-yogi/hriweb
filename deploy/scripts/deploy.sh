#!/usr/bin/env bash
# Zero-downtime release: build in a new directory, migrate (with approval), switch symlink, reload.
# Usage: deploy.sh <git-ref>      Rollback: deploy.sh --rollback
set -euo pipefail
APP=/srv/hri; REPO=${HRI_REPO:-git@git.hri.res.in:web/hri-web.git}; KEEP=5
cd "$APP"

if [[ "${1:-}" == "--rollback" ]]; then
  prev=$(ls -1dt releases/*/ | sed -n 2p); [[ -n "$prev" ]] || { echo "no previous release"; exit 1; }
  ln -sfn "$APP/$prev" current.tmp && mv -Tf current.tmp current
  sudo systemctl reload php8.4-fpm; sudo systemctl restart hri-queue hri-ssr
  echo "Rolled back code to $prev. Database is NOT rolled back automatically: see docs/06-backup-dr.md."; exit 0
fi

REF=${1:?git ref required}; TS=$(date +%Y%m%d%H%M%S); R="$APP/releases/$TS"
git clone --depth 1 --branch "$REF" "$REPO" "$R"
cd "$R"
ln -s "$APP/shared/.env" .env
ln -s "$APP/legacy-public" public/legacy
rm -rf storage && ln -s "$APP/shared/storage" storage
composer install --no-dev --prefer-dist --classmap-authoritative --no-interaction
php artisan storage:link --relative   # needs vendor/; relative link survives release switches
composer audit --no-dev
npm ci && npm run build && rm -rf node_modules/.cache
php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan event:cache

if php artisan migrate:status --pending 2>/dev/null | grep -q Pending; then
  "$APP/bin/backup.sh" pre-migrate-"$TS"
  read -r -p "Pending migrations found and a backup was taken. Apply them now? [type APPLY] " ok
  [[ "$ok" == "APPLY" ]] || { echo "Aborted before switching release."; exit 1; }
  php artisan migrate --force
fi
php artisan db:seed --force   # idempotent: roles/permissions sync

ln -sfn "$R" "$APP/current.tmp" && mv -Tf "$APP/current.tmp" "$APP/current"
sudo systemctl reload php8.4-fpm
sudo systemctl restart hri-queue hri-ssr
php artisan up || true
curl -fsS -o /dev/null "$(grep -E "^APP_URL=" "$APP/shared/.env" | cut -d= -f2- | tr -d '"')/up" && echo "Health check OK"
ls -1dt "$APP"/releases/*/ | tail -n +$((KEEP+1)) | xargs -r rm -rf
