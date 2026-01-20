@echo off
echo "📦 Installing dependencies..."
composer install
npm install

echo "🔧 Setting up environment..."
copy .env.example .env
php artisan key:generate

echo "🗄️ Setting up database..."
echo. > database\database.sqlite
php artisan migrate

echo "🎨 Building assets..."
npm run build

echo "✅ Done! Run with: php artisan serve"
