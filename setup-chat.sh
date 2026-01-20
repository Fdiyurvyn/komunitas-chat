#!/bin/bash
# setup-chat.sh

echo "📦 Installing dependencies..."
composer install
npm install

echo "🔧 Setting up environment..."
cp .env.example .env
php artisan key:generate

echo "🗄️ Setting up database..."
touch database/database.sqlite
php artisan migrate

echo "🎨 Building assets..."
npm run build

echo "✅ Done! Run with: php artisan serve"
