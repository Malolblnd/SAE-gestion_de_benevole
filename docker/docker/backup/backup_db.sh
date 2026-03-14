#!/bin/bash

BACKUP_DIR="/backups"

mkdir -p "$BACKUP_DIR"

DAY=$(date +%d)
FILE="$BACKUP_DIR/$DAY.sql"

mysqldump -h mariadb -u "$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE" > "$FILE" 2>/dev/null

if [ $? -eq 0 ]; then
  echo "[$(date)] Backup $MYSQL_DATABASE sauvegardé dans $FILE" >> "$BACKUP_DIR/backup.log"
else
  echo "[$(date)] ERREUR lors du backup de $MYSQL_DATABASE" >> "$BACKUP_DIR/backup.log"
fi