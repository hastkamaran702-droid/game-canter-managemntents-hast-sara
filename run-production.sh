#!/bin/bash

# Production Environment Runner
echo "🚀 Starting Laravel in Production Mode..."

# Set production environment
export APP_ENV=production

# Clear caches for production
echo "🧹 Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Optimize for production
echo "⚡ Optimizing for production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start production server
echo "🌐 Starting production server on http://localhost:8001"
echo "📱 Development server will remain on http://localhost:8000"
echo ""
echo "Press Ctrl+C to stop the production server"
echo ""

php artisan serve --host=0.0.0.0 --port=8001 --env=production
