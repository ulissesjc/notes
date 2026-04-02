#!/bin/sh
set -e

# Copia o .env se não existir
if [ ! -f /var/www/html/.env ]; then
    cp /var/www/html/.env.example /var/www/html/.env
fi

# Instala dependências
if [ "$APP_ENV" = "production" ]; then
    composer install --no-interaction --prefer-dist --no-dev --optimize-autoloader
else
    composer install --no-interaction --prefer-dist
fi

# Gera a chave da aplicação apenas se ainda não existir
if ! grep -q "^APP_KEY=.\+" /var/www/html/.env; then
    php artisan key:generate --no-interaction
fi

# Cria o banco SQLite se não existir (desenvolvimento)
if [ "$APP_ENV" = "local" ]; then
    if [ ! -f /var/www/html/database/database.sqlite ]; then
        touch /var/www/html/database/database.sqlite
        echo "SQLite criado."
    fi
fi

# Roda as migrations
if [ "$APP_ENV" = "local" ]; then
    php artisan migrate --force --no-interaction
fi

# Ajusta permissões
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Inicia o Apache
apache2-foreground
