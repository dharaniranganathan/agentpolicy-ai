#!/usr/bin/env bash
set -euo pipefail

if [ ! -f artisan ]; then
  echo "Creating Laravel application scaffold..."
  composer create-project laravel/laravel:^12.0 /tmp/agentpolicy-laravel --prefer-dist
  # Keep repository-owned files (models, routes, migrations, views) intact.
  cp -an /tmp/agentpolicy-laravel/. .
fi

test -f .env || cp .env.example .env
mkdir -p database
touch database/database.sqlite

if ! grep -q '^DB_CONNECTION=sqlite' .env; then
  sed -i 's/^DB_CONNECTION=.*/DB_CONNECTION=sqlite/' .env
fi
sed -i '/^DB_DATABASE=/d' .env

if ! grep -q '^APP_KEY=base64:' .env; then
  php artisan key:generate
fi

# The Laravel scaffold may have supplied a lock file for its own default
# dependencies. Resolve this repository's composer.json before installing.
if [ -f composer.lock ]; then
  composer update --no-interaction --prefer-dist
else
  composer install --no-interaction --prefer-dist
fi

php artisan optimize:clear
php artisan migrate --force

echo
echo "AgentPolicy AI is ready."
echo "Start the app with: php artisan serve --host=0.0.0.0"
