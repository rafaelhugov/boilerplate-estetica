#!/bin/bash
# deploy-hostinger.sh

echo "Deploying Application..."

# Instalar as dependências do Composer para produção
composer install --optimize-autoloader --no-dev

# Limpar e refazer caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:cache-components

# Rodar Migrations no MySQL da Hostinger
# ATENÇÃO: Confirme se o .env está com os dados corretos do banco MySQL!
php artisan migrate --force

# Link simbólico para as imagens (Filament)
php artisan storage:link

echo "Deploy Completo!"
