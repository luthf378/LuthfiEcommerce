#!/bin/sh
# Menyalakan database + server LutpiStore. Hentikan dengan Ctrl+C.
X=/Applications/XAMPP/xamppfiles
SOCK=/tmp/lutpistore.sock
if ! "$X/bin/mysqladmin" --no-defaults -S $SOCK -uroot ping >/dev/null 2>&1; then
  "$X/sbin/mysqld" --no-defaults --basedir=$X --datadir="$HOME/.lutpistore-db" --socket=$SOCK --port=3307 --bind-address=127.0.0.1 >/tmp/lutpistore-db.log 2>&1 &
  "$X/bin/mysqladmin" --no-defaults -S $SOCK -uroot --wait=20 ping
fi
echo "Buka http://localhost:8088/lutpistore/"
export PHP_CLI_SERVER_WORKERS=4
exec /usr/local/opt/php@8.1/bin/php -d default_socket_timeout=10 -d mysqli.default_socket=$SOCK -d display_errors=0 -S localhost:8088 -t "$HOME/.lutpistore-www"
