#!/bin/bash

# Development Environment Runner
echo "🛠️ Starting Laravel in Development Mode..."

# Clear caches for development
echo "🧹 Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Start development server
echo "🌐 Starting development server on http://localhost:8000"
echo "📱 Production server available on http://localhost:8001 (if running)"
echo ""
echo "Press Ctrl+C to stop the development server"
echo ""

php artisan serve --host=0.0.0.0 --port=8000
