FROM alpine:latest

RUN apk add --no-cache mariadb-client bash dcron

RUN mkdir -p /backups
RUN mkdir -p /etc/periodic/15min

COPY backup/backup_db.sh /etc/periodic/15min/backup_db
COPY backup/entrypoint2.sh /entrypoint.sh

RUN chmod +x /etc/periodic/15min/backup_db
RUN chmod +x /entrypoint.sh

ENTRYPOINT ["/entrypoint.sh"]
