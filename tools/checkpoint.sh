#!/usr/bin/env bash
# Snapshot DB + custom code + docs into backups/<label> (outside the web root). Usage: bash checkpoint.sh <label>
set -e
source "$(dirname "$0")/wpenv.sh"
LABEL="${1:-manual}"
B="/d/local-sites/store-demo-1/backups/$(date +%Y-%m-%d-%H%M)-$LABEL"
mkdir -p "$B"
mysqldump --defaults-file="$MYSQL_HOME/my.cnf" --single-transaction --quick --routines --triggers --default-character-set=utf8mb4 local > "$B/db.sql"
P="/d/local-sites/store-demo-1/app/public/wp-content"
tar -czf "$B/themes.tgz" -C "$P" themes
tar -czf "$B/plugins-custom.tgz" -C "$P" $(ls "$P/plugins" | grep -E '^(nabta|woochat)' | sed 's|^|plugins/|') 2>/dev/null || true
tar -czf "$B/uploads.tgz" -C "$P" uploads
tar -czf "$B/project.tgz" -C /d/local-sites/store-demo-1 project
ls -la "$B"
echo "CHECKPOINT $B"
