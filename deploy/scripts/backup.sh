#!/usr/bin/env bash
# Encrypted backup of database + uploaded files. Run nightly from cron and before every migration.
# Keys: age recipient public key in /etc/hri/backup.pub (private key held offline by the IT officer).
set -euo pipefail
TAG=${1:-nightly-$(date +%F)}
DEST=/srv/backups/hri; mkdir -p "$DEST"; umask 077
set -a; . /srv/hri/shared/.env; set +a
mysqldump --single-transaction --routines --triggers --hex-blob -h "$DB_HOST" -u "$BACKUP_DB_USER" -p"$BACKUP_DB_PASSWORD" "$DB_DATABASE" \
  | zstd -q | age -R /etc/hri/backup.pub > "$DEST/db-$TAG.sql.zst.age"
tar -C /srv/hri/shared/storage/app -cf - public private 2>/dev/null | zstd -q | age -R /etc/hri/backup.pub > "$DEST/files-$TAG.tar.zst.age"
sha256sum "$DEST"/*-"$TAG".* > "$DEST/SHA256SUMS-$TAG"
# Off-site copy (NIC/MeitY-empanelled storage within India) — configure the rclone remote first.
rclone copy "$DEST" hri-offsite:hri-backups --include "*$TAG*" --immutable
find "$DEST" -type f -mtime +35 -delete
echo "Backup $TAG complete."
