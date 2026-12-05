#!/bin/sh
# Copy IdleRPG game files into ./data. Does not print file contents.
# irpg.conf holds IRC credentials and is not fetched. Nothing in the game directory is modified.
# Usage: scripts/pull-gamedata.sh user@host /path/to/game/dir
set -eu

if [ "$#" -ne 2 ]; then
  echo "Usage: scripts/pull-gamedata.sh user@host /path/to/game/dir" >&2
  exit 1
fi

host=$1
remote_dir=$2

case $host in
  ''|-*|*[!A-Za-z0-9._@-]*)
    echo "Host must be an ssh destination such as user@example.com." >&2
    exit 1
    ;;
esac

case $remote_dir in
  /*) ;;
  *)
    echo "Remote directory must be an absolute path." >&2
    exit 1
    ;;
esac

case $remote_dir in
  *[!A-Za-z0-9._/-]*)
    echo "Remote directory contains characters this script will not pass to a shell." >&2
    exit 1
    ;;
esac

root=$(CDPATH= cd -- "$(dirname "$0")/.." && pwd)
mkdir -p "$root/data"

if ssh "$host" sudo -n true >/dev/null 2>&1; then
  ssh "$host" sudo -n sh -s -- "$remote_dir" <<'EOF' | tar -C "$root/data" -xzf -
set -eu
cd "$1"
files="irpg.db modifiers.txt questinfo.txt"
if [ -f mapitems.db ]; then
  files="$files mapitems.db"
fi
tar -czf - $files
EOF
  exit 0
fi

if [ -t 0 ]; then
  echo "sudo on $host needs a password. Enter it at the prompt." >&2
  ssh -t "$host" "sudo sh -c 'cd $remote_dir && files=\"irpg.db modifiers.txt questinfo.txt\"; if [ -f mapitems.db ]; then files=\"\$files mapitems.db\"; fi; tar -czf /tmp/idlerpg-gamedata.tgz \$files && chmod 644 /tmp/idlerpg-gamedata.tgz'"
  scp "$host:/tmp/idlerpg-gamedata.tgz" "$root/data/idlerpg-gamedata.tgz"
  ssh "$host" 'rm -f /tmp/idlerpg-gamedata.tgz'
  tar -C "$root/data" -xzf "$root/data/idlerpg-gamedata.tgz"
  rm -f "$root/data/idlerpg-gamedata.tgz"
  exit 0
fi

echo "sudo on $host needs a password. Run scripts/pull-gamedata.sh in a terminal so sudo can prompt." >&2
exit 1
