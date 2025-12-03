#!/bin/bash

echo "🚀 Starting Library Management API deployment..."

# Check if .env file exists
if [ ! -f .env ]; then
    echo "📝 Creating .env file from .env.example..."
    cp .env.example .env
    echo "⚠️  Please update the .env file with your database credentials before continuing."
    exit 1
fi

# Install dependencies
echo "📦 Installing Composer dependencies..."
composer install --optimize-autoloader

# Generate application key if not set
if ! grep -q "APP_KEY=base64:" .env; then
    echo "🔑 Generating application key..."
    php artisan key:generate
fi

# Run migrations and seeders
echo "🗄️  Running database migrations and seeders..."
php artisan migrate:fresh --seed --force

# Generate Swagger documentation
echo "📚 Generating API documentation..."
php artisan l5-swagger:generate

# Clear and cache config
echo "⚡ Optimizing application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set proper permissions
echo "🔒 Setting file permissions..."
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

# Run tests
echo "🧪 Running tests..."
php artisan test

echo "✅ Deployment completed successfully!"
echo ""
echo "🌐 API Documentation: http://localhost:8000/api/documentation"
echo "📋 Default Admin: admin@library.com / password"
echo "👤 Default User: user@library.com / password"
echo ""
echo "🚀 Start the server with: php artisan serve"