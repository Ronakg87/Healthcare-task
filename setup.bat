@echo off
echo 🏥 Healthcare Appointment Booking API Setup
echo ==========================================

REM Check if PHP is installed
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ PHP is not installed. Please install PHP 8.2 or higher.
    pause
    exit /b 1
)

REM Check if Composer is installed
composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ Composer is not installed. Please install Composer.
    pause
    exit /b 1
)

echo ✅ PHP and Composer are installed

REM Install dependencies
echo 📦 Installing PHP dependencies...
composer install

REM Copy environment file
if not exist .env (
    echo 📝 Creating .env file...
    copy .env.example .env
    echo ⚠️  Please update your .env file with your database credentials
) else (
    echo ✅ .env file already exists
)

REM Generate application key
echo 🔑 Generating application key...
php artisan key:generate

REM Run migrations
echo 📊 Running migrations...
php artisan migrate

REM Run seeders
echo 🌱 Seeding database...
php artisan db:seed

echo.
echo 🎉 Setup completed successfully!
echo.
echo 📚 Next steps:
echo 1. Update your .env file with correct database credentials
echo 2. Start the development server: php artisan serve
echo 3. Access the API at: http://localhost:8000/api
echo 4. Run tests: php artisan test
echo.
echo 🐳 For Docker setup, run: docker-compose up -d --build
echo.
echo 📖 Check README.md for detailed documentation
pause
