#!/bin/bash

echo "🏥 Healthcare Appointment Booking API Setup"
echo "=========================================="

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "❌ PHP is not installed. Please install PHP 8.2 or higher."
    exit 1
fi

# Check if Composer is installed
if ! command -v composer &> /dev/null; then
    echo "❌ Composer is not installed. Please install Composer."
    exit 1
fi

echo "✅ PHP and Composer are installed"

# Install dependencies
echo "📦 Installing PHP dependencies..."
composer install

# Copy environment file
if [ ! -f .env ]; then
    echo "📝 Creating .env file..."
    cp .env.example .env
    echo "⚠️  Please update your .env file with your database credentials"
else
    echo "✅ .env file already exists"
fi

# Generate application key
echo "🔑 Generating application key..."
php artisan key:generate

# Check if database is configured
echo "🗄️  Setting up database..."

# Run migrations
echo "📊 Running migrations..."
php artisan migrate

# Run seeders
echo "🌱 Seeding database..."
php artisan db:seed

echo ""
echo "🎉 Setup completed successfully!"
echo ""
echo "📚 Next steps:"
echo "1. Update your .env file with correct database credentials"
echo "2. Start the development server: php artisan serve"
echo "3. Access the API at: http://localhost:8000/api"
echo "4. Run tests: php artisan test"
echo ""
echo "🐳 For Docker setup, run: docker-compose up -d --build"
echo ""
echo "📖 Check README.md for detailed documentation"
