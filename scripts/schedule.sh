#!/bin/bash
# Jalankan scheduler Laravel tiap menit (untuk cron WSL / Task Scheduler).
# Pakai: * * * * * /home/arfin/gudang/scripts/schedule.sh >> /home/arfin/gudang/storage/logs/schedule.log 2>&1
cd /home/arfin/gudang || exit 1
docker compose exec -T laravel.test php artisan schedule:run
exit 0