#!/usr/bin/env bash
# Jalankan SATU KALI di folder proyek Laravel, setelah file dari zip disalin.
set -e
[ -f artisan ] || { echo "Jalankan di folder proyek Laravel (yang ada file artisan)."; exit 1; }

# Bawaan Laravel yang tidak dipakai
rm -f database/migrations/0001_01_01_000001_create_cache_table.php
rm -f database/migrations/0001_01_01_000002_create_jobs_table.php
rm -f database/factories/UserFactory.php
rm -f tests/Feature/ExampleTest.php

set_env() {
    if grep -qE "^#? *$1=" .env; then sed -i -E "s|^#? *$1=.*|$1=$2|" .env; else echo "$1=$2" >> .env; fi
}
set_env APP_LOCALE id
set_env SESSION_DRIVER file
set_env CACHE_STORE file
set_env QUEUE_CONNECTION sync

sed -i "s|'timezone' => 'UTC'|'timezone' => 'Asia/Jakarta'|" config/app.php
echo "Selesai."
