#!/usr/bin/env bash
# Pemakaian:  bash push.sh https://github.com/USERNAME/NAMA-REPO.git
set -e
URL="$1"
if [ -z "$URL" ]; then echo "Pemakaian: bash push.sh <URL-repo-GitHub>"; exit 1; fi
DIR="$(cd "$(dirname "$0")" && pwd)"
WORK="$(mktemp -d)"
git clone "$URL" "$WORK/repo"
cd "$WORK/repo"
BRANCH="$(git symbolic-ref --short HEAD 2>/dev/null || echo main)"
cp -a "$DIR/files/." .
git add -A
git commit -m "Tambah fondasi, autentikasi, dashboard admin, manajemen member, pengumuman & database"
for i in 1 2 3; do
  git pull --rebase origin "$BRANCH" 2>/dev/null || true
  if git push -u origin "$BRANCH"; then echo "Berhasil di-push."; exit 0; fi
  echo "Push ditolak (mungkin bareng teman), coba lagi..."; sleep 2
done
echo "Gagal push. Cek login GitHub / izin akses repo."; exit 1
