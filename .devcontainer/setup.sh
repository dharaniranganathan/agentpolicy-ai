#!/usr/bin/env bash
set -euo pipefail

if [ -f artisan ]; then
  echo "Laravel application already exists; skipping scaffold."
  exit 0
fi

echo "Creating Laravel application scaffold..."
composer create-project laravel/laravel /tmp/agentpolicy-laravel --prefer-dist

# Copy the Laravel skeleton without overwriting repository-owned setup files.
cp -an /tmp/agentpolicy-laravel/. .

if [ ! -f .env ]; then
  cp .env.example .env
fi

mkdir -p database
touch database/database.sqlite

php artisan key:generate

# Configure SQLite for a zero-cost local development database.
if grep -q '^DB_CONNECTION=' .env; then
  sed -i 's/^DB_CONNECTION=.*/DB_CONNECTION=sqlite/' .env
else
  printf '\nDB_CONNECTION=sqlite\n' >> .env
fi

if grep -q '^DB_DATABASE=' .env; then
  sed -i '/^DB_DATABASE=/d' .env
fi

php artisan migrate --force

echo "Laravel bootstrap complete. Run: php artisan serve --host=0.0.0.0"
