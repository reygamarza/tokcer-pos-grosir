#!/usr/bin/env bash
set -e

php artisan storage:link || true
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force

# Jalankan seeder hanya jika dibutuhkan saat pertama kali (bisa di-comment setelah sukses)
# php artisan db:seed --force

apache2-foreground
